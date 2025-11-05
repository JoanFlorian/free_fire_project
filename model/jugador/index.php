<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar(); 
session_start();

$doc = $_SESSION['doc_user'];
$role = $_SESSION['tipo'] ;
if (!isset($_SESSION['doc_user'])) {
    header("Location: ../../login.html");
    exit();
}

// Evitar cache del navegador
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$stmt_user = $con->prepare("
    SELECT u.nickname, l.number_level, l.location_img AS imagen_nivel, c.location_img_lobby, u.points, world.name_world      
    FROM users u
    JOIN level l ON u.fk_id_level = l.id_level
    JOIN characters c ON u.fk_id_character = c.id_character
    JOIN world ON u.fk_id_world = world.id_world
    WHERE u.doc = ?
");
$stmt_user->execute([$doc]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal Page</title>
    <link rel="stylesheet" href="../../controller/css/indexstyles.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
</head>
<body>
    <div class="left_panel">
        <div class="user-info">
            <div class="avatar-container">
    <img src="../../controller/img/avatar.jfif" alt="User Avatar" class="avatar" id="avatar">
    <div class="logout-menu" id="logoutMenu">
        <button onclick="window.location.href='../../logout.php'">Cerrar sesión</button>
    </div>
</div>
            <div class="level">
    <p>Level <?= $user['number_level'] ?></p>
    <h3><?= $user['nickname'] ?></h3>

    <?php
        $points = $user['points'];

        // Obtener el nivel actual
        $currentLevel = $user['number_level'];

        // Obtener el nivel máximo de la tabla
        $stmt_maxlvl = $con->query("SELECT MAX(id_level) AS max_level FROM level");
        $maxLevelRow = $stmt_maxlvl->fetch(PDO::FETCH_ASSOC);
        $maxLevel = $maxLevelRow['max_level'];

        // Obtener los límites del nivel actual
        $stmt_lvl = $con->prepare("SELECT min_points, max_points FROM level WHERE id_level = ?");
        $stmt_lvl->execute([$currentLevel]);
        $level_data = $stmt_lvl->fetch(PDO::FETCH_ASSOC);

        $min = $level_data['min_points'];
        $max = $level_data['max_points'];

        if ($currentLevel < $maxLevel) {
            // Jugador con niveles intermedios
            $progress = ($points - $min) / ($max - $min) * 100;
            if ($progress < 0) $progress = 0;
            if ($progress > 100) $progress = 100;
        } else {
            // Jugador en el nivel máximo
            $progress = 100;
        }
    ?>

    <div class="progress-container">
        <div class="progress-bar" style="width: <?= $progress ?>%;"></div>
    </div>

    <div class="progress-text">
        <?php if ($currentLevel < $maxLevel): ?>
            <span><?= $points ?> pts</span>
            <span><?= " --> ". ($max - $points) ?> pts para subir</span>
        <?php else: ?>
            <span><?= $points ?> pts (Nivel máximo)</span>
        <?php endif; ?>
    </div>
</div>
            <img src="<?= "../admin/".$user['imagen_nivel']?>" alt="" class="rango"/>
        </div>
        <div class="btons">
            <button class="btn" onclick="window.location.href='personajes.php'">
                <span class="material-icons"></span>Personajes
            </button>
            <button class="btn" onclick="window.location.href='armas.php'"><img src="" class="icon-bton">Armas</button>
            <button class="btn" onclick="window.location.href='estadisticas.php'"><img src="" class="icon-bton">Estadisticas</button>
        </div>
    </div>

    <div class="pjs">
 
            <img src="<?= "../admin/".$user['location_img_lobby'] ?>" alt=" " class="personaje"/>
    
    </div>

    <div class="match-options">
        <?php  ?>
            <button class="mundos">
                <a href="select_world.php"><div><?= $user['name_world'] ?><p>Mundos</p></div></a
                <span class="material-icons"></span>
            </button>
        <button class="iniciar" onClick="window.location.href='iniciar.php'">INICIAR</button>
    </div>
    <script>
const avatar = document.getElementById('avatar');
const logoutMenu = document.getElementById('logoutMenu');

avatar.addEventListener('click', () => {
    logoutMenu.style.display = logoutMenu.style.display === 'block' ? 'none' : 'block';
});

// Cierra el menú si haces clic fuera del avatar
window.addEventListener('click', (e) => {
    if (!avatar.contains(e.target) && !logoutMenu.contains(e.target)) {
        logoutMenu.style.display = 'none';
    }
});
setInterval(async () => {
    try {
        const res = await fetch(`obtener_estado_personal.php?id_match=${id_match}`);
        const data = await res.json();
        if (!data.success) return;

        const jugador = data.player;

        console.log("🟢 Estado jugador:", jugador.fk_id_state, "Salud:", jugador.health);

        // Forzar modal si jugador eliminado y no se mostró aún
        if (jugador.fk_id_state === 7 && !modalMostradoEliminado) {
            console.log("⚠️ Jugador eliminado detectado, mostrando modal...");
            modalMostradoEliminado = true;
            mostrarModalEliminado(jugador);
        }
    } catch(e) {
        console.error("❌ Error depurador modal eliminado:", e);
    }
}, 2000);
</script>
</body>
</html>
