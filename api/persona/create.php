<?php
require_once __DIR__ . "/../../config/conexion.php";

// Solo acepta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "mensaje" => "Método no permitido"]);
    exit;
}

// Validar campos requeridos
$requeridos = [
    "nombres", "primer_apellido", "segundo_apellido",
    "fecha_nacimiento", "edad", "telefono",
    "correo", "direccion"
];

foreach ($requeridos as $campo) {
    if (!isset($_POST[$campo]) || empty(trim($_POST[$campo]))) {
        echo json_encode(["status" => "error", "mensaje" => "El campo '$campo' es obligatorio."]);
        exit;
    }
}

// Validar archivo
if (!isset($_FILES['fotografia'])) {
    echo json_encode(["status" => "error", "mensaje" => "El archivo 'fotografia' es obligatorio."]);
    exit;
}

// Validación del archivo
$archivo = $_FILES['fotografia'];
$ext = pathinfo($archivo['name'], PATHINFO_EXTENSION);
$ext = strtolower($ext);

$permitidas = ["jpg", "jpeg", "png"];

if (!in_array($ext, $permitidas)) {
    echo json_encode(["status" => "error", "mensaje" => "Formato de imagen no permitido."]);
    exit;
}

if ($archivo['size'] > 2 * 1024 * 1024) { // 2 MB
    echo json_encode(["status" => "error", "mensaje" => "La imagen es demasiado grande. Máximo 2MB."]);
    exit;
}

// Crear ruta final
$directorio = "../../uploads/";
if (!file_exists($directorio)) {
    mkdir($directorio, 0777, true);
}

$nombreArchivo = uniqid("foto_") . "." . $ext;
$rutaFinal = $directorio . $nombreArchivo;

// Mover archivo al servidor
if (!move_uploaded_file($archivo['tmp_name'], $rutaFinal)) {
    echo json_encode(["status" => "error", "mensaje" => "Error al guardar la fotografía."]);
    exit;
}

// Guardar solo la ruta relativa en la BD
$rutaBD = "uploads/" . $nombreArchivo;

// Guardar en BD
$conexion = new ConexionMySQL();
$db = $conexion->getConexion();

$sql = "INSERT INTO persona 
(nombres, primer_apellido, segundo_apellido, fecha_nacimiento, edad, telefono, correo, direccion, fotografia)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $db->prepare($sql);

try {
    $stmt->execute([
        $_POST['nombres'],
        $_POST['primer_apellido'],
        $_POST['segundo_apellido'],
        $_POST['fecha_nacimiento'],
        $_POST['edad'],
        $_POST['telefono'],
        $_POST['correo'],
        $_POST['direccion'],
        $rutaBD
    ]);

    echo json_encode([
        "status" => "success",
        "mensaje" => "Persona registrada exitosamente",
        "id_generado" => $db->lastInsertId()
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "Error al insertar en BD: " . $e->getMessage()
    ]);
}
