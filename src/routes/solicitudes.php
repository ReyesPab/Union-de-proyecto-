<?php
use App\controllers\solicitudesController;
use App\config\responseHTTP;

$method = strtolower($_SERVER['REQUEST_METHOD']);
$caso = $_GET['caso'] ?? '';
$data = json_decode(file_get_contents("php://input"), true) ?? [];

$controller = new solicitudesController($method, $data);

switch ($caso) {
    case 'solicitar-acceso':
        $controller->solicitarAcceso();
        break;
        
    case 'obtener-pendientes':
        $controller->obtenerSolicitudesPendientes();
        break;
        
    case 'procesar-solicitud':
        $controller->procesarSolicitud();
        break;
        
    case 'estado-solicitud':
        $controller->estadoSolicitud();
        break;
        
    default:
        echo json_encode(responseHTTP::status400('Caso no válido'));
        break;
}