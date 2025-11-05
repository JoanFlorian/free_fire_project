<?php
require_once("../../database/conecction.php");
header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../PHPMailer-master/src/Exception.php';
require '../../PHPMailer-master/src/PHPMailer.php';
require '../../PHPMailer-master/src/SMTP.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['nickname'])) {
    $nickname = trim($_POST['nickname']);
    $db = new database();
    $con = $db->conectar();

    // Obtener el email y nombre del usuario antes de actualizar
    $query = $con->prepare("SELECT email, nickname FROM users WHERE TRIM(nickname) = :nickname");
    $query->bindParam(':nickname', $nickname);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
        exit;
    }

    // Cambiar estado a activo (1)
    $stmt = $con->prepare("UPDATE users SET fk_id_state = 1 WHERE TRIM(nickname) = :nickname");
    $stmt->bindParam(':nickname', $nickname);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {

        // --- Enviar correo de notificación ---
        $mailEnviado = false;
        $errorCorreo = '';

        try {
            $mail = new PHPMailer(true);

            // Configuración SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'felipeuruena025@gmail.com'; // tu correo
            $mail->Password = 'ylxh tqav tfii klko';       // tu contraseña de aplicación
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Configuración del correo
            $mail->setFrom('felipeuruena025@gmail.com', 'Administración Free Fire');
            $mail->addAddress($user['email'], $user['nickname']);
            $mail->isHTML(true);
            $mail->Subject = '¡Tu cuenta ha sido desbloqueada!';
            $mail->Body = "
                <div style='font-family: Arial, sans-serif; padding:15px; background:#f9fafb; border-radius:10px;'>
                    <h2 style='color:#16a34a;'>¡Hola {$user['nickname']}!</h2>
                    <p>Tu cuenta ha sido <strong>desbloqueada</strong> correctamente por el equipo de administración.</p>
                    <p>Ya puedes volver a iniciar sesión y disfrutar del juego.</p>
                    <p style='color:#555;'>Si no reconoces esta acción, por favor contacta a soporte inmediatamente.</p>
                    <br>
                    <p style='font-size:12px;color:#999;'>Free Fire Admin © 2025</p>
                </div>
            ";

            $mail->send();
            $mailEnviado = true;

        } catch (Exception $e) {
            $errorCorreo = $mail->ErrorInfo;
        }

        // Recuperar lista actualizada de jugadores activos
        $users = $con->prepare("SELECT * FROM users WHERE fk_id_rol = 1 AND fk_id_state = 1 ORDER BY entry_date DESC");
        $users->execute();
        $usuarios = $users->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'usuarios' => $usuarios,
            'correo' => $mailEnviado ? 'enviado' : 'error: ' . $errorCorreo
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'No se actualizó el estado']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No se recibió nickname']);
}
