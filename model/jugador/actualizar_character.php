<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();

session_start();

header("Content-Type: application/json; charset=utf-8");

// Verificar sesión
$doc = $_SESSION['doc_user'] ?? null;
if (!$doc) {
    echo json_encode(["error" => "No hay sesión iniciada."]);
    exit;
}

// Verificar POST
$id_character = $_POST['id_character'] ?? null;
if (!$id_character || !is_numeric($id_character)) {
    echo json_encode(["error" => "ID de personaje inválido."]);
    exit;
}

// Verificar que el personaje exista
$stmt_check = $con->prepare("SELECT id_character, fk_id_level FROM characters WHERE id_character = ?");
$stmt_check->execute([$id_character]);
$personaje = $stmt_check->fetch(PDO::FETCH_ASSOC);

if (!$personaje) {
    echo json_encode(["error" => "Personaje no encontrado."]);
    exit;
}

// Obtener nivel del usuario
$stmt_user = $con->prepare("SELECT fk_id_level FROM users WHERE doc = ?");
$stmt_user->execute([$doc]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["error" => "Usuario no encontrado."]);
    exit;
}

// Verificar que el usuario tenga nivel suficiente
if ($user['fk_id_level'] < $personaje['fk_id_level']) {
    echo json_encode(["error" => "No tienes nivel suficiente para este personaje."]);
    exit;
}

// Actualizar el personaje del usuario
$stmt_current = $con->prepare("SELECT fk_id_character FROM users WHERE doc = ?");
$stmt_current->execute([$doc]);
$current = $stmt_current->fetch(PDO::FETCH_ASSOC);

if ($current && $current['fk_id_character'] == $id_character) {
    echo json_encode(["error" => "Ya tienes seleccionado este personaje."]);
    exit;
}

// Actualizar el personaje
$stmt_update = $con->prepare("UPDATE users SET fk_id_character = ? WHERE doc = ?");
$ok = $stmt_update->execute([$id_character, $doc]);

if ($ok) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => "No se pudo actualizar el personaje."]);
}
?>
