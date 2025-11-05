<?php
require_once("../../database/conecction.php");
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['nickname'])) {
    $nickname = trim($_POST['nickname']);
    $db = new database();
    $con = $db->conectar();

    // 🔍 Verificar si el usuario existe antes de actualizar
    $check = $con->prepare("SELECT doc, fk_id_state FROM users WHERE TRIM(nickname) = :nickname");
    $check->bindParam(':nickname', $nickname);
    $check->execute();
    $found = $check->fetch(PDO::FETCH_ASSOC);

    if (!$found) {
        echo json_encode(['success' => false, 'error' => "Usuario no encontrado: $nickname"]);
        exit;
    }

    // 🔄 Cambiar estado a bloqueado (2)
    $stmt = $con->prepare("UPDATE users SET fk_id_state = 2 WHERE TRIM(nickname) = :nickname");
    $stmt->bindParam(':nickname', $nickname);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'nickname' => $nickname]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'No se actualizó el estado (puede que ya esté bloqueado)',
            'debug' => $found
        ]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No se recibió nickname']);
}
