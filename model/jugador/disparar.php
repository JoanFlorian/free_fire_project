<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['doc_user'])) {
    echo json_encode(["success"=>false,"message"=>"Sesión no iniciada"]);
    exit();
}
$doc = $_SESSION['doc_user'];
$id_match = $_POST['id_match'] ?? null;
$objetivo = $_POST['objetivo'] ?? null;
$arma_slot = $_POST['arma_slot'] ?? null;
$hitbox = $_POST['hitbox'] ?? null;




if (!$id_match || !$objetivo || !$arma_slot || !$hitbox) {
    echo json_encode(["success"=>false,"message"=>"Datos incompletos"]);
    exit();
}

// IDs de estados
$id_vivo = 6;
$id_eliminado = 7;
$id_finalizada = 5;

try {
    $stmt_check_state = $con->prepare("
    SELECT fk_id_state 
    FROM match_detail 
    WHERE fk_id_match = ? AND fk_doc = ?
");
$stmt_check_state->execute([$id_match, $objetivo]);
$estado_actual = (int)$stmt_check_state->fetchColumn();

if ($estado_actual == $id_eliminado) {
    echo json_encode([
        "success" => false,
        "message" => "Objetivo ya eliminado"
    ]);
    exit();
}
    // 1. Obtener arma y categoría
    $stmt_weapon = $con->prepare("
        SELECT w.id_weapon, w.fk_id_category, wc.points
        FROM weapon_slot ws
        JOIN weapon w ON ws.fk_id_weapon = w.id_weapon
        JOIN weapon_category wc ON w.fk_id_category = wc.id_category
        WHERE ws.fk_id_doc = ? AND ws.slot_number = ?
    ");
    $stmt_weapon->execute([$doc, $arma_slot]);
    $arma = $stmt_weapon->fetch(PDO::FETCH_ASSOC);
    if (!$arma){
        echo json_encode(["success"=>false, "message"=>"DEBUG: doc=$doc arma_slot=$arma_slot"]);
        exit();

        throw new Exception("Arma no encontrada");
    }
    $puntos_base = (int)$arma['points']; // daño y puntos base por disparo

    // 2. Obtener objetivo
    $stmt_check = $con->prepare("SELECT fk_doc FROM match_detail WHERE fk_id_match = ?");
$stmt_check->execute([$id_match]);
error_log("DEBUG: Docs en match_detail: " . json_encode($stmt_check->fetchAll(PDO::FETCH_COLUMN)));
    $stmt_obj = $con->prepare("
        SELECT health, fk_id_state, head_shots, body_shots 
        FROM match_detail 
        WHERE fk_id_match = ? AND fk_doc = ?
    ");
    $stmt_obj->execute([$id_match, $objetivo]);
    $obj = $stmt_obj->fetch(PDO::FETCH_ASSOC);
    if (!$obj) throw new Exception("Objetivo no encontrado");

    // 3. Calcular nueva vida (igual para todos los hitbox)
    $nuevo_health = max(0, $obj['health'] - $puntos_base);
    $nuevo_estado = ($nuevo_health <= 0) ? $id_eliminado : $id_vivo;

    // 4. Determinar hit count y puntos extra
    $campo_hit = ($hitbox === "head") ? "head_shots" : "body_shots";
    $tipo_eliminacion = ($hitbox === "head") ? "headshot" : "bodyshot";
    $puntos_extra = 0;
    if ($nuevo_health <= 0) {
        $puntos_extra = ($hitbox === "head") ? 70 : 5;
    }

    // 5. Actualizar match_detail del objetivo
    $sql_obj = "UPDATE match_detail 
                SET health = ?, fk_id_state = ?, $campo_hit = $campo_hit + 1 
                WHERE fk_id_match = ? AND fk_doc = ?";
    $stmt_update_obj = $con->prepare($sql_obj);
    $stmt_update_obj->execute([$nuevo_health, $nuevo_estado, $id_match, $objetivo]);
    $total_puntos = $puntos_base;
    if ($nuevo_health <= 0) {
        $total_puntos += $puntos_extra; // agrega los 70 o 5 si lo eliminó
        $bonus_points_field = ($hitbox === "head") ? "bonus_head" : "bonus_body";
}

// Construir la parte SQL dinámica
if ($bonus_points_field) {
    $sql_att = "
        UPDATE match_detail 
        SET pts_user = pts_user + :total_puntos,
            $bonus_points_field = $bonus_points_field + :puntos_extra
        WHERE fk_id_match = :id_match AND fk_doc = :doc
    ";
    $stmt_update_att = $con->prepare($sql_att);
    $stmt_update_att->execute([
        ':total_puntos' => $total_puntos,
        ':puntos_extra' => $puntos_extra,
        ':id_match' => $id_match,
        ':doc' => $doc
    ]);
} else {
    // Si no eliminó, solo sumamos puntos base
    $sql_att = "
        UPDATE match_detail 
        SET pts_user = pts_user + :total_puntos
        WHERE fk_id_match = :id_match AND fk_doc = :doc
    ";
    $stmt_update_att = $con->prepare($sql_att);
    $stmt_update_att->execute([
        ':total_puntos' => $total_puntos,
        ':id_match' => $id_match,
        ':doc' => $doc
    ]);
}


    // 7. Verificar si queda un solo jugador vivo
    $stmt_vivos = $con->prepare("SELECT COUNT(*) FROM match_detail WHERE fk_id_match = ? AND fk_id_state = ?");
    $stmt_vivos->execute([$id_match, $id_vivo]);
    $vivos = (int)$stmt_vivos->fetchColumn();

    if ($vivos === 1) {
        // Marcar match como finalizado
        $stmt_end = $con->prepare("UPDATE matchs SET fk_id_state = ? WHERE id_match = ?");
        $stmt_end->execute([$id_finalizada, $id_match]);

        $stmt_winner = $con->prepare("
    SELECT md.fk_doc, md.pts_user, u.points AS puntos_actuales, u.fk_id_level AS nivel_actual
    FROM match_detail md
    JOIN users u ON md.fk_doc = u.doc
    WHERE md.fk_id_match = ? AND md.fk_id_state = ?
    LIMIT 1
");
$stmt_winner->execute([$id_match, $id_vivo]);
$winner = $stmt_winner->fetch(PDO::FETCH_ASSOC);

$nivel_subido = false;
$nuevo_nivel = null;
$img_nivel = null;

if ($winner) {
    $nivel_antes = (int)$winner['nivel_actual'];
    $puntos_antes = (int)$winner['puntos_actuales'];
    $puntos_partida = (int)$winner['pts_user'];

    // Sumar los puntos de la partida al total global
    $stmt_update_user = $con->prepare("
        UPDATE users 
        SET points = points + ? 
        WHERE doc = ?
    ");
    $stmt_update_user->execute([$puntos_partida, $winner['fk_doc']]);
    // Obtener puntos actualizados del usuario
    $stmt_user_after = $con->prepare("SELECT points FROM users WHERE doc = ?");
    $stmt_user_after->execute([$winner['fk_doc']]);
    $puntos_despues = (int)$stmt_user_after->fetchColumn();

    // Buscar el nivel correspondiente a los puntos nuevos
    $stmt_level = $con->prepare("
        SELECT id_level, name_level, location_img 
        FROM level 
        WHERE ? BETWEEN min_points AND max_points 
        LIMIT 1
    ");
    $stmt_level->execute([$puntos_despues]);
    $level = $stmt_level->fetch(PDO::FETCH_ASSOC);
    if (!$level) {
    // Buscar el nivel más alto disponible
    $stmt_max_level = $con->prepare("
        SELECT id_level, name_level, location_img 
        FROM level 
        ORDER BY max_points DESC 
        LIMIT 1
    ");
    $stmt_max_level->execute();
    $level = $stmt_max_level->fetch(PDO::FETCH_ASSOC);
}
    if ($level && $level['id_level'] != $nivel_antes) {
        $upd_level = $con->prepare("UPDATE users SET fk_id_level = ? WHERE doc = ?");
        $upd_level->execute([$level['id_level'], $winner['fk_doc']]);

        $nivel_subido = true;
        $nuevo_nivel = $level['name_level'];
        $img_nivel = $level['location_img'];
    }
}
    }

    // 8. Obtener datos actualizados de atacante y objetivo
    $stmt_jugadores = $con->prepare("
    SELECT fk_doc AS doc, health, pts_user, head_shots, body_shots, bonus_head, bonus_body, fk_id_state
    FROM match_detail 
    WHERE fk_id_match = ? AND fk_doc IN (?, ?)
");
$stmt_jugadores->execute([$id_match, $doc, $objetivo]);
$jugadores = $stmt_jugadores->fetchAll(PDO::FETCH_ASSOC);

// --- Corregir orden de los datos ---
$atacante_data = null;
$objetivo_data = null;

foreach ($jugadores as $j) {
    if ($j['doc'] == $doc) $atacante_data = $j;
    else $objetivo_data = $j;
}

// Añadir info extra al atacante
$atacante_data['puntos_extra'] = $puntos_extra;
$atacante_data['tipo_eliminacion'] = $tipo_eliminacion ?? null;
$atacante_data['nivel_subido'] = $nivel_subido ?? false;
$atacante_data['nuevo_nivel'] = $nuevo_nivel ?? null;
$atacante_data['img_nivel'] = $img_nivel ?? null;

// --- Salida final ---
echo json_encode([
    "success" => true,
    "message" => "Disparo aplicado",
    "debug" => [
        "busqueda" => "match=$id_match, atacante=$doc, objetivo=$objetivo",
        "jugadores_encontrados" => $jugadores
    ],
    "atacante" => $atacante_data,
    "objetivo" => $objetivo_data,
    "vivos" => $vivos,
    "tipo_eliminacion" => $tipo_eliminacion ?? null,
    "puntos_extra" => $puntos_extra,
    "nivel_subido" => $nivel_subido ?? false,
    "nuevo_nivel" => $nuevo_nivel ?? null,
    "img_nivel" => $img_nivel ?? null
]);

} catch (Throwable $e) {
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
