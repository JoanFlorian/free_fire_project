<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

$doc = $_SESSION['doc_user'] ?? null;

if (!$doc) {
    echo json_encode(["success" => false, "error" => "No hay sesión activa."]);
    exit;
}

// Recorremos los posibles slots enviados
for ($i = 1; $i <= 4; $i++) {
    if (isset($_POST["slot$i"])) {
        $id_weapon = $_POST["slot$i"];

        // Verificamos si el slot ya existe para el usuario
        $check = $con->prepare("SELECT * FROM weapon_slot WHERE fk_id_doc = ? AND slot_number = ?");
        $check->execute([$doc, $i]);

        if ($check->rowCount() > 0) {
            // Si existe, lo actualizamos
            $update = $con->prepare("UPDATE weapon_slot SET fk_id_weapon = ? WHERE fk_id_doc = ? AND slot_number = ?");
            $update->execute([$id_weapon, $doc, $i]);
        } else {
            // Si no existe, lo insertamos
            $insert = $con->prepare("INSERT INTO weapon_slot (fk_id_doc, slot_number, fk_id_weapon) VALUES (?, ?, ?)");
            $insert->execute([$doc, $i, $id_weapon]);
        }
    }
}

echo json_encode(["success" => true]);
exit;
?>
