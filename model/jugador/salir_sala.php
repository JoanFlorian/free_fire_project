<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    if (!isset($_SESSION['doc_user'])) {
        echo json_encode(["success" => false, "message" => "Sesión no iniciada."]);
        exit;
    }

    $doc = $_SESSION['doc_user'];
    $id_match = $_POST['id_match'] ?? 0;

    // Eliminar al jugador de la sala
    $stmt = $con->prepare("DELETE FROM match_detail WHERE fk_id_match = ? AND fk_doc = ?");
    $stmt->execute([$id_match, $doc]);

    echo json_encode(["success" => true, "message" => "Has salido de la sala."]);

} catch (Throwable $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
