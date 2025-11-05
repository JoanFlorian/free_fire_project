<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

$doc = $_SESSION['doc_user'];
$role = $_SESSION['tipo'];

$stmt_user = $con->prepare("
    SELECT u.nickname, l.number_level, l.location_img AS imagen_nivel, 
           c.location_img_lobby, u.points, world.name_world      
    FROM users u
    JOIN level l ON u.fk_id_level = l.id_level
    JOIN characters c ON u.fk_id_character = c.id_character
    JOIN world ON u.fk_id_world = world.id_world
    WHERE u.doc = ?
");
$stmt_user->execute([$doc]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);
$slots_stmt = $con->prepare("
    SELECT * FROM weapon_slot WHERE fk_id_doc = ?
    ORDER BY slot_number ASC
");
$slots_stmt->execute([$doc]);
$weapon_slots = $slots_stmt->fetchAll(PDO::FETCH_ASSOC);

// Creamos un array asociativo para acceso fácil:
$slots_data = [];
foreach ($weapon_slots as $slot) {
    $slots_data[$slot['slot_number']] = $slot['fk_id_weapon'];
}
$armas = $con->prepare("
    SELECT weapon.*, weapon_category.category 
    FROM weapon 
    JOIN weapon_category ON weapon.fk_id_category = weapon_category.id_category
");
$armas->execute();
$armas = $armas->fetchAll(PDO::FETCH_ASSOC);



$armas_categorias = $con->prepare("SELECT * FROM weapon_category");
$armas_categorias->execute();
$armas_categorias = $armas_categorias->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Armas</title>
    <link rel="stylesheet" href="../../controller/css/armas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <a href = "index.php" class="home-btn" title="Volver al Lobby">
        <img src="../../controller/img/home.jpeg" alt="Home"></a>
    <div class="panel_pjs">
        <div class="user-info">
            <img src="../../controller/img/avatar.jfif" alt="User Avatar" class="avatar"/>
            <div class="level">
                <p>Level <?= htmlspecialchars($user['number_level']) ?></p>
                <h3><?= htmlspecialchars($user['nickname']) ?></h3>
            </div>
            <img src="<?= "../admin/".htmlspecialchars($user['imagen_nivel']) ?>" alt="" class="rango"/>
        </div>
        
        <div class="pjs-photos"> 
            <select class="categorias">
                <option value="">Elige Categoría</option>
                <?php foreach ($armas_categorias as $cat): ?>
                    <option value="<?= $cat['id_category'] ?>">
                        <?= htmlspecialchars($cat['category']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php foreach ($armas as $arma): ?>
  <?php $desbloqueada = $user['number_level'] >= $arma['fk_id_level']; ?>
  <div class="pj" 
       data-category="<?= htmlspecialchars($arma['fk_id_category']) ?>"
       style="<?= $desbloqueada ? '' : 'filter: grayscale(100%); opacity: 0.6; pointer-events: auto;' ?>">
      <img class="imagenes" 
           src="<?= "../admin/" . htmlspecialchars($arma['location_img']) ?>" 
           alt="<?= htmlspecialchars($arma['name']) ?>"
           onclick="verArma(<?= $arma['id_weapon'] ?>)">
      <?php if (!$desbloqueada): ?>
        <i class="fa-solid fa-lock lock-icon"></i>
      <?php endif; ?>
  </div>
<?php endforeach; ?>
        </div>
    </div>

    <div class="zona-central">
        <div class="pj-big">
            <img id="arma-imagen" src="" alt="Arma seleccionada" style="display:none;" class="pj-photo-big">
        </div>

        <div class="zona-derecha">
            <div class="descripcion_pj">
                <h2 id="arma-nombre">Nombre del Arma</h2>
                <p id="arma-descripcion">Descripción del arma. Habilidades, historia, etc.</p>
            </div>

           <div class="armas" id="weapon-slots">
    <?php for ($i = 1; $i <= 4; $i++): ?>
        <?php 
            $weapon_id = $slots_data[$i] ?? null;
            $weapon_img = null;

            if ($weapon_id) {
                foreach ($armas as $a) {
                    if ($a['id_weapon'] == $weapon_id) {
                        $weapon_img = "../admin/" . htmlspecialchars($a['location_img']);
                        break;
                    }
                }
            }
        ?>
        <div class="arma" data-slot="<?= $i ?>" onclick="seleccionarSlot(<?= $i ?>)">
            <?php if ($weapon_img): ?>
                <img src="<?= htmlspecialchars($weapon_img) ?>" alt="Slot <?= $i ?>">
            <?php endif; ?>
        </div>
    <?php endfor; ?>
</div>

<button id="btn-guardar-slots" class="btn-seleccionar" style="margin-top:1rem;">
    Completar slots
</button>
            </div>
        </div>
    </div>


   
<script>
let slotSeleccionado = null;
let slotsSeleccionados = {
  1: null,
  2: null,
  3: null,
  4: null
};

// Marcar visualmente el slot seleccionado
function seleccionarSlot(num) {
  slotSeleccionado = num;
  document.querySelectorAll('.arma').forEach(a => a.style.outline = 'none');
  document.querySelector(`.arma[data-slot="${num}"]`).style.outline = '3px solid gold';
}

// Cuando el jugador clickea un arma del inventario
async function verArma(id_weapon) {
  try {
    const res = await fetch(`armas_detalle.php?id_weapon=${id_weapon}`);
    const data = await res.json();

    if (data.error) {
      alert("No se encontró el arma.");
      return;
    }

    // Mostrar la información a la derecha
    const imgArma = document.getElementById("arma-imagen");
    imgArma.src = data.location_img;
    imgArma.style.display = "block";
    document.getElementById('arma-nombre').textContent = data.name;
    document.getElementById('arma-descripcion').textContent = 
      `Balas: ${data.bullets}. Nivel requerido: ${data.fk_id_level}`;
    
    // Si el usuario tiene nivel suficiente
    if (<?= $user['number_level'] ?> >= data.fk_id_level) {
  if (slotSeleccionado) {
    // Evitar duplicados
    const armaYaAsignada = Object.values(slotsSeleccionados).includes(data.id_weapon);
    if (armaYaAsignada) {
      alert("Esta arma ya está asignada a otro slot.");
      return;
    }

    // Asignamos arma al slot seleccionado
    slotsSeleccionados[slotSeleccionado] = data.id_weapon;

    // Actualizamos visualmente el slot
    slotsSeleccionados[slotSeleccionado] = data.id_weapon;

// Actualizamos visualmente el slot
const slotDiv = document.querySelector(`.arma[data-slot="${slotSeleccionado}"]`);
let slotImg = slotDiv.querySelector("img");

if (!slotImg) {
  slotImg = document.createElement("img");
  slotDiv.appendChild(slotImg);
}

// Corregir la ruta (añadir ../admin/ si no lo trae)
let rutaImg = data.location_img;
if (!rutaImg.startsWith("..")) {
  rutaImg = "../admin/" + rutaImg;
}

slotImg.src = rutaImg;
slotImg.alt = data.name;
slotImg.style.maxWidth = "100%";
slotImg.style.maxHeight = "100%";

// Quitamos selección visual
slotDiv.style.outline = 'none';
slotSeleccionado = null;
  }
} else {
  alert("No tienes el nivel suficiente para usar esta arma.");
}
  } catch (error) {
    console.error("Error al cargar el arma:", error);
  }
}

// Guardar slots en BD
document.getElementById('btn-guardar-slots').addEventListener('click', async () => {
  try {
    const formData = new URLSearchParams();
    for (let i = 1; i <= 4; i++) {
      if (slotsSeleccionados[i]) {
        formData.append(`slot${i}`, slotsSeleccionados[i]);
      }
    }

    const res = await fetch('guardar_slots.php', {
      method: 'POST',
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: formData.toString()
    });

    const data = await res.json();
    if (data.success) {
      alert("Slots actualizados correctamente.");
      location.reload();
    } else {
      alert("Hubo un problema al guardar los slots.");
    }
  } catch (error) {
    console.error("Error al guardar slots:", error);
  }
});
const selectCategorias = document.querySelector('.categorias');
const todasLasArmas = document.querySelectorAll('.pjs-photos .pj');

selectCategorias.addEventListener('change', () => {
  const categoriaSeleccionada = selectCategorias.value;

  todasLasArmas.forEach(armaDiv => {
    // Buscar el arma en base al atributo data-category que agregaremos
    const cat = armaDiv.getAttribute('data-category');

    if (categoriaSeleccionada === "" || cat === categoriaSeleccionada) {
      armaDiv.style.display = "flex";
    } else {
      armaDiv.style.display = "none";
    }
  });
});
</script>

</body>
</html>
