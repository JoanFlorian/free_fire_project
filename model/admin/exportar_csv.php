<?php
require_once("../../database/conecction.php");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reporte_jugadores.csv');

// Abrir salida CSV
$output = fopen('php://output', 'w');

// Encabezados del CSV
fputcsv($output, [
    'Documento',
    'Primer Nombre',
    'Segundo Nombre',
    'Primer Apellido',
    'Segundo Apellido',
    'Nickname',
    'Correo Electrónico',
    'Partidas Jugadas',
    'Victorias'
]);

$db = new database();
$con = $db->conectar();

// Consulta combinada: partidas jugadas + victorias según tus reglas
$query = $con->prepare("
    SELECT 
        u.doc,
        u.first_name,
        u.others_names,
        u.first_last_name,
        u.others_last_names,
        u.nickname,
        u.email,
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
    WHERE u.fk_id_rol = 1 
      AND u.fk_id_state = 1
    GROUP BY 
        u.doc, 
        u.first_name,
        u.others_names,
        u.first_last_name,
        u.others_last_names,
        u.nickname,
        u.email
    ORDER BY victorias DESC
");

$query->execute();
$rows = $query->fetchAll(PDO::FETCH_ASSOC);

// Escribir filas en el CSV
foreach ($rows as $row) {
    fputcsv($output, [
        $row['doc'],
        $row['first_name'],
        $row['others_names'],
        $row['first_last_name'],
        $row['others_last_names'],
        $row['nickname'],
        $row['email'],
        $row['partidas'],
        $row['victorias']
    ]);
}

fclose($output);
exit;
?>
