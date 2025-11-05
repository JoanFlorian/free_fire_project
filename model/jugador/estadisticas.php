<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

if (!isset($_SESSION['doc_user'])) {
  header("Location: ../../index.php");
  exit();
}

$doc = $_SESSION['doc_user'];

// 1️⃣ Obtener todas las partidas en las que participó el jugador
$stmt = $con->prepare("
  SELECT 
      m.id_match,
      m.creation_date,
      m.start_time,
      s.name_state AS match_state,
      d.pts_user,
      d.bonus_head,
      d.bonus_body,
      d.head_shots,
      d.body_shots,
      d.fk_id_state AS player_state
  FROM match_detail d
  JOIN matchs m ON d.fk_id_match = m.id_match
  JOIN state s ON m.fk_id_state = s.id_state
  WHERE d.fk_doc = ?
  ORDER BY m.id_match DESC
");
$stmt->execute([$doc]);
$matches = $stmt->fetchAll(PDO::FETCH_ASSOC);

$partidas = [];

foreach ($matches as $match) {
  $id_match = $match['id_match'];

  // 2️⃣ Obtener todos los jugadores de esa partida
  $stmt_players = $con->prepare("
      SELECT fk_doc, pts_user, fk_id_state 
      FROM match_detail
      WHERE fk_id_match = ?
  ");
  $stmt_players->execute([$id_match]);
  $players = $stmt_players->fetchAll(PDO::FETCH_ASSOC);

  // 3️⃣ Contar cuántos están vivos
  $alive = array_filter($players, fn($p) => $p['fk_id_state'] == 6);
  $alive_count = count($alive);

  $winner_doc = null;

  if ($alive_count == 1) {
      // 🏆 Ganador por supervivencia
      $winner_doc = $alive[array_key_first($alive)]['fk_doc'];
  } elseif ($alive_count >= 2) {
      // 🏆 Ganador por puntos
      usort($players, fn($a, $b) => $b['pts_user'] <=> $a['pts_user']);
      $winner_doc = $players[0]['fk_doc'];
  }

  // 4️⃣ Determinar si el usuario ganó
  $resultado = ($winner_doc == $doc && $match['match_state'] == 'finalizada')
      ? 'Victoria'
      : 'Derrota';

  // 5️⃣ Calcular datos complementarios
  $bonus_total = $match['bonus_head'] + $match['bonus_body'];
  $disparos_recibidos = $match['head_shots'] + $match['body_shots'];

  $partidas[] = [
      'id' => $id_match,
      'resultado' => $resultado,
      'puntos' => $match['pts_user'],
      'bonus' => $bonus_total,
      'disparos' => $disparos_recibidos,
      'estado' => ucfirst($match['match_state']),
      'fecha' => $match['creation_date']
  ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Partidas</title>
  <style>
    body {
      background: #0d0d1a;
      color: #fff;
      font-family: Arial, sans-serif;
      margin: 0;
    }
    header {
      background: #111;
      padding: 15px;
      text-align: center;
      color: #fdd835;
      font-size: 20px;
      font-weight: bold;
      border-bottom: 2px solid #fdd835;
    }
    .container {
      display: flex;
      height: 100vh;
    }
    .sidebar {
      width: 200px;
      background: #1a1a2e;
      padding: 10px;
    }
    .sidebar ul {
      list-style: none;
      padding: 0;
    }
    .sidebar li {
      padding: 10px;
      margin: 5px 0;
      background: #222;
      cursor: pointer;
      border-radius: 5px;
      transition: background 0.3s;
    }
    .sidebar li:hover, .sidebar li.active {
      background: #fdd835;
      color: #000;
    }
    .content {
      flex: 1;
      padding: 20px;
      background: #141428;
      overflow-y: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      padding: 10px;
      text-align: center;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    th {
      color: #fdd835;
    }
    .victoria { color: #4caf50; font-weight: bold; }
    .derrota { color: #e53935; font-weight: bold; }
    button {
      background: #fdd835;
      border: none;
      padding: 6px 10px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      font-size: 0.8rem; /* texto más pequeño */
    }
    button:hover {
      background: #ffeb3b;
    }
    .details {
      margin-top: 20px;
      padding: 15px;
      background: #1f1f36;
      border: 1px solid #fdd835;
      border-radius: 8px;
      display: none;
    }
    .home-btn img {
      width: 40px;
      height: 40px;
      position: absolute;
      top: 10px;
      left: 10px;
      border-radius: 50%;
      border: 2px solid #fdd835;
      cursor: pointer;
      transition: transform 0.2s ease;
    }
    .home-btn img:hover {
      transform: scale(1.1);
    }
  </style>
</head>
<body>
  <a href="index.php" class="home-btn" title="Volver al Lobby">
    <img src="../../controller/img/home.jpeg" alt="Home">
  </a>

  <header>📊 Historial de Partidas</header>

  <div class="container">
    <aside class="sidebar">
      <ul>
        <li class="active">Juegos</li>
      </ul>
    </aside>

    <main class="content">
      <h2>Resultados Recientes</h2>

      <table>
        <thead>
          <tr>
            <th>ID Partida</th>
            <th>Resultado</th>
            <th>Puntos</th>
            <th>Bonus</th>
            <th>Disparos</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody id="matchTable"></tbody>
      </table>

      <div class="details" id="detailsBox">
        <h3>Detalles de la Partida</h3>
        <p id="detailsContent">Selecciona una partida para ver más información.</p>
      </div>
    </main>
  </div>

  <script>
    const partidas = <?= json_encode($partidas) ?>;

    function renderTable() {
      const tbody = document.getElementById("matchTable");
      tbody.innerHTML = "";

      partidas.forEach((p, i) => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${p.id}</td>
          <td class="${p.resultado === 'Victoria' ? 'victoria' : 'derrota'}">${p.resultado}</td>
          <td>${p.puntos}</td>
          <td>${p.bonus}</td>
          <td>${p.disparos}</td>
          <td>${p.estado}</td>
          <td>${p.fecha}</td>
          <td><button onclick="verDetalles(${i})">Ver Detalles</button></td>
        `;
        tbody.appendChild(tr);
      });
    }

    function verDetalles(index) {
      const p = partidas[index];
      const box = document.getElementById("detailsBox");
      document.getElementById("detailsContent").innerText = 
        `Partida: ${p.id}
Resultado: ${p.resultado}
Puntos: ${p.puntos}
Bonus Total: ${p.bonus}
Disparos Recibidos: ${p.disparos}
Estado: ${p.estado}
Fecha: ${p.fecha}`;
      box.style.display = "block";
    }

    renderTable();
  </script>
</body>
</html>
