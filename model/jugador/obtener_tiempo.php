<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();

$id_match = $_GET['id_match'] ?? 0;

$stmt = $con->prepare("SELECT start_time, fk_id_state FROM matchs WHERE id_match = ?");
$stmt->execute([$id_match]);
$match = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$match || !$match['start_time']) {
    echo json_encode(["success" => false, "message" => "Partida no iniciada"]);
    exit();
}

$duracion = 300; // segundos (5 minutos)
$start = strtotime($match['start_time']);
$ahora = time();
$transcurrido = $ahora - $start;
$restante = max(0, $duracion - $transcurrido);

echo json_encode([
    "success" => true,
    "tiempo_restante" => $restante,
    "estado" => $match['fk_id_state']
]);