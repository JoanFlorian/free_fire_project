<?php
// Activar buffer de salida para evitar errores con header()
ob_start();
session_start();
require_once("../database/conecction.php");

// Conectar a la base de datos
$con = new database();
$sql = $con->conectar();

// Solo procesar si el formulario se envió
if (isset($_POST['inicio'])) {

    $nickname = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $sql->prepare("
        SELECT 
            u.doc, 
            u.nickname, 
            u.password, 
            u.fk_id_rol, 
            u.fk_id_state, 
            u.last_login,
            r.rol AS nombre_rol
        FROM users u
        INNER JOIN rol r ON u.fk_id_rol = r.id_rol
        WHERE u.nickname = ?
    ");
    $stmt->execute([$nickname]);
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($fila && password_verify($password, $fila['password'])) {

        // Guardar datos en sesión
        $_SESSION['doc_user'] = $fila['doc'];
        $_SESSION['tipo'] = $fila['fk_id_rol'];

        // --- Verificar inactividad (solo para jugadores) ---
        if ($fila['fk_id_rol'] == 1) {
            if (!empty($fila['last_login'])) {
                $ultimoLogin = new DateTime($fila['last_login']);
                $hoy = new DateTime();
                $diferencia = $ultimoLogin->diff($hoy)->days;

                if ($diferencia >= 10) {
                    // Bloquear usuario inactivo
                    $update = $sql->prepare("UPDATE users SET fk_id_state = 2 WHERE doc = ?");
                    $update->execute([$fila['doc']]);

                    // Redirigir con mensaje de bloqueo por inactividad
                    header("Location: ../blockuser.html?razon=inactividad");
                    exit();
                }
            }
        }

        // --- Actualizar fecha de último acceso ---
        $updateLogin = $sql->prepare("UPDATE users SET last_login = NOW() WHERE doc = ?");
        $updateLogin->execute([$fila['doc']]);

        // --- Continuar flujo normal ---
        if ($_SESSION['tipo'] == 1) { // Jugador
            if ($fila['fk_id_state'] == 1) {
                header("Location: ../model/jugador/index.php");
            } elseif ($fila['fk_id_state'] == 2) {
                header("Location: ../blockuser.html?razon=bloqueado");
            } else {
                header("Location: ../login.html?error=estado_desconocido");
            }
            exit();

        } elseif ($_SESSION['tipo'] == 2) { // Admin
            header("Location: ../model/admin/index.php");
            exit();
        }

    } else {
        // Credenciales incorrectas
        header("Location: ../login.html?error=usuario_o_contraseña_incorrectos");
        exit();
    }
}
