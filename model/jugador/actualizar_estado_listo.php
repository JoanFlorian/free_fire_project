<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['doc_user'])) {
    echo json_encode(["success" => false, "message" => "Sesión no iniciada."]);
    exit();
}

$doc = $_SESSION['doc_user'];
$id_match = $_POST['id_match'] ?? null;

if (!$id_match) {
    echo json_encode(["success" => false, "message" => "ID de partida inválido."]);
    exit();
}

// IDs de estados
$id_espera = 3;
$id_en_juego = 4;
$id_vivo = 6;
$id_listo = 9;

//  Obtener estado actual del jugador
$stmt = $con->prepare("SELECT fk_id_state FROM match_detail WHERE fk_doc = ? AND fk_id_match = ?");
$stmt->execute([$doc, $id_match]);
$current_state = $stmt->fetchColumn();

if ($current_state === false) {
    echo json_encode(["success" => false, "message" => "Jugador no encontrado en la sala"]);
    exit();
}

//  Cambiar estado: en espera <-> listo
$new_state = ($current_state == $id_listo) ? $id_espera : $id_listo;

$upd = $con->prepare("UPDATE match_detail SET fk_id_state = ? WHERE fk_doc = ? AND fk_id_match = ?");
$upd->execute([$new_state, $doc, $id_match]);

//  Verificar si todos los jugadores están listos
$stmt_all = $con->prepare("SELECT COUNT(*) FROM match_detail WHERE fk_id_match = ? AND fk_id_state != ?");
$stmt_all->execute([$id_match, $id_listo]);
$no_listos = (int)$stmt_all->fetchColumn();
$stmt_ready = $con->prepare("SELECT COUNT(*) FROM match_detail WHERE fk_id_match = ? AND fk_id_state = ?");
$stmt_ready->execute([$id_match, $id_listo]);
$ready_count = (int)$stmt_ready->fetchColumn();

// Si todos están listos y hay más de un jugador, inicia partida
if ($no_listos === 0 && $ready_count > 1) {

    // ✅ Nuevo: solo iniciar si el match aún NO tiene start_time (evita reinicios)
    $stmt_check_time = $con->prepare("SELECT start_time FROM matchs WHERE id_match = ?");
    $stmt_check_time->execute([$id_match]);
    $existing_time = $stmt_check_time->fetchColumn();

    if (empty($existing_time)) {
        // Cambiar partida a en_juego y registrar hora de inicio
        $upd_match = $con->prepare("UPDATE matchs SET fk_id_state = ?, start_time = NOW() WHERE id_match = ?");
        $upd_match->execute([$id_en_juego, $id_match]);
    } else {
        // Si ya tenía start_time, solo aseguramos estado “en_juego”
        $upd_match = $con->prepare("UPDATE matchs SET fk_id_state = ? WHERE id_match = ?");
        $upd_match->execute([$id_en_juego, $id_match]);
    }

    // Cambiar todos los jugadores a “vivo”
    $upd_players = $con->prepare("UPDATE match_detail SET fk_id_state = ? WHERE fk_id_match = ?");
    $upd_players->execute([$id_vivo, $id_match]);
}

echo json_encode(["success" => true, "nuevo_estado" => $new_state]);
