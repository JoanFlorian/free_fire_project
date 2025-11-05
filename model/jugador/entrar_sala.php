<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['doc_user'])) {
    echo json_encode(["success" => false, "message" => "Sesión no iniciada"]);
    exit();
}

$doc = $_SESSION['doc_user'];
$id_match = $_POST['id_match'] ?? null;

if (!$id_match) {
    echo json_encode(["success" => false, "message" => "ID de sala no proporcionado"]);
    exit();
}

try {
    // 🧩 Verificar si el jugador ya está dentro de esta sala
    $stmt_check = $con->prepare("SELECT COUNT(*) FROM match_detail WHERE fk_id_match = ? AND fk_doc = ?");
    $stmt_check->execute([$id_match, $doc]);
    $existe = $stmt_check->fetchColumn();

    if ($existe > 0) {
        echo json_encode(["success" => true, "message" => "Ya estabas en la sala."]);
        exit();
    }

    // 🩹 Insertar jugador con estado 'en_espera' (3)
    $stmt_insert = $con->prepare("
        INSERT INTO match_detail (fk_id_match, fk_doc, health, pts_user, head_shots, body_shots, fk_id_state)
        VALUES (?, ?, 100, 0, 0, 0, 3)
    ");
    $stmt_insert->execute([$id_match, $doc]);

    echo json_encode(["success" => true, "redirect" => "juego.php?id_match=$id_match"]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
