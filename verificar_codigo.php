<?php
session_start();

if (!isset($_SESSION['codigo_recuperacion'])) {
    // Si no hay código generado, redirige al inicio
    header("Location: recuperar_contra.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo_ingresado = $_POST['codigo'];

    if ($codigo_ingresado == $_SESSION['codigo_recuperacion']) {
        // Código correcto → redirigir a nueva contraseña
        header("Location: contra_nueva.php");
        exit();
    } else {
        $mensaje = "Código incorrecto.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verificar Código</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex items-center justify-center min-h-screen">

<div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
  <h1 class="text-2xl font-bold text-center mb-4 text-gray-800">Verificar Código</h1>
  <p class="text-center text-gray-600 mb-6">
    Ingresa el código que enviamos a tu correo para continuar con el cambio de contraseña.
  </p>

  <?php if(isset($mensaje)) : ?>
    <p class="text-red-600 text-center mb-4"><?= htmlspecialchars($mensaje) ?></p>
  <?php endif; ?>

  <form method="POST" class="space-y-4">
    <input type="text" name="codigo" placeholder="Código recibido"
      class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
    <button type="submit"
      class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-md transition">
      Verificar código
    </button>
    <a href="recuperar_contra.php" class="block text-center text-sm text-blue-600 hover:text-blue-800 font-medium mt-2">
      ← Volver a enviar código
    </a>
  </form>
</div>

</body>
</html>