<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

// Verificar sesión
if (!isset($_SESSION['doc_user'])) {
    header("Location: ../../login.php");
    exit();
}

$doc = $_SESSION['doc_user'];

// Obtener datos del usuario
$stmt_user = $con->prepare("
    SELECT u.nickname, u.fk_id_level, l.number_level 
    FROM users u
    JOIN level l ON u.fk_id_level = l.id_level
    WHERE u.doc = ?
");
$stmt_user->execute([$doc]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Obtener mundos desbloqueados según nivel del usuario
$stmt_worlds = $con->prepare("
    SELECT id_world, name_world, description, location_img, unlock_level
    FROM world
    WHERE unlock_level <= ?
");
$stmt_worlds->execute([$user['number_level']]);
$worlds = $stmt_worlds->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Seleccionar Mundo</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #0d0d1a;
      color: #fff;
      text-align: center;
      padding: 20px;
    }
    h1 { color: #ffcc00; }
    .mapas {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }
    .mapa {
      background: #1a1a2e;
      border-radius: 10px;
      padding: 10px;
      cursor: pointer;
      width: 250px;
      transition: transform 0.2s, border 0.2s;
    }
    .mapa img {
      width: 100%;
      border-radius: 10px;
    }
    .mapa:hover { transform: scale(1.05); }
    .seleccionado {
      border: 3px solid #ffcc00;
      box-shadow: 0 0 15px #ffcc00;
    }
    #resultado { margin-top: 20px; color: #00ffcc; }
    button {
      margin-top: 20px;
      padding: 10px 20px;
      font-size: 18px;
      border: none;
      border-radius: 8px;
      background: #ffcc00;
      color: #000;
      cursor: pointer;
    }
    button:hover { background: #ffaa00; }
    .home-btn {
  position: fixed;
  top: 25px;
  right: 25px;
  background: rgba(0, 0, 0, 0.5);
  padding: 12px;
  border-radius: 50%;
  box-shadow: 0 0 12px rgba(0,0,0,0.6);
  transition: 0.3s ease;
  z-index: 100;
}

.home-btn:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: scale(1.1);
}

.home-btn img {
  width: 35px;
  height: 35px;
}
  </style>
</head>
<body>
<a href = "index.php" class="home-btn" title="Volver al Lobby">
        <img src="../../controller/img/home.jpeg" alt="Home"></a>
<h1>Elige tu mundo, <?php echo  htmlspecialchars($user['nickname']); ?> 🌍</h1>

<div class="mapas">
  <?php foreach ($worlds as $w): ?>
    <div class="mapa" data-id="<?php echo  $w['id_world']; ?>" onclick="seleccionarMapa(this)">
      <img src="../admin/<?php echo htmlspecialchars($w['location_img']); ?>" alt="<?php echo htmlspecialchars($w['name_world']); ?>">
      <h3><?php echo htmlspecialchars($w['name_world']); ?></h3>
      <p><?php echo htmlspecialchars($w['description']); ?></p>
      <small>Desbloqueado en nivel <?php echo $w['unlock_level']; ?></small>
    </div>
  <?php endforeach; ?>
</div>

<div id="resultado">Ningún mundo seleccionado</div>
<button onclick="guardarMundo()">Elegir Mundo</button>

<script>
  let mundoSeleccionado = null;

  function seleccionarMapa(elemento) {
    document.querySelectorAll(".mapa").forEach(m => m.classList.remove("seleccionado"));
    elemento.classList.add("seleccionado");
    mundoSeleccionado = elemento.dataset.id;
    document.getElementById("resultado").innerText = 
      "Mundo seleccionado: " + elemento.querySelector("h3").innerText;
  }

  function guardarMundo() {
    if (!mundoSeleccionado) {
      alert("Selecciona un mundo antes de continuar");
      return;
    }

    fetch("update_world.php", {
      method: "POST",
      headers: {"Content-Type": "application/x-www-form-urlencoded"},
      body: "id_world=" + mundoSeleccionado
    })
    .then(res => res.text())
    .then(data => {
      alert(data);
      location.reload();
    });
  }
</script>

</body>
</html>
