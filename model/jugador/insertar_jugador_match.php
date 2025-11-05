<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

// Verificar sesión
if (!isset($_SESSION['doc_user'])) {
    header("Location: ../../login.php");
    exit();
}

$doc = $_SESSION['doc_user'];

//  Obtener ID del match
if (!isset($_GET['id_match']) || empty($_GET['id_match'])) {
    echo "<script>alert('No se recibió el ID de la sala.'); window.history.back();</script>";
    exit();
}

$id_match = intval($_GET['id_match']);

// Verificar si el jugador ya está en la sala
$check = $con->prepare("SELECT id_detail FROM match_detail WHERE fk_id_match = ? AND fk_doc = ?");
$check->execute([$id_match, $doc]);

if ($check->rowCount() > 0) {
    // Ya está en la sala → Redirige directamente al juego
    header("Location: juego.php?id_match=$id_match");
    exit();
}

//  Insertar jugador en match_detail (estado 3 = en_espera)
$insert = $con->prepare("
    INSERT INTO match_detail (fk_id_match, fk_doc, health, pts_user, head_shots, body_shots, fk_id_state)
    VALUES (?, ?, 100, 0, 0, 0, 3)
");

if ($insert->execute([$id_match, $doc])) {
    //  Redirigir al juego
    header("Location: juego.php?id_match=$id_match");
    echo "✅ Insert exitoso";
    exit();
} else {
    $errorInfo = $insert->errorInfo();
    echo "<script>alert('Error al unirse a la sala.'); window.history.back();</script>";
    echo "❌ Error al insertar: ";
    var_dump($errorInfo);
}
?>
