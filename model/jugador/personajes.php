<?php
require_once ('../../database/conecction.php');
$db = new database();
$con = $db->conectar();

session_start(); 
$doc = $_SESSION['doc_user'] ?? null;
if (!$doc) die("No hay sesión iniciada.");

// Info del usuario
$stmt_user = $con->prepare("
    SELECT u.nickname, u.fk_id_level, u.fk_id_character, 
           l.number_level, l.location_img AS level_img
    FROM users u
    JOIN level l ON l.id_level = u.fk_id_level
    WHERE u.doc = ?
");
$stmt_user->execute([$doc]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Todos los personajes
$stmt_pjs = $con->prepare("SELECT * FROM characters");
$stmt_pjs->execute();
$pjs = $stmt_pjs->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Personajes</title>
<link rel="stylesheet" href="../../controller/css/personajes.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
      <a href = "index.php" class="home-btn" title="Volver al Lobby">
        <img src="../../controller/img/home.jpeg" alt="Home"></a>
<div class="panel_pjs">
    <div class="user-info">
        <img src="../../controller/img/avatar.jfif" alt="Avatar" class="avatar">
        <div class="level">
            <p>Level <?= $user['number_level'] ?></p>
            <h3><?= htmlspecialchars($user['nickname']) ?></h3>
        </div>
        <img src="<?= "../admin/".htmlspecialchars($user['level_img']) ?>" alt="Rango" class="rango">
    </div>

    <div class="pjs-photos" id="grid-personajes">
        <?php foreach ($pjs as $pj): 
            $desbloqueado = $user['fk_id_level'] >= $pj['fk_id_level'];
        ?>
        <div class="pj" data-id="<?= $pj['id_character'] ?>" 
     style="<?= $desbloqueado ? '' : 'filter: grayscale(100%); opacity:0.5;' ?>">
    <img src="<?= "../admin/".htmlspecialchars($pj['location_img_lobby']) ?>" class="pj-photo">
    <?php if (!$desbloqueado): ?>
    <i class="fa-solid fa-lock lock-icon"></i>
    <?php endif; ?>
</div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Zona de previsualización -->
<div class="zona-central">
    <div class="pj-big" id="pj-preview" style="display:none;">
        <img id="pj-imagen" src="" alt="Personaje" class="pj-photo-big">
    </div>
    <div class="zona-derecha" id="pj-info" style="display:none;">
        <div class="descripcion_pj">
            <h2 id="pj-nombre"></h2>
            <p id="pj-descripcion"></p>
        </div>
        <button id="btn-elegir-pj" class="btn-seleccionar" style="display:none;">
            Elegir personaje
        </button>
    </div>
</div>

<script>
let pjSeleccionado = null;

document.querySelectorAll('#grid-personajes .pj').forEach(pjDiv => {
    pjDiv.addEventListener('click', async () => {
        document.querySelectorAll('#grid-personajes .pj').forEach(p => p.style.outline = 'none');
        pjDiv.style.outline = '3px solid gold';

        const id_character = pjDiv.getAttribute('data-id');
        const desbloqueado = !pjDiv.style.pointerEvents.includes('none'); // true si desbloqueado

        try {
            const res = await fetch(`personajes_detalle.php?id_character=${id_character}`);
            const data = await res.json();

            if (data.error) {
                alert(data.error);
                return;
            }

            // Mostrar zona de previsualización
            document.getElementById('pj-preview').style.display = 'flex';
            document.getElementById('pj-info').style.display = 'flex';

            // Actualizar imagen y descripción
            document.getElementById('pj-imagen').src = data.location_img_lobby;
            document.getElementById('pj-nombre').textContent = data.name;
            document.getElementById('pj-descripcion').textContent = data.description;

            // Mostrar botón solo si desbloqueado
            document.getElementById('btn-elegir-pj').style.display = desbloqueado ? 'block' : 'none';

            // Guardar selección solo si desbloqueado
            pjSeleccionado = desbloqueado ? id_character : null;

        } catch(err) {
            console.error("Error al cargar personaje:", err);
        }
    });
});

// Botón elegir personaje
document.getElementById('btn-elegir-pj').addEventListener('click', async () => {
    if (!pjSeleccionado) return;

    try {
        const res = await fetch('actualizar_character.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id_character=${pjSeleccionado}`
        });
        const data = await res.json();

        if (data.success) {
            alert('Personaje actualizado correctamente.');
             window.location.href = 'index.php';
        } else {
            alert(data.error || 'Error al actualizar personaje.');
        }
    } catch(err) {
        console.error("Error al actualizar personaje:", err);
    }
});
</script>
</body>
</html>
