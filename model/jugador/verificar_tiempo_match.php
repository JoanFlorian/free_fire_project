<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();

header('Content-Type: application/json');

$id_match = $_GET['id_match'] ?? null;
if (!$id_match) {
    echo json_encode(["success" => false, "message" => "ID de partida no válido"]);
    exit;
}

try {
    //  Obtener tiempo de inicio y estado actual
    $stmt = $con->prepare("SELECT start_time, fk_id_state FROM matchs WHERE id_match = ?");
    $stmt->execute([$id_match]);
    $match = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si la partida no existe o no ha comenzado, devolvemos tiempo completo
    if (!$match || $match['fk_id_state'] != 4 || !$match['start_time']) {
        echo json_encode(["success" => true, "remaining" => 300, "finalizado" => false]);
        exit;
    }

    // Calcular tiempo transcurrido
    $inicio = strtotime($match['start_time']);
    $ahora = time();
    $transcurrido = $ahora - $inicio;
    $remaining = max(0, 300 - $transcurrido);

    // Si todavía queda tiempo y no está finalizada → continuar
    if ($remaining > 0 && (int)$match['fk_id_state'] != 5) {
        echo json_encode(["success" => true, "remaining" => $remaining, "finalizado" => false]);
        exit;
    }

    // Si el tiempo terminó → finalizar partida
    $stmtJugadores = $con->prepare("
        SELECT fk_doc, pts_user
        FROM match_detail
        WHERE fk_id_match = ?
        ORDER BY pts_user DESC
    ");
    $stmtJugadores->execute([$id_match]);
    $jugadores = $stmtJugadores->fetchAll(PDO::FETCH_ASSOC);

    if (!$jugadores) {
        echo json_encode(["success" => false, "message" => "No hay jugadores en esta partida"]);
        exit;
    }

    $ganador = $jugadores[0];
    $id_finalizada = 5;
    $id_eliminado = 7;
    $id_ganador = 8;

    // Marcar partida como finalizada (solo si no lo está)
    $stmt = $con->prepare("UPDATE matchs SET fk_id_state = ? WHERE id_match = ?");
    $stmt->execute([$id_finalizada, $id_match]);

    // Marcar todos como eliminados
    $stmt = $con->prepare("UPDATE match_detail SET fk_id_state = ? WHERE fk_id_match = ?");
    $stmt->execute([$id_eliminado, $id_match]);

    // Marcar ganador
    $stmt = $con->prepare("UPDATE match_detail SET fk_id_state = ? WHERE fk_id_match = ? AND fk_doc = ?");
    $stmt->execute([$id_ganador, $id_match, $ganador['fk_doc']]);

    echo json_encode([
        "success" => true,
        "finalizado" => true,
        "ganador" => $ganador,
        "remaining" => 0,
        "message" => "⏰ Tiempo finalizado, partida cerrada."
    ]);
} catch (Throwable $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
