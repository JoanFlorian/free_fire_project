<?php
require_once("../../database/conecction.php");
$db = new database();
$con = $db->conectar();

header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

$id_world = $_GET['id_world'] ?? 0;

//  ID del estado "en_espera"
$stmt_state = $con->prepare("SELECT id_state FROM state WHERE name_state = 'en_espera' LIMIT 1");
$stmt_state->execute();
$id_state_espera = $stmt_state->fetchColumn();

// Verificar si existe al menos una sala "en espera" con cupo disponible (<5 jugadores)
$stmt_libre = $con->prepare("
    SELECT m.id_match
    FROM matchs m
    JOIN state s ON m.fk_id_state = s.id_state
    LEFT JOIN match_detail md ON m.id_match = md.fk_id_match
    WHERE m.fk_id_world = ?
      AND s.name_state = 'en_espera'
    GROUP BY m.id_match
    HAVING COUNT(md.fk_doc) < 5
    LIMIT 1
");
$stmt_libre->execute([$id_world]);
$sala_libre = $stmt_libre->fetchColumn();

//  Si no hay ninguna sala libre → crear una nueva
if (!$sala_libre) {
    $stmt_insert = $con->prepare("
        INSERT INTO matchs (creation_date, fk_id_state, fk_id_world)
        VALUES (NOW(), ?, ?)
    ");
    $stmt_insert->execute([$id_state_espera, $id_world]);
}

// Consultar todas las salas activas (en_espera o en_juego)
$stmt = $con->prepare("
    SELECT 
        m.id_match,
        w.name_world,
        w.location_img,
        s.name_state AS estado,
        COALESCE(
            (SELECT COUNT(*) FROM match_detail md WHERE md.fk_id_match = m.id_match),
            0
        ) AS jugadores
    FROM matchs m
    JOIN world w ON m.fk_id_world = w.id_world
    JOIN state s ON m.fk_id_state = s.id_state
    WHERE m.fk_id_world = ? 
      AND s.name_state IN ('en_espera', 'en_juego')
    ORDER BY m.id_match ASC
");
$stmt->execute([$id_world]);
$salas = $stmt->fetchAll(PDO::FETCH_ASSOC);



echo json_encode($salas);
