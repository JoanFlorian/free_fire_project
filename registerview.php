<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="controller/css/registerstyles.css">   
</head>
<body>
    <div class="login-container">
        <div class="login-side">
            <img src="controller/img/logo.png" alt="Logo" class="logo">
            <form class="login-form" id="login-form" name="login-form" action="register.php" method="POST">
                <h1> Registro</h1>
                <div id="message"></div>
                <label for="doc">Número de identificación</label>
            <input type="text" id="doc" name="doc" placeholder="Ingresa tu número de identificación" required>

            <label for="first_name">Primer nombre</label>
            <input type="text" id="first_name" name="first_name" placeholder="Ingresa tu primer nombre" required>

            <label for="others_names">Otros nombres</label>
            <input type="text" id="others_names" name="others_names" placeholder="Ingresa otros nombres">

            <label for="first_last_name">Primer apellido</label>
            <input type="text" id="first_last_name" name="first_last_name" placeholder="Ingresa tu primer apellido" required>

            <label for="others_last_names">Otros apellidos</label>
            <input type="text" id="others_last_names" name="others_last_names" placeholder="Ingresa otros apellidos">

            <label for="nickname">Nickname</label>
            <input type="text" id="nickname" name="nickname" placeholder="Ingresa tu nickname" required>

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" placeholder="Ingresa tu correo electrónico" required>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>

            <label for="confirm_password">Confirmar contraseña</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirma tu contraseña" required>
            <label for="id_rol">Rol</label>
            <select id="id_rol" name="id_rol" required>
            <option value="">Selecciona un rol</option>
            <?php
            require_once("database/conecction.php");
            $db = new database();
            $con = $db->conectar();

           $roles = $con->prepare("SELECT id_rol, rol FROM rol WHERE id_rol = 1");
    $roles->execute();
            while ($row = $roles->fetch(PDO::FETCH_ASSOC)) {
                echo '<option value="'.$row['id_rol'].'">'.htmlspecialchars($row['rol']).'</option>';
            }
    ?>
</select>
                <button type="submit" class="btn-register">Registrar</button>
            </form>
           
        </div>
        <div class="login-img">
            <img src="controller/img/login-img.jpg" alt="Login Image">
        </div>
        <script>
document.getElementById('login-form').addEventListener('submit', async function(e) {
    e.preventDefault(); 
    const formData = new FormData(this);

    try {
        const response = await fetch('register.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        const messageDiv = document.getElementById('message');
        if (data.error) {
            messageDiv.innerHTML = `<p style="color:red">${data.error}</p>`;
        } else if (data.message) {
            messageDiv.innerHTML = `<p style="color:green">${data.message}</p>`;
            this.reset();
            // Redirección después del registro exitoso
            window.location.href = 'login.html';
        }
    } catch (err) {
        console.error('Error al enviar el formulario:', err);
        document.getElementById('message').innerHTML = `<p style="color:red">Ocurrió un error al enviar el formulario.</p>`;
    }
});

</script>

</body>
</html>