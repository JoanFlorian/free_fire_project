<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();

header("Content-Type: application/json; charset=utf-8");

// Validar GET
if (!isset($_GET['id_character'])) {
    echo json_encode(["error" => "No se especificó el personaje."]);
    exit;
}

$id_character = $_GET['id_character'];

// Obtener datos del personaje
$stmt = $con->prepare("
    SELECT id_character, name, description, location_img_lobby
    FROM characters
    WHERE id_character = ?
");
$stmt->execute([$id_character]);
$personaje = $stmt->fetch(PDO::FETCH_ASSOC);

if ($personaje) {
    // Asegurar que la ruta de la imagen sea completa
    if (substr($personaje['location_img_lobby'], 0, 2) !== '..') {
        $personaje['location_img_lobby'] = "../admin/" . $personaje['location_img_lobby'];
    }

    echo json_encode($personaje, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(["error" => "Personaje no encontrado."]);
}
?>
