<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// ---------------------------------------------------------
// SOLO FUNCIONA CON multipart/form-data
// ---------------------------------------------------------

// Usamos $_POST y $_FILES porque PUT con multipart llega igual que POST
// (Apache y Nginx lo manejan como boundary-form-data)

require_once __DIR__ . "/../../config/conexion.php";
require_once "personaModel.php";

$response = [];

// Validar el ID obligatorio
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(["error" => "Falta el ID del registro a actualizar."]);
    exit;
}

$id = intval($_POST['id']);

// Obtener valores (pueden venir vacíos si no se actualizan)
$nombres          = $_POST['nombres'] ?? null;
$primer_apellido  = $_POST['primer_apellido'] ?? null;
$segundo_apellido = $_POST['segundo_apellido'] ?? null;
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
$edad             = $_POST['edad'] ?? null;
$telefono         = $_POST['telefono'] ?? null;
$correo           = $_POST['correo'] ?? null;
$direccion        = $_POST['direccion'] ?? null;

// ---------------------------------------------------------
// MANEJO DE FOTOGRAFÍA
// ---------------------------------------------------------
$fotografia_ruta = null;  // si no se envía, no se actualiza

if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] === UPLOAD_ERR_OK) {

    $nombre_tmp = $_FILES['fotografia']['tmp_name'];
    $nombre_final = time() . "_" . basename($_FILES['fotografia']['name']);

    $carpeta = "../../uploads/";

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $ruta_completa = $carpeta . $nombre_final;

    if (move_uploaded_file($nombre_tmp, $ruta_completa)) {
        // guardar solo la ruta relativa
        $fotografia_ruta = "uploads/" . $nombre_final;
    } else {
        echo json_encode(["error" => "Error al guardar la fotografía."]);
        exit;
    }
}

// ---------------------------------------------------------
// Llamar modelo
// ---------------------------------------------------------

try {
    $database = new ConexionMySQL();
    $db = $database->getConexion();

    $persona = new PersonaModel($db);

    $resultado = $persona->update(
        $id,
        $nombres,
        $primer_apellido,
        $segundo_apellido,
        $fecha_nacimiento,
        $edad,
        $telefono,
        $correo,
        $direccion,
        $fotografia_ruta
    );

    echo json_encode($resultado);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
