<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

header("Content-Type: application/json");

$id_match = $_POST['id_match'] ?? null;
if (!$id_match) {
    echo json_encode(["success" => false, "message" => "ID de partida inválido."]);
    exit();
}

try {
  
    $stmtTime = $con->prepare("SELECT start_time FROM matchs WHERE id_match = ?");
$stmtTime->execute([$id_match]);
$matchTime = $stmtTime->fetch(PDO::FETCH_ASSOC);
$start = strtotime($matchTime['start_time']);
$ahora = time();

if (($ahora - $start) < 300) { // aún no han pasado 5 minutos
    echo json_encode(["success" => false, "message" => "La partida aún no ha terminado."]);
    exit();
}

  $id_finalizada = 5;
    // Obtener ganador (mayor puntaje)
    $stmt = $con->prepare("
        SELECT fk_doc, pts_user 
        FROM match_detail 
        WHERE fk_id_match = ? 
        ORDER BY pts_user DESC 
        LIMIT 1
    ");
    $stmt->execute([$id_match]);
    $ganador = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ganador) {
        echo json_encode(["success" => false, "message" => "No se encontraron jugadores en la partida."]);
        exit();
    }

    $winner_doc = $ganador['fk_doc'];

    // Marcar partida como finalizada
    $updMatch = $con->prepare("UPDATE matchs SET fk_id_state = ? WHERE id_match = ?");
    $updMatch->execute([$id_finalizada, $id_match]);

    // Actualizar puntos totales del ganador en users
    $sumPts = $con->prepare("
        UPDATE users u
        JOIN match_detail md ON u.doc = md.fk_doc
        SET u.points = u.points + md.pts_user
        WHERE md.fk_id_match = ?
    ");
    $sumPts->execute([$id_match]);



    // Obtener todos los jugadores de la partida con sus stats
    $stmtJugadores = $con->prepare("
        SELECT u.doc, u.nickname, u.fk_id_state, md.pts_user, md.head_shots, md.body_shots, c.location_img_match
        FROM users u
        JOIN match_detail md ON u.doc = md.fk_doc
        JOIN characters c ON u.fk_id_character = c.id_character
        WHERE md.fk_id_match = ?
    ");
    $stmtJugadores->execute([$id_match]);
    $jugadores = $stmtJugadores->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "winner_doc" => $winner_doc,
        "winner_name" => $ganador ? $ganador['fk_doc'] : "Desconocido",
        "jugadores" => $jugadores
    ]);

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
