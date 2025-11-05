<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();

if (!isset($_GET['id_weapon'])) {
    echo json_encode(["error" => "No se recibió el ID del arma"]);
    exit;
}

$id_weapon = $_GET['id_weapon'];

$stmt = $con->prepare("
    SELECT w.id_weapon, w.name, w.bullets, w.location_img, w.fk_id_level, wc.category
    FROM weapon w
    JOIN weapon_category wc ON w.fk_id_category = wc.id_category
    WHERE w.id_weapon = ?
");
$stmt->execute([$id_weapon]);
$weapon = $stmt->fetch(PDO::FETCH_ASSOC);

if ($weapon) {
    // Aseguramos que la ruta sea correcta (relativa al navegador)
    $weapon['location_img'] = "../admin/" . $weapon['location_img'];
    echo json_encode($weapon);
} else {
    echo json_encode(["error" => "Arma no encontrada"]);
}
?>
