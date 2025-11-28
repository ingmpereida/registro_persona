<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../../config/conexion.php";
require_once "personaModel.php";

try {
    $database = new ConexionMySQL();
    $db = $database->getConexion();

    $persona = new PersonaModel($db);

    $resultado = $persona->getAll();

    echo json_encode($resultado, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
