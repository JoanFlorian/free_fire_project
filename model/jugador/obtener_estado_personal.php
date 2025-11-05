<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['doc_user'])) {
    echo json_encode(["success" => false, "message" => "Sesión expirada"]);
    exit();
}

$doc = $_SESSION['doc_user'];
$id_match = $_GET['id_match'] ?? null;

if (!$id_match) {
    echo json_encode(["success" => false, "message" => "ID de partida inválido"]);
    exit();
}

// ----------------- IDs de estados (mantener consistencia con tu BD) -----------------
$id_finalizada = 5;
$id_vivo = 6;
$id_eliminado = 7;
$id_listo = 9;
$id_en_juego = 4; // según tu archivo actualizar_estado_listo.php

try {
    //  Obtener datos del jugador actual
    $stmt = $con->prepare("
        SELECT md.fk_doc, md.health, md.head_shots, md.body_shots, md.pts_user,
               s.name_state, md.fk_id_state, md.bonus_head, md.bonus_body
        FROM match_detail md
        JOIN state s ON s.id_state = md.fk_id_state
        WHERE md.fk_doc = ? AND md.fk_id_match = ?
        LIMIT 1
    ");
    $stmt->execute([$doc, $id_match]);
    $player = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$player) {
        echo json_encode(["success" => false, "message" => "Jugador no encontrado"]);
        exit();
    }

    //  Contar jugadores vivos
    $stmt_alive = $con->prepare("SELECT COUNT(*) FROM match_detail WHERE fk_id_match = ? AND fk_id_state = ?");
    $stmt_alive->execute([$id_match, $id_vivo]);
    $vivos = (int)$stmt_alive->fetchColumn();

    //  Estado actual del match + start_time
    $stmt_match = $con->prepare("SELECT fk_id_state, start_time FROM matchs WHERE id_match = ? LIMIT 1");
    $stmt_match->execute([$id_match]);
    $match_row = $stmt_match->fetch(PDO::FETCH_ASSOC);
    $match_state = $match_row ? (int)$match_row['fk_id_state'] : null;
    $start_time = $match_row ? $match_row['start_time'] : null; // DATETIME or null

    //  Obtener nombre del estado de la partida
    $estado_partida = "desconocido";
    if ($match_state !== null) {
        $stmt_state = $con->prepare("SELECT name_state FROM state WHERE id_state = ? LIMIT 1");
        $stmt_state->execute([$match_state]);
        $estado_partida = $stmt_state->fetchColumn() ?: $estado_partida;
    }

    //  Marcar jugador eliminado si salud <= 0 (igual que antes)
    if ($player['health'] <= 0 && $player['fk_id_state'] != $id_eliminado) {
        $upd = $con->prepare("UPDATE match_detail SET fk_id_state = ? WHERE fk_doc = ? AND fk_id_match = ?");
        $upd->execute([$id_eliminado, $doc, $id_match]);
        $player['name_state'] = 'eliminado';
        $player['fk_id_state'] = $id_eliminado;
    }

    // ---------- Lógica de finalización por tiempo (5 minutos) ----------
    // Solo ejecutar si la partida está en 'en_juego' y existe start_time
    $finalized_by_timer = false;
    $winner_info = null;
    $scores = []; // lista de puntajes por jugador para devolver si finaliza

    if ($match_state === $id_en_juego && $start_time) {
        // calcular segundos transcurridos desde start_time
        $stmt_diff = $con->prepare("SELECT TIMESTAMPDIFF(SECOND, ?, NOW()) AS seconds_elapsed");
        $stmt_diff->execute([$start_time]);
        $diff_row = $stmt_diff->fetch(PDO::FETCH_ASSOC);
        $seconds_elapsed = $diff_row ? (int)$diff_row['seconds_elapsed'] : 0;

        if ($seconds_elapsed >= 5 * 60) { // 5 minutos cumplidos
            // Empezar transacción para evitar condiciones de carrera
            $con->beginTransaction();
            try {
                // 1) calcular puntaje total por jugador (pts_user + bonus_head + bonus_body)
                $stmt_scores = $con->prepare("
                    SELECT fk_doc,
                        SUM(COALESCE(pts_user,0) + COALESCE(bonus_head,0) + COALESCE(bonus_body,0)) AS total_pts,
                        SUM(COALESCE(head_shots,0)) AS head_shots,
                        SUM(COALESCE(body_shots,0)) AS body_shots
                    FROM match_detail
                    WHERE fk_id_match = ?
                    GROUP BY fk_doc
                    ORDER BY total_pts DESC
                ");
                $stmt_scores->execute([$id_match]);
                $scores = $stmt_scores->fetchAll(PDO::FETCH_ASSOC);

                if (!$scores || count($scores) === 0) {
                    // Si no hay jugadores registrados, marcar finalizada y salir
                    $updMatch = $con->prepare("UPDATE matchs SET fk_id_state = ? WHERE id_match = ?");
                    $updMatch->execute([$id_finalizada, $id_match]);
                    $con->commit();
                } else {
                    // 2) elegir ganador: el primer registro (mayor total_pts)
                    $winner_row = $scores[0];
                    $winner_doc = $winner_row['fk_doc'];
                    $winner_pts = (int)$winner_row['total_pts'];

                    // 3) actualizar estado del match a finalizada
                    $updMatch = $con->prepare("UPDATE matchs SET fk_id_state = ? WHERE id_match = ?");
                    $updMatch->execute([$id_finalizada, $id_match]);

                    // 4) sumar puntos al usuario ganador (si esa lógica la tienes)
                    // Aquí añadimos winner_pts a users.points para mantener comportamiento actual
                    $updUserPts = $con->prepare("UPDATE users SET points = points + ? WHERE doc = ?");
                    $updUserPts->execute([$winner_pts, $winner_doc]);
                    $updLosers = $con->prepare("
                        UPDATE match_detail
                        SET fk_id_state = ?
                        WHERE fk_id_match = ? AND fk_doc != ?
                    ");
                    $updLosers->execute([$id_eliminado, $id_match, $winner_doc]);
                                        

                    // (Opcional) podrías marcar is_winner en match_detail si tu esquema lo permite.
                    // 5) commit
                    $con->commit();

                    $finalized_by_timer = true;
                    $winner_info = [
                        'doc' => $winner_doc,
                        'pts' => $winner_pts,
                        'head_shots' => (int)$winner_row['head_shots'],
                        'body_shots' => (int)$winner_row['body_shots']
                    ];
                }
            } catch (Exception $e) {
                $con->rollBack();
                // no matar la ejecución: devolvemos error controlado
                echo json_encode([
                    'success' => false,
                    'message' => 'Error finalizando partida por tiempo: '.$e->getMessage()
                ]);
                exit();
            }

            // Actualizar variables locales para que el resto de la respuesta refleje el nuevo estado
            $match_state = $id_finalizada;
            $estado_partida = 'finalizada';
        }
    }

    // ---------- Si la partida terminó porque quedó 1 vivo (tu lógica previa) ----------
    // Mantener la lógica previa: si match_state == en_juego y vivos == 1 -> finalizar también
    if ($match_state === $id_en_juego && $vivos === 1) {
        // obtener el doc del único vivo
        $stmt_winner = $con->prepare("SELECT fk_doc FROM match_detail WHERE fk_id_match = ? AND fk_id_state = ? LIMIT 1");
        $stmt_winner->execute([$id_match, $id_vivo]);
        $winner_doc = $stmt_winner->fetchColumn();

        if ($winner_doc) {
            // marcar match como finalizado
            $updMatch = $con->prepare("UPDATE matchs SET fk_id_state = ? WHERE id_match = ?");
            $updMatch->execute([$id_finalizada, $id_match]);

            // sumar puntos del match_detail (pts_user) al usuario ganador (igual que antes)
            $sumPts = $con->prepare("
                UPDATE users u
                JOIN match_detail md ON u.doc = md.fk_doc
                SET u.points = u.points + md.pts_user
                WHERE md.fk_doc = ? AND md.fk_id_match = ?
            ");
            $sumPts->execute([$winner_doc, $id_match]);

            // actualizar variables locales
            $match_state = $id_finalizada;
            $estado_partida = 'finalizada';

            // preparar info simple del ganador para respuesta
            $winner_info = ['doc' => $winner_doc];
        }
    }

    // Antes de devolver, reconstruir $player (por si cambiamos su estado a eliminado) - opcional
    $stmt = $con->prepare("
        SELECT md.fk_doc, md.health, md.head_shots, md.body_shots, md.pts_user,
               s.name_state, md.fk_id_state, md.bonus_head, md.bonus_body
        FROM match_detail md
        JOIN state s ON s.id_state = md.fk_id_state
        WHERE md.fk_doc = ? AND md.fk_id_match = ?
        LIMIT 1
    ");
    $stmt->execute([$doc, $id_match]);
    $player = $stmt->fetch(PDO::FETCH_ASSOC);

    // Devolver estado y, si finalizó por tiempo, devolver ganador y puntajes
    $response = [
        'success' => true,
        'player' => $player,
        'vivos' => $vivos,
        'estado_partida' => $estado_partida,
        'start_time' => $start_time // puede ser null -> cliente decide
    ];
    // Si la partida está finalizada, obtener el ganador para que el cliente pueda mostrar su modal
if ($match_state === $id_finalizada && !isset($winner_info)) {
    $stmtWinner = $con->prepare("
        SELECT fk_doc 
        FROM match_detail 
        WHERE fk_id_match = ? 
        ORDER BY pts_user DESC 
        LIMIT 1
    ");
    $stmtWinner->execute([$id_match]);
    $winner_doc = $stmtWinner->fetchColumn();

    if ($winner_doc) {
        $winner_info = ['doc' => $winner_doc];
        $response['winner'] = $winner_info;
    }
}

    if ($finalized_by_timer && $winner_info) {
        $response['finalized_by_timer'] = true;
        $response['winner'] = $winner_info;
        $response['scores'] = $scores; // lista ordenada desc por puntos
    }

    // Si igualmente finalizó por "ultimo vivo", devolver winner básico (mantener compatibilidad)
    if ($match_state === $id_finalizada && !$finalized_by_timer && isset($winner_info)) {
        $response['finalized_by_other'] = true;
        $response['winner'] = $winner_info;
    }

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error interno: '.$e->getMessage()]);
    exit();
}
