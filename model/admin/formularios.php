<?php
require_once('../../database/conecction.php');
$db = new database();
$con = $db->conectar();

// Consultar categorías de armas
$categories_weapons = $con->prepare("SELECT * FROM weapon_category");
$categories_weapons->execute();
$categories_weapons = $categories_weapons->fetchAll(PDO::FETCH_ASSOC);

// Consultar niveles
$levels = $con->prepare("SELECT * FROM level");
$levels->execute();
$levels = $levels->fetchAll(PDO::FETCH_ASSOC);

// Consultar mundos
$worlds = $con->prepare("SELECT * FROM world");
$worlds->execute();
$worlds = $worlds->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Gestión de Juego - Admin</title>
  <style>
    body {
      margin:0;
      background:#0f1724;
      color:#e6eef8;
      font-family:Arial, sans-serif;
      padding:20px;
    }
    h1{margin-bottom:20px;}
    .tabs {
      display:flex;
      gap:10px;
      margin-bottom:20px;
    }
    .tab-btn {
      padding:10px 16px;
      border-radius:6px;
      border:0;
      background:#1f2937;
      color:#9ca3af;
      cursor:pointer;
    }
    .tab-btn.active {
      background:#3b82f6;
      color:#fff;
    }
    .form {
      display:none;
      background:#111827;
      padding:20px;
      border-radius:12px;
    }
    .form.active {display:block;}
    label {display:block;margin:10px 0 4px;}
    input, select, textarea {
      width:100%;
      padding:8px;
      border-radius:6px;
      border:1px solid #374151;
      background:#1f2937;
      color:white;
    }
    button {
      margin-top:15px;
      padding:10px 14px;
      border:0;
      border-radius:6px;
      background:#3b82f6;
      color:white;
      cursor:pointer;
    }
  </style>
</head>
<body>
  <h1>Panel de Administración - Formularios</h1>

  <!-- Tabs -->
  <div class="tabs">
    <button class="tab-btn active" onclick="openForm(event, 'weapon')">Armas</button>
    <button class="tab-btn" onclick="openForm(event, 'world')">Mundos</button>
    <button class="tab-btn" onclick="openForm(event, 'level')">Niveles</button>
    <button class="tab-btn" onclick="openForm(event, 'characters')">Personajes</button>
  </div>

  <!-- Formulario ARMA -->
  <form id="weapon" class="form active" data-form="weapon" enctype="multipart/form-data">
    <h2>Gestión de Armas</h2>

    <label for="name_weapon">Nombre del arma</label>
    <input type="text" id="name_weapon" name="name" placeholder="Ej: AK-47" required>

    <label for="fk_id_category">Categoría</label>
    <select id="fk_id_category" name="fk_id_category" required>
      <option value="">Elige categoría</option>
      <?php foreach ($categories_weapons as $cw): ?>
        <option value="<?= $cw['id_category'] ?>"><?= $cw['category'] ?></option>
      <?php endforeach; ?>
    </select>

    <label for="bullets">Balas</label>
    <input type="number" id="bullets" name="bullets" placeholder="Ej: 30">

    <label for="fk_id_level">Nivel de desbloqueo</label>
    <select id="fk_id_level" name="fk_id_level" required>
      <option value="">Elige Nivel</option>
      <?php foreach ($levels as $lv): ?>
        <option value="<?= $lv['id_level'] ?>"><?= $lv['name_level'] ?></option>
      <?php endforeach; ?>
    </select>

    <label for="location_img">Imagen del arma</label>
    <input type="file" id="location_img" name="location_img" accept="image/*">

    <button type="submit">Guardar Arma</button>
    <p class="respuesta"></p>
  </form>

  <!-- Formulario MUNDO -->
  <form id="world" class="form" data-form="world" enctype="multipart/form-data">
  <h2>Gestión de Mundos</h2>

  <label for="name_world">Nombre del mundo</label>
  <input type="text" id="name_world" name="name_world" required>

  <label for="description">Descripción</label>
  <textarea id="description" name="description"></textarea>

  <label for="unlock_level">Nivel de desbloqueo</label>
  <select id="unlock_level" name="unlock_level">
    <option value="">Elige Nivel</option>
    <?php foreach ($levels as $lv): ?>
      <option value="<?= $lv['id_level'] ?>"><?= $lv['name_level'] ?></option>
    <?php endforeach; ?>
  </select>

  <label for="location_img_world">Imagen del mundo</label>
  <input type="file" id="location_img_world" name="location_img" accept="image/*">

  <button type="submit">Guardar Mundo</button>
  <p class="respuesta"></p>
</form>

  <!-- Formulario NIVEL -->
  <form id="level" class="form" data-form="level" enctype="multipart/form-data">
    <h2>Gestión de Niveles</h2>

    <label for="name_level">Nombre del nivel</label>
    <input type="text" id="name_level" name="name_level" placeholder="Ej: Nivel 1" required>

    <label for="number_level">Número del nivel</label>
    <input type="number" id="number_level" name="number_level" required>

    <label for="min_points">Puntos mínimos</label>
    <input type="number" id="min_points" name="min_points" required>

    <label for="max_points">Puntos máximos</label>
    <input type="number" id="max_points" name="max_points" required>

    <label for="location_img_level">Imagen del nivel</label>
    <input type="file" id="location_img_level" name="location_img" accept="image/*">

    <button type="submit">Guardar Nivel</button>
    <p class="respuesta"></p>
  </form>

  <!-- Formulario PERSONAJES -->
  <form id="characters" class="form" data-form="characters" enctype="multipart/form-data">
    <h2>Gestión de Personajes</h2>

    <label for="name_character">Nombre del personaje</label>
    <input type="text" id="name_character" name="name" required>

    <label for="descripcion_character">Descripción</label>
    <textarea id="descripcion_character" name="description"></textarea>

    <label for="fk_id_level_character">Nivel de desbloqueo</label>
    <select id="fk_id_level_character" name="fk_id_level">
      <option value="">Elige Nivel</option>
      <?php foreach ($levels as $lv): ?>
        <option value="<?= $lv['id_level'] ?>"><?= $lv['name_level'] ?></option>
      <?php endforeach; ?>
    </select>

    <label for="location_img_lobby">Imagen en Lobby</label>
    <input type="file" id="location_img_lobby" name="location_img_lobby" accept="image/*">

    <label for="location_img_match">Imagen en Batalla</label>
    <input type="file" id="location_img_match" name="location_img_match" accept="image/*">

    <button type="submit">Guardar Personaje</button>
    <p class="respuesta"></p>
  </form>

  <script>
    function openForm(event, id) {
      document.querySelectorAll('.form').forEach(f => f.classList.remove('active'));
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.getElementById(id).classList.add('active');
      event.target.classList.add('active');
    }

    // Envío AJAX de formularios
    document.querySelectorAll("form[data-form]").forEach(form => {
      form.addEventListener("submit", async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        formData.append("formulario", form.dataset.form);

        try {
          const res = await fetch("validar_formularios.php", {
            method: "POST",
            body: formData
          });

          const json = await res.json();
          form.querySelector(".respuesta").textContent = json.mensaje || "✅ Guardado correctamente.";
          form.reset();
        } catch (error) {
          form.querySelector(".respuesta").textContent = "❌ Error de conexión con el servidor.";
        }
      });
    });
  </script>
</body>
</html>
