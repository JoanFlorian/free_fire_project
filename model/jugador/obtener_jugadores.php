<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['doc_user'])) {
    echo json_encode(["success" => false, "message" => "Sesión no iniciada"]);
    exit();
}

$id_match = $_GET['id_match'] ?? null;
if (!$id_match) {
    echo json_encode(["success" => false, "message" => "ID de partida no válido"]);
    exit();
}

try {
    $stmt = $con->prepare("
    SELECT 
        u.doc,
        u.nickname,
        u.fk_id_character,
        md.health,
        md.fk_id_state,
        s.name_state,
        md.bonus_head,
        md.bonus_body,
        c.location_img_match  -- <-- agregar aquí
    FROM match_detail md
    JOIN users u ON md.fk_doc = u.doc
    JOIN state s ON md.fk_id_state = s.id_state
    JOIN characters c ON u.fk_id_character = c.id_character  -- <-- unir tabla characters
    WHERE md.fk_id_match = ?
");
    $stmt->execute([$id_match]);
    $jugadores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["success" => true, "jugadores" => $jugadores]);
} catch (Throwable $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
