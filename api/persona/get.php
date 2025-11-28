<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../../config/conexion.php";
require_once "personaModel.php";

// Validar ID recibido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(["error" => "Falta el parámetro ID."], JSON_UNESCAPED_UNICODE);
    exit;
}

$id = intval($_GET['id']);

try {
    $database = new ConexionMySQL();
    $db = $database->getConexion();

    $persona = new PersonaModel($db);

    $resultado = $persona->getById($id);

    echo json_encode($resultado, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
