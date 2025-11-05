<?php
require_once("database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();
file_put_contents('log.txt', print_r($_POST, true), FILE_APPEND);

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $doc = $_POST['doc'] ?? '';
        $first_name = $_POST['first_name'] ?? '';
        $others_names = $_POST['others_names'] ?? '';
        $first_last_name = $_POST['first_last_name'] ?? '';
        $others_last_names = $_POST['others_last_names'] ?? '';
        $nickname = $_POST['nickname'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $fk_id_rol = $_POST['id_rol'] ?? '';

        // Validación de campos requeridos
        if ($doc === "" || $first_name === "" || $first_last_name === "" || $nickname === "" || $email === "" || $password === "" || $fk_id_rol === "") {
            echo json_encode(['error' => 'Todos los campos obligatorios deben ser diligenciados.']);
            exit;
        }

        // Verificación de contraseñas
        if ($password !== $confirm_password) {
            echo json_encode(['error' => 'Las contraseñas no coinciden.']);
            exit;
        }

        // Validación de email único
        $validacion = $con->prepare("SELECT * FROM users WHERE email = ? OR nickname = ? OR doc = ?");
        $validacion->execute([$email, $nickname, $doc]);
        if ($validacion->rowCount() > 0) {
            echo json_encode(['error' => 'El usuario ya ha sido registrado.']);
            exit;
        }

        // Cifrado de contraseña
        $password_cifrado = password_hash($password, PASSWORD_DEFAULT, ["cost" => 12]);

        // Insertar en base de datos
        $sql = $con->prepare("INSERT INTO users 
    (doc, first_name, others_names, first_last_name, others_last_names, nickname, email, password, fk_id_rol, points, entry_date, fk_id_character, fk_id_world, fk_id_level) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)");

$sql->execute([
    $doc,
    $first_name,
    $others_names,
    $first_last_name,
    $others_last_names,
    $nickname,
    $email,
    $password_cifrado,
    $fk_id_rol,
    0,   // points por defecto
    1,   // fk_id_character
    1,   // fk_id_world
    1,   // fk_id_level
]);
        echo json_encode(['message' => 'Usuario registrado exitosamente.']);
        exit;

    } else {
        echo json_encode(['error' => 'Método no permitido']);
        exit;
    }
} catch(Exception $e) {
    echo json_encode(['error' => 'Error en el servidor: '.$e->getMessage()]);
    exit;
}
?>
