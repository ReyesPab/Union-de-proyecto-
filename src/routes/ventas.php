<?php
use App\controllers\ventasController;
use App\config\responseHTTP;

$method = strtolower($_SERVER['REQUEST_METHOD']);
$caso = $_GET['caso'] ?? '';
$body = json_decode(file_get_contents("php://input"), true) ?? [];
$data = array_merge($_GET, $body);

$controller = new ventasController($method, $data);

switch ($caso) {
    case 'procesar-venta':
        $controller->procesarVenta();
        break;
    case 'listar-productos':
        $controller->listarProductos();
        break;
    default:
        echo json_encode(responseHTTP::status400('Caso no válido'));
        break;
}