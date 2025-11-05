<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

if (!isset($_SESSION['doc_user'])) {
    echo "Sesión no válida";
    exit();
}

$doc = $_SESSION['doc_user'];
$id_world = $_POST['id_world'] ?? null;

if (!$id_world) {
    echo "Error: no se recibió el mundo.";
    exit();
}

$stmt = $con->prepare("UPDATE users SET fk_id_world = ? WHERE doc = ?");
if ($stmt->execute([$id_world, $doc])) {
    echo "Mundo actualizado correctamente.";
} else {
    echo "Error al actualizar el mundo.";
}
?>
