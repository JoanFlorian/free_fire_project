<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();

// Verificar sesión


$doc = $_SESSION['doc_user'];
$id_match = $_GET['id_match'] ?? 0;
if (!isset($_SESSION['doc_user'])) {
    header("Location: ../../login.html");
    exit();
}
$stmt_match = $con->prepare("
    SELECT m.id_match, w.name_world, w.location_img, s.name_state, m.fk_id_state
    FROM matchs m
    JOIN world w ON m.fk_id_world = w.id_world
    JOIN state s ON m.fk_id_state = s.id_state
    WHERE m.id_match = ?
");

$stmt_match->execute([$id_match]);
$match = $stmt_match->fetch(PDO::FETCH_ASSOC);

if (!$match) {
    echo "<h2 style='color:red;'>Sala no encontrada.</h2>";
    exit();
}

// VALIDAR SI LA PARTIDA ESTÁ FINALIZADA
if ($match['fk_id_state'] == 5 || strtolower($match['name_state']) === 'finalizada') {
    echo "
        <style>
            body {
                background:#0f1724; color:#e6eef8; font-family:Arial, sans-serif;
                display:flex; flex-direction:column; align-items:center; justify-content:center;
                height:100vh; text-align:center;
            }
            .msg {
                background:#111827; padding:30px; border-radius:12px; box-shadow:0 0 10px rgba(0,0,0,0.3);
            }
            .msg h1 { color:#ff5555; }
            .btn {
                margin-top:20px; background:#3b82f6; color:white; padding:10px 20px;
                border:none; border-radius:8px; cursor:pointer; text-decoration:none;
            }
        </style>
        <div class='msg'>
            <h1>⚠️ La partida ya ha finalizado</h1>
            <p>No puedes volver a ingresar a una partida terminada.</p>
            <a href='index.php' class='btn'>Volver al menú</a>
        </div>
    ";
    exit();
}
// Verificar si la sala existe
$stmt_match = $con->prepare("
    SELECT m.id_match, w.name_world, w.location_img, s.name_state 
    FROM matchs m
    JOIN world w ON m.fk_id_world = w.id_world
    JOIN state s ON m.fk_id_state = s.id_state
    WHERE m.id_match = ?
");
$stmt_match->execute([$id_match]);
$match = $stmt_match->fetch(PDO::FETCH_ASSOC);

if (!$match) {
    echo "<h2 style='color:red;'>Sala no encontrada.</h2>";
    exit();
}

// Obtener las armas del jugador
$stmt_weapons = $con->prepare("
    SELECT w.id_weapon, w.location_img, ws.slot_number
    FROM weapon_slot ws
    JOIN weapon w ON ws.fk_id_weapon = w.id_weapon
    WHERE ws.fk_id_doc = ?
    ORDER BY ws.slot_number ASC
");
$stmt_weapons->execute([$doc]);
$armas = $stmt_weapons->fetchAll(PDO::FETCH_ASSOC);

// Obtener la imagen del personaje del jugador (lobby)
$stmt_character = $con->prepare("
    SELECT c.location_img_lobby, c.location_img_match
    FROM users u
    JOIN characters c ON u.fk_id_character = c.id_character
    WHERE u.doc = ?
    LIMIT 1
");
$stmt_character->execute([$doc]);
$personaje = $stmt_character->fetch(PDO::FETCH_ASSOC);
$personaje_img_lobby = $personaje ? "../admin/" . $personaje['location_img_lobby'] : "../admin/img/pj1.png";
$personaje_img_match = $personaje ? "../admin/" . str_replace(' ', '%20', trim($personaje['location_img_match'])) : "../admin/img/pj1.png";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juego - <?= htmlspecialchars($match['name_world']) ?></title>
    <link rel="stylesheet" href="../../controller/css/juegostyles.css">
</head>
<body>

<main class="pjs"></main>

<div class="armas">
    <?php foreach ($armas as $arma): ?>
        <div class="arma" data-slot="<?= $arma['slot_number'] ?>">
            <img src="../admin/<?= $arma['location_img'] ?>" 
                 alt="Arma <?= $arma['slot_number'] ?>" 
                 style="width:100%; height:100%">
        </div>
    <?php endforeach; ?>

    <div class="botones-sala" style="margin-top:1rem; display:flex; justify-content:center; gap:1rem;">
        <button id="btnListo"  style="padding:8px 20px; border-radius:5px;">Listo</button>
        <button id="btnSalir"  style="padding:8px 20px; border-radius:5px; background:#ff4444; color:white;">Salir de sala</button>
    </div>

    <div class="character_statistics">
        <div class="perfil_character">
            <img src="<?= $personaje_img_lobby ?>" alt="Perfil" class="profile-pic">
        </div>
        <div class="health-bar"><div class="bar-health"></div></div>
    </div>
</div>

<!-- Modales -->
<div id="modalEliminado" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.8);color:white;text-align:center;padding-top:15%;z-index:9999;">
    <h1> Has sido eliminado</h1>
    <p>Headshots: <span id="eliminado-headshots">0</span></p>
    <p>Bodyshots: <span id="eliminado-bodyshots">0</span></p>
    <p>Puntos obtenidos: <span id="eliminado-puntos">0</span></p>
    <button style="padding:10px 20px;background:#ff4444;border:none;border-radius:8px;">Aceptar</button>
</div>

<div id="modalGanador" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.8);color:white;text-align:center;padding-top:15%;z-index:9999;">
    <h1>¡Has ganado!</h1>
    <p>Headshots: <span id="ganador-headshots">0</span></p>
    <p>Bodyshots: <span id="ganador-bodyshots">0</span></p>
    <p>Puntos obtenidos: <span id="ganador-puntos">0</span></p>
    <button style="padding:10px 20px;background:#ffaa00;border:none;border-radius:8px;">Aceptar</button>
</div>
<div id="contadorPartida" 
     style="position:fixed; top:15px; right:20px; background:rgba(0,0,0,0.7);
            color:#fff; padding:10px 20px; border-radius:10px; font-size:20px;
            font-family:monospace; z-index:9999; display:none;">
    05:00
</div> 
<script>
const id_match = <?= json_encode($id_match) ?>;
window.armaSeleccionada = null;
const docLocal = "<?= $doc ?>";
let estadoPartida = "<?= $match['name_state'] ?>";
const contBotones = document.querySelector(".botones-sala");

// CONTADOR DE PARTIDA

let tiempoRestante = 300; // 5 minutos
let intervaloContador = null;
let contadorActivo = false;
function actualizarContadorVisual() {
    const contenedor = document.getElementById('contadorPartida');
    const minutos = Math.floor(tiempoRestante / 60).toString().padStart(2, '0');
    const segundos = (tiempoRestante % 60).toString().padStart(2, '0');
    contenedor.textContent = `${minutos}:${segundos}`;
}
function obtenerTiempoRestante() {
  fetch(`obtener_estado_personal.php?id_match=${id_match}`)
    .then(res => res.json())
    .then(data => {
      if (data.success && data.start_time) {
        const duracionTotal = 5 * 60; // 5 minutos en segundos
        const inicio = new Date(data.start_time).getTime();
        const ahora = Date.now();
        const elapsed = Math.floor((ahora - inicio) / 1000);
        const restante = Math.max(0, duracionTotal - elapsed);
        
        tiempoRestante = restante; // ahora sí, sincronizado
        actualizarContadorVisual();
      }
    })
    .catch(err => console.error('Error obteniendo tiempo:', err));
}
// Iniciar contador visual
function iniciarContador() {
    if (contadorActivo) return;
    contadorActivo = true;
    const contenedor = document.getElementById('contadorPartida');
    contenedor.style.display = 'block';

    intervaloContador = setInterval(async () => {
        if (tiempoRestante <= 0) {
            clearInterval(intervaloContador);
            contenedor.textContent = "00:00";
            contadorActivo = false;

            try {
                const res = await fetch("finalizar_partida.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: `id_match=${id_match}`
                });
                const data = await res.json();

                if (!data.success) {
                    console.error("Error al finalizar partida:", data.message);
                    return;
                }

                // Iterar jugadores y mostrar modal correspondiente
                data.jugadores.forEach(j => {
                    if (j.doc == docLocal) {
                        if (j.doc == data.winner_doc) {
                            mostrarModalGanador(j);
                        } else {
                            mostrarModalEliminado(j);
                        }
                    }
                });

            } catch (e) {
                console.error("Error finalizando partida:", e);
            }
            return;
        }

        // Actualizar contador visual
        tiempoRestante--;
        const minutos = Math.floor(tiempoRestante / 60).toString().padStart(2, '0');
        const segundos = (tiempoRestante % 60).toString().padStart(2, '0');
        contenedor.textContent = `${minutos}:${segundos}`;
    }, 1000);
}

// ------------------ Render dinámico de jugadores ------------------
let modalMostradoEliminado = false;
let modalMostradoGanador = false;
let intervaloRender = null;
let renderActivo = false;
async function renderJugadores() {
    try {
        const res = await fetch(`obtener_jugadores.php?id_match=${id_match}`);
        const data = await res.json();

// Actualizar el estado de partida con lo que venga del backend (por si se finalizó)
if (data.vivos !== undefined && data.vivos <= 1) {
    estadoPartida = "finalizada";
} else if (estadoPartida !== "en_juego") {
    estadoPartida = "en_juego";
}

        const main = document.querySelector("main.pjs");
        main.innerHTML = "";

        data.jugadores.forEach(j => {
            const esLocal = String(j.doc).trim() === String(docLocal).trim();
            const div = document.createElement("div");
            div.className = "pj-content";

            // Solo renderizar enemigos
            if (!esLocal) {
                div.innerHTML = `
                    <div class="health-content">
                        <div class="text">
                            ${j.nickname} —
                            <span id="estado-${j.doc}">${j.name_state.toUpperCase()} (${j.health}%)</span>
                        </div>
                        <div class="health-bar">
                            <div class="health" id="health-${j.doc}" style="width:${j.health}%"></div>
                        </div>
                    </div>
                    <div class="head-hitbox" onClick="disparar('${j.doc}','head')"></div>
                    <img src="../admin/${j.location_img_match}" class="pj">
                    <div class="body-hitbox" onClick="disparar('${j.doc}','body')"></div>
                    <div class="leg1-hitbox" onClick="disparar('${j.doc}','body')"></div>
                    <div class="leg2-hitbox" onClick="disparar('${j.doc}','body')"></div>
                `;
                main.appendChild(div);
            }
        });
    } catch(e){console.error(e);}
}

// ------------------ Selección de arma ------------------
// --- Selección de arma: event delegation + logs robustos ---


document.querySelectorAll('.arma').forEach(arma => {
    arma.addEventListener('click', () => {
        const slot = arma.dataset.slot; // leer data-slot
        if (!slot) {
            console.warn("⚠️ Arma sin data-slot");
            return;
        }
        window.armaSeleccionada = slot;
        console.log("✅ Arma seleccionada:", window.armaSeleccionada);

        // Resaltar visualmente
        document.querySelectorAll('.arma').forEach(a => a.style.border = 'none');
        arma.style.border = '3px solid yellow';
    });
});




// ------------------ Disparar ------------------
async function disparar(objetivoDoc, hitbox) {
    if (estadoPartida !== "en_juego") { 
        alert("No puedes disparar hasta que la partida inicie!"); 
        return; 
    }
    if (!window.armaSeleccionada) { 
        alert("Selecciona un arma antes de disparar ⚠️"); 
        return; 
    }

    try {
        console.log(`Enviando disparo: objetivo=${objetivoDoc}, hitbox=${hitbox}, arma_slot=${window.armaSeleccionada}`);

        const res = await fetch("disparar.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                id_match: id_match,
                objetivo: objetivoDoc,
                arma_slot: window.armaSeleccionada,
                hitbox: hitbox
            })
        });

        const text = await res.text();
        console.log("📦 Respuesta cruda del servidor:", text);

        let data;
        try {
            data = JSON.parse(text);
        } catch (err) {
            console.error("❌ Error al parsear JSON:", err);
            console.warn("El servidor devolvió algo que no es JSON válido.");
            return;
        }

        // Mostrar debug del servidor automáticamente
        if (data.debug) {
            console.log("📊 Debug del servidor:", data.debug);
        }

        if (!data.success) {
            console.error("Error disparando:", data.message);
            return;
        }

        const atacante = data.atacante;
        const objetivo = data.objetivo;

        if (!objetivo) {
            console.error("⚠️ El servidor no devolvió datos del objetivo:", data);
            return;
        }

        // ======================== Actualizar objetivo ========================
        const barraObj = document.querySelector(`#health-${objetivo.doc}`);
        const textoObj = document.querySelector(`#estado-${objetivo.doc}`);
        if (barraObj) barraObj.style.width = objetivo.health + "%";
        if (textoObj) textoObj.textContent = `${objetivo.fk_id_state === 7 ? 'ELIMINADO' : 'VIVO'} (${objetivo.health}%)`;

        //  Si el objetivo fue eliminado, desactivar sus hitboxes
        if (objetivo.fk_id_state === 7) {
            const pj = document.querySelector(`#health-${objetivo.doc}`)?.closest(".pj-content");
            if (pj) pj.querySelectorAll(".head-hitbox, .body-hitbox, .leg1-hitbox, .leg2-hitbox")
                     .forEach(h => h.style.pointerEvents = "none");
        }

        // ======================== Actualizar atacante ========================
        if (atacante.doc === docLocal) {
            document.querySelector(".bar-health").style.width = atacante.health + "%";
            console.log(`Pts actuales: ${atacante.pts_user}, HS: ${atacante.head_shots}, BS: ${atacante.body_shots}`);
        }

        // ======================== Modales ========================
        if (objetivo.fk_id_state === 7 && objetivo.doc === docLocal) {
            mostrarModalEliminado(objetivo);
        } else if (data.vivos === 1 && atacante.health > 0) {
            mostrarModalGanador(atacante);
        }

        // ======================== Debug de hits ========================
        const hitText = hitbox === "head" ? "head_shots" : "body_shots";
        console.log(`Tiros del jugador ${objetivo.doc} - Cabeza: ${objetivo.head_shots}, Cuerpo: ${objetivo.body_shots}`);

    } catch(e) {
        console.error("Error general disparando:", e);
    }
}

// ------------------ Actualizar barras enemigos ------------------
async function actualizarBarras() {
    try {
        const res = await fetch(`obtener_jugadores.php?id_match=${id_match}`);
        const data = await res.json();
        if (!data.success) return;
        data.jugadores.forEach(j => {
            if (j.doc === docLocal) return;
            const barra = document.querySelector(`#health-${j.doc}`);
            const texto = document.querySelector(`#estado-${j.doc}`);
            if (barra) barra.style.width = j.health + "%";
            if (texto) texto.textContent = `${j.name_state.toUpperCase()} (${j.health}%)`;
        });
    } catch(e){console.error(e);}
}

// ------------------ Vida propia ------------------
async function actualizarVidaPropia() {
    try {
        const res = await fetch(`obtener_estado_personal.php?id_match=${id_match}`);
        const data = await res.json();
        if (!data.success) return;
        const jugador = data.player;
        document.querySelector(".bar-health").style.width = jugador.health + "%";
    } catch(e){console.error(e);}
}

// ------------------ Modales ------------------
function mostrarModalEliminado(j) {
  if (modalMostradoEliminado) return; // evita repintar el modal de eliminado
  modalMostradoEliminado = true;

  const modal = document.getElementById("modalEliminado");
  modal.innerHTML = `
    <h1>Has sido eliminado</h1>
    <p>Headshots: <span>${j.head_shots}</span></p>
    <p>Bodyshots: <span>${j.body_shots}</span></p>
    <p>Puntos obtenidos: <span>${j.pts_user}</span></p>
    ${j.bonus_head > 0 ? `<p style="color:#ff5555;">Bonus por HEADSHOT: +${j.bonus_head} pts</p>` : ""}
    ${j.bonus_body > 0 ? `<p style="color:#55ff55;">Bonus por CUERPO: +${j.bonus_body} pts</p>` : ""}
    <button style="padding:10px 20px;background:#ff4444;border:none;border-radius:8px;">Aceptar</button>
  `;

  // Mostrar info de nivel si subió
  if (j.nivel_subido) {
    modal.style.top = "0";
    modal.style.paddingTop = "5%";
    modal.style.overflowY = "auto";
    modal.style.alignItems = "flex-start";
    modal.style.display = "flex";
    modal.style.flexDirection = "column";
    modal.style.justifyContent = "flex-start";

    const contenedorNivel = document.createElement("div");
    contenedorNivel.style.marginTop = "30px";
    contenedorNivel.innerHTML = `
      <div>
        <h2 style="color:#ffcc00;">⬆️ ¡Has subido de nivel!</h2>
        <p>Nuevo nivel: <strong>${j.nuevo_nivel}</strong></p>
        <img src="../admin/${j.img_nivel}" alt="${j.nuevo_nivel}"
             style="width:100px;height:100px;margin-top:10px;border-radius:10px;">
      </div>
    `;
    modal.appendChild(contenedorNivel);
  }

  modal.style.display = "block";
  modal.querySelector("button").onclick = () => window.location.href = "index.php";

  // Parar intervalos relevantes 
  try { clearInterval(intervaloContador); } catch(e){}
  try { clearInterval(intervaloEstado); } catch(e){}
  try { clearInterval(intervaloRender); } catch(e){}
}

function mostrarModalGanador(j) {
  if (modalMostradoGanador) return; // evita repintar el modal de ganador
  modalMostradoGanador = true;

  const modal = document.getElementById("modalGanador");
  modal.innerHTML = `
    <h1>¡Has ganado!</h1>
    <p>Headshots: <span>${j.head_shots}</span></p>
    <p>Bodyshots: <span>${j.body_shots}</span></p>
    <p>Puntos obtenidos: <span>${j.pts_user}</span></p>
    ${j.bonus_head > 0 ? `<p style="color:#ff5555;">Bonus por HEADSHOT: +${j.bonus_head} pts</p>` : ""}
    ${j.bonus_body > 0 ? `<p style="color:#55ff55;">Bonus por CUERPO: +${j.bonus_body} pts</p>` : ""}
    <button style="padding:10px 20px;background:#ffaa00;border:none;border-radius:8px;">Aceptar</button>
  `;

  if (j.nivel_subido) {
    modal.style.top = "0";
    modal.style.paddingTop = "5%";
    modal.style.overflowY = "auto";
    modal.style.alignItems = "flex-start";
    modal.style.display = "flex";
    modal.style.flexDirection = "column";
    modal.style.justifyContent = "flex-start";

    const contenedorNivel = document.createElement("div");
    contenedorNivel.style.marginTop = "30px";
    contenedorNivel.innerHTML = `
      <div>
        <h2 style="color:#ffcc00;">⬆️ ¡Has subido de nivel!</h2>
        <p>Nuevo nivel: <strong>${j.nuevo_nivel}</strong></p>
        <img src="../admin/${j.img_nivel}" alt="${j.nuevo_nivel}"
             style="width:100px;height:100px;margin-top:10px;border-radius:10px;">
      </div>
    `;
    modal.appendChild(contenedorNivel);
  }

  modal.style.display = "block";
  modal.querySelector("button").onclick = () => window.location.href = "index.php";

  // Parar intervalos relevantes
  try { clearInterval(intervaloContador); } catch(e){}
  try { clearInterval(intervaloEstado); } catch(e){}
  try { clearInterval(intervaloRender); } catch(e){}
}


// ------------------ Intervalos ------------------
const btnListo = document.getElementById("btnListo");
const btnSalir = document.getElementById("btnSalir");

// Intervalo global para polling
let intervaloEstado = setInterval(() => {
  actualizarBarras();
  verificarEstadoPersonal();
  actualizarVidaPropia();
}, 500);

// Evitar conflicto visual de botones por re-render del estado
function actualizarBotonesSegunEstado(estadoJugador, estadoPartidaActual) {
  if (estadoPartidaActual === "en_juego") {
    contBotones.style.display = "none";
    return;
  }

  contBotones.style.display = "flex";
  btnListo.textContent = (estadoJugador == 9) ? "Cancelar" : "Listo";
}

// ------------------ Toggle "Listo" ------------------
async function toggleListo() {
  try {
    // Si ya está en partida, ignorar clic
    if (estadoPartida === "en_juego") return;

    // Prevenir spam de clics y conflictos
    btnListo.disabled = true;
    clearInterval(intervaloEstado);

    const res = await fetch('actualizar_estado_listo.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `id_match=${id_match}`
    });

    const data = await res.json();

    if (data.success) {
      btnListo.textContent = (data.nuevo_estado == 9) ? "Cancelar" : "Listo";
      btnListo.dataset.estadoListo = data.nuevo_estado;
    } else {
      alert(data.message);
    }

  } catch (e) {
    console.error("❌ Error en toggleListo:", e);
  } finally {
    // Reactivar el intervalo tras un breve delay
    setTimeout(() => {
      btnListo.disabled = false;
      intervaloEstado = setInterval(() => {
        actualizarBarras();
        verificarEstadoPersonal();
        actualizarVidaPropia();
      }, 500);
    }, 1000);
  }
}

// ------------------ Salir de sala ------------------
async function salirSala() {
  try {
    btnSalir.disabled = true;
    clearInterval(intervaloEstado);

    const res = await fetch('salir_sala.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `id_match=${id_match}`
    });
    const data = await res.json();

    if (data.success) {
      window.location.href = 'index.php';
    } else {
      alert("Error al salir de la sala: " + data.message);
      btnSalir.disabled = false;
    }

  } catch (e) {
    console.error("❌ Error al salir de sala:", e);
    btnSalir.disabled = false;
  }
}

// ------------------ Registrar eventos persistentes ------------------
btnListo.addEventListener("click", toggleListo);
btnSalir.addEventListener("click", salirSala);

// =================== INTEGRACIÓN CON verificarEstadoPersonal ===================
async function verificarEstadoPersonal() {
  try {
    const res = await fetch(`obtener_estado_personal.php?id_match=${id_match}`);
    const data = await res.json();
    if (!data.success) return;

    const jugador = data.player;
    const estado = data.estado_partida;
    estadoPartida = estado;

    // Mostrar/ocultar botones de forma estable
    actualizarBotonesSegunEstado(jugador.fk_id_state, estadoPartida);

    // Mostrar slots de armas solo si está en juego
    const mostrarSlots = (estado === "en_juego" && jugador.fk_id_state === 6);
    document.querySelectorAll(".arma").forEach(a => {
      a.style.display = mostrarSlots ? "block" : "none";
    });

    // Control del contador y render dinámico
    if (estado === "en_juego" && !contadorActivo) {
      iniciarContador();
      if (intervaloRender) {
        clearInterval(intervaloRender);
        intervaloRender = null;
        renderActivo = false;
        console.log("🛑 Partida iniciada — renderJugadores detenido.");
      }
    } else {
      if (!renderActivo) {
        renderActivo = true;
        renderJugadores();
        intervaloRender = setInterval(renderJugadores, 3000);
        console.log("✅ RenderJugadores activo (sala de espera)");
      }
    }

    // Mostrar modales si aplica
    if (jugador.fk_id_state === 7 && !modalMostradoEliminado) {
    mostrarModalEliminado(jugador);
} else if (estadoPartida === "en_juego" && jugador.health > 0 && data.vivos === 1 && !modalMostradoGanador) {
    mostrarModalGanador(jugador);
}

  } catch (e) {
    console.error(e);
  }
}
window.addEventListener("DOMContentLoaded", obtenerTiempoRestante);
setInterval(() => {
  if (estadoPartida === "en_juego") {
    obtenerTiempoRestante();
  }
}, 30000);
</script>
</body>
</html>

