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

//  Obtener usuario y su mundo actual
$stmt_user = $con->prepare("
    SELECT 
        u.nickname, 
        w.id_world, 
        w.name_world, 
        w.location_img 
    FROM users u
    JOIN world w ON u.fk_id_world = w.id_world
    WHERE u.doc = ?
");
$stmt_user->execute([$doc]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<h2 style='color:red;'>❌ No se encontró información del usuario.</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Salas de Juego</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #0d0d1a;
  color: #fff;
  text-align: center;
  padding: 20px;
}
h1 { color: #ffcc00; }
#lista-salas {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 25px;
  margin-top: 20px;
}
.sala {
  background: #1a1a2e;
  border-radius: 12px;
  padding: 10px;
  width: 260px;
  box-shadow: 0 0 10px rgba(255,255,255,0.1);
  transition: transform 0.2s, box-shadow 0.2s;
}
.sala:hover {
  transform: scale(1.05);
  box-shadow: 0 0 15px #ffcc00;
}
.sala img {
  width: 100%;
  border-radius: 10px;
}
button {
  margin-top: 10px;
  padding: 8px 15px;
  font-size: 16px;
  border: none;
  border-radius: 8px;
  background: #ffcc00;
  color: #000;
  cursor: pointer;
}
button:hover {
  background: #ffaa00;
}
.estado {
  font-size: 14px;
  color: #00ffcc;
  margin-top: 5px;
}
progress {
  width: 100%;
  height: 10px;
  margin-top: 5px;
}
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
<h1>Salas del Mundo: <?= htmlspecialchars($user['name_world']) ?> </h1>

<div id="lista-salas"></div>

<script>
let activo = true; // Controla el loop de actualización

//  Actualizar salas cada 5 segundos
async function actualizarSalas() {
  if (!activo) return;

  try {
    const res = await fetch(`obtener_salas.php?id_world=<?= $user['id_world'] ?>`);
    if (!res.ok) throw new Error("Error HTTP: " + res.status);
    const data = await res.json();

    const contenedor = document.getElementById("lista-salas");
    contenedor.innerHTML = "";

    if (!Array.isArray(data) || data.length === 0) {
      contenedor.innerHTML = "<p>No hay salas disponibles...</p>";
      return;
    }

    data.forEach(sala => {
  const div = document.createElement("div");
  div.classList.add("sala");

  let botonTexto = "";
  let botonDisabled = "";
  let mostrarBoton = true;

  //  Sala en espera y con espacio disponible
  if (sala.estado === 'en_espera' && sala.jugadores < 5) {
    botonTexto = "Unirse";
    botonDisabled = "";
  }
  //  Sala en espera pero llena
  else if (sala.estado === 'en_espera' && sala.jugadores >= 5) {
    botonTexto = "Llena";
    botonDisabled = "disabled";
  }
  //  Sala en juego o finalizada → ocultar botón
  else if (sala.estado === 'en_juego' || sala.estado === 'finalizada') {
    mostrarBoton = false;
  }

  // Solo añadimos el botón si debe mostrarse
  const botonHTML = mostrarBoton
    ? `<button ${botonDisabled} onclick="entrarSala(${sala.id_match}, '${sala.estado}', ${sala.jugadores})">${botonTexto}</button>`
    : "";

  div.innerHTML = `
    <img src="../admin/${sala.location_img}" alt="Mundo">
    <h3>${sala.name_world} - Sala #${sala.id_match}</h3>
    <p>Jugadores: ${sala.jugadores}/5</p>
    <progress max="5" value="${sala.jugadores}"></progress>
    <p class="estado">Estado: ${sala.estado}</p>
    ${botonHTML}
  `;

  contenedor.appendChild(div);
});

  } catch (error) {
    console.error("Error al cargar salas:", error);
  } finally {
    setTimeout(actualizarSalas, 2000);
  }
}

// Entrar a sala
function entrarSala(id_match, estado, jugadores) {
  if (estado !== "en_espera") {
    alert("Esta sala ya está en juego o finalizada.");
    return;
  }

  if (jugadores >= 5) {
    alert("Esta sala está llena. Intenta con otra.");
    return;
  }

  activo = false; // Detiene el refresco automático
  window.location.href = `insertar_jugador_match.php?id_match=${id_match}&doc=<?= $doc ?>`;
}

// Ejecutar al cargar
window.onload = actualizarSalas;
</script>

</body>
</html>
