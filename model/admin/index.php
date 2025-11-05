<?php 
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
if (!isset($_SESSION['doc_user'])) {
    header("Location: ../../login.html");
    exit();
}

// Evitar cache del navegador
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<!doctype html> 
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Panel de Administración</title>
  <style>
    body {
      margin:0;
      min-height:100vh;
      background:#0f1724;
      color:#e6eef8;
      font-family:Arial, sans-serif;
      padding:28px;
    }
    header{margin-bottom:20px;}
    header h1{margin:0;font-size:20px;}
    header p{margin:4px 0 0;color:#9ca3af;font-size:13px;}

    .container{
      display:grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap:20px;
    }
    @media(max-width:900px){.container{grid-template-columns:1fr;}}

    .card{
      background:#111827;
      padding:18px;
      border-radius:12px;
    }

    h2{margin:0 0 12px 0;font-size:16px;}
    p.muted{color:#9ca3af;margin:0 0 12px 0;font-size:13px;}

    table{width:100%;border-collapse:collapse;font-size:13px;margin-top:12px}
    th,td{padding:8px 10px;text-align:left;border-bottom:1px solid #1f2937}
    th{color:#9ca3af;font-size:12px}

    .btn{
      display:inline-block;
      padding:6px 12px;
      border-radius:6px;
      border:0;
      background:#3b82f6;
      color:white;
      font-size:13px;
      cursor:pointer;
      text-decoration:none;
    }
    .btn.ghost{background:#1f2937;color:#9ca3af}
    .btn.small{font-size:12px;padding:5px 10px}

    .user{
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:10px;
      border-radius:8px;
      background:#1f2937;
      margin-bottom:10px;
    }
    .user .info strong{display:block}
    .badge{background:#374151;padding:4px 8px;border-radius:12px;font-size:12px;color:#9ca3af}

    /* Modal */
    .modal{
      position:fixed;
      top:0;left:0;width:100%;height:100%;
      background:rgba(0,0,0,0.6);
      display:flex;justify-content:center;align-items:center;
      visibility:hidden;opacity:0;transition:0.3s;
    }
    .modal.active{visibility:visible;opacity:1;}
    .modal-content{
      background:#111827;
      padding:20px;
      border-radius:12px;
      width:300px;
    }
    .modal-content h3{margin:0 0 12px;}
    .modal-content input{
      width:100%;
      padding:8px;
      margin-bottom:12px;
      border-radius:6px;
      border:1px solid #374151;
      background:#0f1724;
      color:#e6eef8;
    }
  </style>
</head>
<body>
  <header style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
  <!-- Izquierda: título y subtítulo -->
  <div>
    <h1 style="margin:0;font-size:20px;">Panel de Administración</h1>
    <p style="margin:4px 0 0;color:#9ca3af;font-size:13px;">Vista rápida: reportes y desbloqueo/edición de usuarios.</p>
  </div>

  <!-- Derecha: botón de cerrar sesión -->
  <div>
    <a href="../../logout.php" class="btn" 
       style="background:#ef4444; padding:8px 16px; border-radius:8px; font-size:13px; text-decoration:none;">
       Cerrar sesión
    </a>
  </div>
</header>

  <div class="container">
    <!-- Reporte -->
    <div class="card">
      <h2>Reporte de estadísticas <span class="badge">Administrador</span></h2>
      <div style="display:flex;gap:12px;align-items:center;margin-bottom:12px">
        <button class="btn small">Ver reporte</button>
        <button class="btn ghost small" onclick="window.location.href='exportar_csv.php'">Exportar CSV</button>

      </div>

      <table>
        <thead>
          <tr>
            <th>Jugador</th>
            <th>Documento</th>
            <th>Partidas</th>
            <th>Victorias</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
         <?php
// Consulta combinada: partidas jugadas + victorias según tus reglas
        $query = $con->prepare("
        SELECT 
            u.nickname,
            u.doc,
            COUNT(DISTINCT dm.fk_id_match) AS partidas,
            COUNT(DISTINCT w.fk_id_match) AS victorias
        FROM users u
        LEFT JOIN match_detail dm ON u.doc = dm.fk_doc
        LEFT JOIN (
            SELECT 
                dm.fk_doc,
                dm.fk_id_match
            FROM match_detail dm
            INNER JOIN matchs m ON m.id_match = dm.fk_id_match
            WHERE m.fk_id_state = 5 -- partida finalizada
              AND dm.fk_id_state = 6 -- jugador vivo
              AND (
                  -- gana si es el único vivo
                  (SELECT COUNT(*) 
                  FROM match_detail d2 
                  WHERE d2.fk_id_match = dm.fk_id_match 
                    AND d2.fk_id_state = 6) = 1
                  OR
                  -- gana si hay varios vivos pero tiene más puntos
                  dm.pts_user = (
                      SELECT MAX(d3.pts_user)
                      FROM match_detail d3
                      WHERE d3.fk_id_match = dm.fk_id_match
                  )
              )
        ) w ON w.fk_doc = u.doc
        WHERE u.fk_id_rol = 1 AND u.fk_id_state = 1
        GROUP BY u.nickname, u.doc
        ORDER BY victorias DESC
        ");
        $query->execute();
        $players = $query->fetchAll(PDO::FETCH_ASSOC);

        foreach($players as $player){
        ?>
          <tr>
            <td><?php echo htmlspecialchars($player['nickname']); ?></td>
            <td><?php echo htmlspecialchars($player['doc']); ?></td>
            <td><?php echo htmlspecialchars($player['partidas']); ?></td>
            <td><?php echo htmlspecialchars($player['victorias']); ?></td>
            <td>
              <button class="btn small ghost block-row">Bloquear</button>
            </td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>

    <!-- Usuarios -->
    <div class="card">
      <h2>Usuarios recién registrados (bloqueados)</h2>
      <p class="muted">Cuando un usuario se registre quedará bloqueado; el administrador podrá desbloquearlo y editarlo. Al desbloquear, se enviará un email informando que está desbloqueado.</p>


      <?php
      $blockusers = $con->prepare("SELECT nickname, entry_date, name_state FROM users INNER JOIN state ON users.fk_id_state = state.id_state JOIN rol ON rol.id_rol= users.fk_id_rol WHERE users.fk_id_state = 2 AND rol.id_rol = 1 ORDER BY entry_date DESC ");
      $blockusers->execute();
      $blockusers= $blockusers->fetchAll(PDO::FETCH_ASSOC);
      foreach($blockusers as $user){
      ?>
      <div class="user">
        <div class="info">
          <strong><?php echo trim($user['nickname'])?></strong>
          <span style="font-size:12px;color:#9ca3af"><?php echo $user['entry_date']?></span>
        </div>
        <div style="display:flex;gap:6px;align-items:center">
          <span class="badge">$</span>
          <button class="btn small unlock-btn">Desbloquear</button>
        </div>
      </div>
<?php } ?>
    

  <!-- Nueva sección para Formularios -->
  <div class="card" style="margin-top:20px;">
    <h2>Gestión del Juego</h2>
    <p class="muted">Aquí puedes administrar armas, mundos, rangos y personajes del juego.</p>
    <a href="formularios.php" class="btn">Ir a Formularios</a>
  </div>

  <!-- Modal de edición -->
  <div id="modal" class="modal">
    <div class="modal-content">
      <h3>Editar Usuario</h3>
      <input type="text" id="username" placeholder="Nuevo nombre de usuario">
      <div style="display:flex;justify-content:flex-end;gap:10px">
        <button class="btn ghost small" id="cancelar">Cancelar</button>
        <button class="btn small" id="guardar">Guardar</button>
      </div>
    </div>
  </div>

<script>

const modal = document.getElementById('modal');
const input = document.getElementById('username');
let currentUser = null;

// --- Funciones de edición ---
function editRowHandler(e) {
  const fila = e.target.closest('tr');
  currentUser = fila.cells[0];
  input.value = currentUser.textContent;
  modal.classList.add('active');
}

// --- Modal Guardar / Cancelar ---
document.getElementById('guardar').addEventListener('click', () => {
  if (currentUser && input.value.trim() !== "") {
    currentUser.textContent = input.value.trim();
  }
  modal.classList.remove('active');
});

document.getElementById('cancelar').addEventListener('click', () => 
  modal.classList.remove('active')
);

// --- Función para bloquear desde la tabla ---
function blockRowHandler(e) {
  const fila = e.target.closest('tr');
  const nickname = fila.cells[0].textContent.trim();

  fetch('bloquear_usuario.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `nickname=${encodeURIComponent(nickname)}`
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        //  Eliminar de la tabla
        fila.remove();

        // Agregarlo visualmente a la lista de bloqueados
        const bloqueadosContainer = document.querySelectorAll('.card')[1];
        const nuevoUser = document.createElement('div');
        const fecha = new Date().toISOString().slice(0, 19).replace('T', ' ');

        nuevoUser.classList.add('user');
        nuevoUser.innerHTML = `
          <div class="info">
            <strong>${nickname}</strong>
            <span style="font-size:12px;color:#9ca3af">${fecha}</span>
          </div>
          <div style="display:flex;gap:6px;align-items:center">
            <span class="badge">$</span>
            <button class="btn small unlock-btn">Desbloquear</button>
          </div>
        `;

        bloqueadosContainer.insertBefore(
          nuevoUser,
          bloqueadosContainer.querySelector('.card')
        );

        // 3️⃣ Reasignar el evento "Desbloquear"
        nuevoUser.querySelector('.unlock-btn').addEventListener('click', desbloquearUsuario);
      } else {
        alert("Error: " + data.error);
      }
    })
    .catch(err => console.error(err));
}

// --- Función para desbloquear usuario ---
async function desbloquearUsuario(e) {
  const userDiv = e.target.closest('.user');
  const nickname = userDiv.querySelector('strong').textContent;

  try {
    const res = await fetch('desbloquear_usuario.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `nickname=${encodeURIComponent(nickname)}`
    });
    const data = await res.json();

    if (data.success) {
      userDiv.remove();
      const tbody = document.querySelector('table tbody');
      tbody.innerHTML = '';

      data.usuarios.forEach(user => {
        const fila = document.createElement('tr');
        fila.innerHTML = `
          <td>${user.nickname}</td>
          <td>${user.email}</td>
          <td>${user.doc}</td>
          <td>12h 22m</td>
          <td>
            <button class="btn small edit-row">Editar</button>
            <button class="btn small ghost block-row">Bloquear</button>
          </td>`;
        tbody.appendChild(fila);

        fila.querySelector('.edit-row').addEventListener('click', editRowHandler);
        fila.querySelector('.block-row').addEventListener('click', blockRowHandler);
      });
    } else {
      alert('Error al desbloquear el usuario');
    }
  } catch (err) {
    console.error(err);
    alert('Error de conexión');
  }
}

// --- Inicializar eventos en tabla existente ---
document.querySelectorAll('.edit-row').forEach(btn =>
  btn.addEventListener('click', editRowHandler)
);
document.querySelectorAll('.block-row').forEach(btn =>
  btn.addEventListener('click', blockRowHandler)
);

// --- Inicializar botones desbloquear existentes ---
document.querySelectorAll('.unlock-btn').forEach(btn =>
  btn.addEventListener('click', desbloquearUsuario)
);
</script>


</body>
</html>
