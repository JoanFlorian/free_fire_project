<?php
require_once('../../database/conecction.php');
$db = new database();
$con = $db->conectar();

header("Content-Type: application/json; charset=utf-8");

if (!isset($_POST['formulario'])) {
  echo json_encode(["ok" => false, "mensaje" => "⚠️ No se especificó el tipo de formulario."]);
  exit;
}

$formulario = $_POST['formulario'];

/**
 * Sube una imagen y devuelve la ruta final o null si no se sube.
 */
function subirImagen($inputName, $carpeta) {
  if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
    return null;
  }

  $nombre = basename($_FILES[$inputName]['name']);
  $rutaDestino = "uploads/$carpeta/" . uniqid() . "_" . $nombre;
  $directorio = dirname($rutaDestino);

  if (!is_dir($directorio)) mkdir($directorio, 0777, true);

  if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaDestino)) {
    return $rutaDestino;
  }

  return null;
}

try {
  switch ($formulario) {

    /* ============================================================
        FORMULARIO DE ARMAS
    ============================================================ */
    case 'weapon':
      $name = $_POST['name'];
      $fk_id_category = $_POST['fk_id_category'];
      $bullets = $_POST['bullets'] ?? 0;
      $fk_id_level = $_POST['fk_id_level'];
      $location_img = subirImagen('location_img', 'armas');

      $stmt = $con->prepare("INSERT INTO weapon (name, bullets, location_img, fk_id_level, fk_id_category)
                             VALUES (:name, :bullets, :location_img, :fk_id_level, :fk_id_category)");
      $stmt->execute([
        ':name' => $name,
        ':bullets' => $bullets,
        ':location_img' => $location_img,
        ':fk_id_level' => $fk_id_level,
        ':fk_id_category' => $fk_id_category
      ]);

      echo json_encode(["ok" => true, "mensaje" => " Arma registrada correctamente."]);
      break;

    /* ============================================================
        FORMULARIO DE MUNDOS
    ============================================================ */
    case 'world':
      $name_world = $_POST['name_world'];
      $description = $_POST['description'];
      $unlock_level = $_POST['unlock_level'] ?: null;
      $location_img = subirImagen('location_img', 'mundos');

      $stmt = $con->prepare("INSERT INTO world (name_world, description, location_img, unlock_level)
                             VALUES (:name_world, :description, :location_img, :unlock_level)");
      $stmt->execute([
        ':name_world' => $name_world,
        ':description' => $description,
        ':location_img' => $location_img,
        ':unlock_level' => $unlock_level
      ]);

      echo json_encode(["ok" => true, "mensaje" => " Mundo registrado correctamente."]);
      break;

    /* ============================================================
        FORMULARIO DE NIVELES
    ============================================================ */
    case 'level':
      $name_level = $_POST['name_level'];
      $number_level = $_POST['number_level'];
      $min_points = $_POST['min_points'];
      $max_points = $_POST['max_points'];
      $location_img = subirImagen('location_img', 'niveles');

      $stmt = $con->prepare("INSERT INTO level (name_level, number_level, min_points, max_points, location_img)
                             VALUES (:name_level, :number_level, :min_points, :max_points, :location_img)");
      $stmt->execute([
        ':name_level' => $name_level,
        ':number_level' => $number_level,
        ':min_points' => $min_points,
        ':max_points' => $max_points,
        ':location_img' => $location_img
      ]);

      echo json_encode(["ok" => true, "mensaje" => " Nivel registrado correctamente."]);
      break;

    /* ============================================================
       FORMULARIO DE PERSONAJES
    ============================================================ */
    case 'characters':
      $name = $_POST['name'];
      $description = $_POST['description'];
      $fk_id_level = $_POST['fk_id_level'] ?: null;
      $location_img_lobby = subirImagen('location_img_lobby', 'personajes/lobby');
      $location_img_match = subirImagen('location_img_match', 'personajes/batalla');

      $stmt = $con->prepare("INSERT INTO characters (name, description, fk_id_level, location_img_lobby, location_img_match)
                             VALUES (:name, :description, :fk_id_level, :location_img_lobby, :location_img_match)");
      $stmt->execute([
        ':name' => $name,
        ':description' => $description,
        ':fk_id_level' => $fk_id_level,
        ':location_img_lobby' => $location_img_lobby,
        ':location_img_match' => $location_img_match
      ]);

      echo json_encode(["ok" => true, "mensaje" => " Personaje registrado correctamente."]);
      break;

    /* ============================================================
        FORMULARIO DESCONOCIDO
    ============================================================ */
    default:
      echo json_encode(["ok" => false, "mensaje" => " Tipo de formulario no reconocido."]);
      break;
  }
} catch (PDOException $e) {
  echo json_encode(["ok" => false, "mensaje" => " Error SQL: " . $e->getMessage()]);
} catch (Exception $e) {
  echo json_encode(["ok" => false, "mensaje" => " Error general: " . $e->getMessage()]);
}
?>
