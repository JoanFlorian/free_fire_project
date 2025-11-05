<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
header('Content-Type: application/json');

$id_world = $_GET['id_world'] ?? 0;

try {
    $stmt = $con->prepare("
        INSERT INTO matchs (creation_date, fk_id_state, fk_id_world)
        VALUES (NOW(), (SELECT id_state FROM state WHERE name_state = 'en_espera' LIMIT 1), ?)
    ");
    $stmt->execute([$id_world]);
    echo json_encode(["success" => true]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
