<?php 

$url = isset($_GET['url']) ? explode('/', $_GET['url']) : [];

if(empty($url) || (count($url) == 1 && empty($url[0]))) {
    header("Location: inicio.html");
    exit;
}

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

if (count($url) >= 2) {
    $recurso = $url[0];
    $accion = $url[1];

    if ($recurso === "persona" && $accion === "create") {
        require_once "./api/persona/create.php";
        exit;
    }
};


echo json_encode([
    "status" => "error",
    "mensaje" => "Ruta no encontrada"
]);
