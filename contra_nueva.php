<?php
session_start(); // ✅ Importante para acceder a la sesión

require_once('database/conecction.php');
$db = new database();
$conexion = $db->conectar();

// Verificar que exista el correo en sesión
if (!isset($_SESSION['correo_recuperacion'])) {
    header("Location: recuperar_contra.php");
    exit();
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_SESSION['correo_recuperacion']; // Tomamos el correo de la sesión
    $nueva = $_POST['nueva_contra'] ?? '';
    $confirmar = $_POST['confirmar_contra'] ?? '';

    // Verificar que ambas contraseñas coincidan
    if ($nueva !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {
        $hash = password_hash($nueva, PASSWORD_DEFAULT, ["cost" => 12]); // Hash seguro

        // Actualizar contraseña
        $update = $conexion->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->execute([$hash, $correo]);

        // Limpiar datos de sesión
        unset($_SESSION['codigo_recuperacion'], $_SESSION['correo_recuperacion']);

        // Redirigir a login.html
        echo "<script>
                alert('Contraseña cambiada correctamente');
                window.location='login.html';
              </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restablecer Contraseña</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen font-sans">

<div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
  <div class="flex justify-center mb-6">
    <img src="página_de_inicio_de_free_fire/img/free fire.jpg" alt="Free Fire Logo" class="h-10">
  </div>

  <h2 class="text-2xl font-bold text-center mb-4 text-gray-800">Restablecer Contraseña</h2>
  <p class="text-center text-gray-600 mb-6">
    Ingresa tu nueva contraseña y confírmala para finalizar el proceso.
  </p>

  <?php if($mensaje): ?>
    <p class="text-red-600 text-center mb-4"><?= htmlspecialchars($mensaje) ?></p>
  <?php endif; ?>

  <form method="POST" class="space-y-4">
    <div>
      <input type="password" name="nueva_contra" placeholder="Nueva contraseña"
        class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none"
        required>
    </div>

    <div>
      <input type="password" name="confirmar_contra" placeholder="Confirmar contraseña"
        class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none"
        required>
    </div>

    <button type="submit"
      class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-md transition">
      Cambiar contraseña
    </button>

    <a href="login.html"
      class="block text-center text-sm text-blue-600 hover:text-blue-800 font-medium">
      ← Volver al inicio de sesión
    </a>
  </form>
</div>

</body>
</html>