<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

// ✅ Conexión a la base de datos
$host = "localhost";
$dbname = "free_fire_db";
$user = "root";
$pass = "";

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Error de conexión: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"]);

    // ✅ Verificar si el correo existe en la base de datos
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :correo");
    $stmt->execute(['correo' => $correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        // ❌ Si no existe, mostrar error
        $error = "El correo no está registrado en nuestra base de datos.";
    } else {
        // ✅ Si el correo existe, enviar código
        $codigo = rand(100000, 999999);

        $mail = new PHPMailer(true);

        try {
            // Configuración SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'felipeuruena025@gmail.com'; // Tu correo
            $mail->Password = 'ylxh tqav tfii klko';       // Contraseña de aplicación
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('felipeuruena025@gmail.com', 'Soporte Free Fire');
            $mail->addAddress($correo);

            $mail->isHTML(true);
            $mail->Subject = 'Código de recuperación de contraseña';
            $mail->Body = "
                <div style='font-family: Arial, sans-serif;'>
                  <h2 style='color:#1a73e8;'>Recuperación de Contraseña</h2>
                  <p>Tu código de recuperación es:</p>
                  <h1 style='color:#333;'>$codigo</h1>
                  <p>Ingresa este código en la página para continuar con el proceso.</p>
                </div>
            ";

            $mail->send();

            // ✅ Guardar en sesión
            $_SESSION['correo_recuperacion'] = $correo;
            $_SESSION['codigo_recuperacion'] = $codigo;

            header("Location: verificar_codigo.php");
            exit();

        } catch (Exception $e) {
            $error = "Error al enviar el correo: " . $mail->ErrorInfo;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recuperar Contraseña</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex items-center justify-center min-h-screen">

<div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
  <h1 class="text-2xl font-bold text-center mb-4 text-gray-800">Recuperar Contraseña</h1>

  <?php if(isset($error)) : ?>
    <p class="text-red-600 text-center mb-4"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" class="space-y-4">
    <input type="email" name="correo" placeholder="Correo electrónico"
      class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
    <button type="submit"
      class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-md transition">
      Enviar código
    </button>
    <a href="login.html" class="block text-center text-sm text-blue-600 hover:text-blue-800 font-medium">
      ← Volver al inicio de sesión
    </a>
  </form>
</div>

</body>
</html>
