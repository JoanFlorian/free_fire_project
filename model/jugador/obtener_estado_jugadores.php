<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();

session_start();
if (!isset($_SESSION['doc_user'])) {
    echo json_encode(["success" => false]);
    exit();
}

$id_match = $_GET['id_match'] ?? null;
if (!$id_match) {
    echo json_encode(["success" => false]);
    exit();
}

$stmt = $con->prepare("
    SELECT 
        u.doc,
        u.nickname,
        md.health,
        s.name_state
    FROM match_detail md
    JOIN users u ON md.fk_doc = u.doc
    JOIN state s ON md.fk_id_state = s.id_state
    WHERE md.fk_id_match = ?
");
$stmt->execute([$id_match]);
$jugadores = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(["success" => true, "jugadores" => $jugadores]);
