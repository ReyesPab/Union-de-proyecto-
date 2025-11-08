<?php
use App\controllers\comprasController;
use App\config\responseHTTP;

$method = strtolower($_SERVER['REQUEST_METHOD']);
$route = $_GET['route'] ?? '';
$params = explode('/', $route);
$body = json_decode(file_get_contents("php://input"), true) ?? [];
$data = array_merge($_GET, $body);
$headers = getallheaders();
$caso = $_GET['caso'] ?? '';

$compras = new comprasController($method, $data);

// RUTAS API (siempre retornan JSON)
$apiCases = [
    'registrarOrdenCompra',
    'finalizarCompra', 
    'obtenerProductosProveedor',
    'obtenerDetalleRecepcion',
    'obtenerRecepcionesPendientes',
    'obtenerRecepcionesFinalizadas',
    'obtenerProveedores',
    'obtenerRecepcionesFiltradas',
    'listarCompras',
    'cancelarOrdenCompra',  // NUEVO - agregado aquí
    'obtenerRecepcionesCanceladas', // NUEVO
    'obtenerRecepcionesFinalizadasFiltradas', // NUEVO - agregado aquí
    'listarMateriaPrima', // NUEVO
    'ingresarInventario',
    'listarProveedores', // NUEVO
    'cambiarEstadoProveedor', // NUEVO
    'exportarProveedoresPDF', // NUEVO
    'obtenerProveedorPorId', // NUEVO
    'editarProveedor', // NUEVO
    'obtenerMateriaPrimaPorId', // NUEVO
    'editarMateriaPrima', // NUEVO
    'obtenerUnidadesMedida', // NUEVO - AGREGAR ESTA LÍNEA
        'obtenerProveedoresActivosRegistroProductos', // NUEVO
    'obtenerProveedoresActivosRegistroProductos',
    'registrarProductoProveedor',
        'listarProductosProveedores', // NUEVO
    'obtenerProductoProveedorPorId',
    'obtenerUnidadesMedidaProductosProveedores',
    'editarProductoProveedor',
        'registrarProveedor',      // NUEVO
    'validarProveedor',        // NUEVO
    'debug'
];

if (in_array($caso, $apiCases)) {
    // Para API, establecer headers JSON
    header('Content-Type: application/json');
    
    switch ($caso) {
        case 'registrarOrdenCompra':
            $compras->registrarOrdenCompra();
            break;
        case 'obtenerRecepcionesFiltradas':
            $compras->obtenerRecepcionesFiltradas();
            break;
        case 'finalizarCompra':
            $compras->finalizarCompra();
            break;
        case 'obtenerProductosProveedor':
            if ($method == 'get') {
                $compras->obtenerProductosProveedor();
            } else {
                echo json_encode(responseHTTP::status405());
            }
            break;
        case 'obtenerDetalleRecepcion':
            $compras->obtenerDetalleRecepcion();
            break;
        case 'obtenerRecepcionesPendientes':
            $compras->obtenerRecepcionesPendientes();
            break;
        case 'obtenerRecepcionesFinalizadas':
            $compras->obtenerRecepcionesFinalizadas();
            break;
        case 'obtenerProveedores':
            $compras->obtenerProveedores();
            break;
        case 'listarCompras': // NUEVO - agregado aquí
            $compras->listarCompras();
            break;
        case 'debug':
            $compras->debug();
            break;
        case 'cancelarOrdenCompra': // NUEVO - agregar aquí
            $compras->cancelarOrdenCompra();
            break;   
            default:
            echo json_encode(responseHTTP::status404('Endpoint de API no encontrado'));
            break;
        case 'obtenerRecepcionesCanceladas':
            $compras->obtenerRecepcionesCanceladas();
            break;   

        case 'obtenerRecepcionesFinalizadasFiltradas':
            $compras->obtenerRecepcionesFinalizadasFiltradas();
            break; 
            // En tu index.php o archivo de rutas principal
        case 'detalle-compra':
            require_once __DIR__ . '/../src/Views/compras/detalle-compra.php';
            break;
            
    
    case 'listarMateriaPrima':
    $compras->listarMateriaPrima();
    break;

    case 'ingresarInventario':
    $compras->ingresarInventario();
    break;

    case 'listarProveedores':
    $compras->listarProveedores();
    break;
    
    case 'cambiarEstadoProveedor':
    $compras->cambiarEstadoProveedor();
    break;
    
    case 'exportarProveedoresPDF':
    $compras->exportarProveedoresPDF();
    break;

    case 'obtenerProveedorPorId':
    $compras->obtenerProveedorPorId();
    break;
    
case 'editarProveedor':
    $compras->editarProveedor();
    break;
    
    case 'obtenerMateriaPrimaPorId': // NUEVO
        $compras->obtenerMateriaPrimaPorId();
        break;
    case 'editarMateriaPrima': // NUEVO
        $compras->editarMateriaPrima();
        break;

         case 'obtenerUnidadesMedida': // NUEVO - AGREGAR ESTE CASE
            $compras->obtenerUnidadesMedida();
            break;

             case 'obtenerProveedoresActivosRegistroProductos': // NUEVO
        $compras->obtenerProveedoresActivosRegistroProductos();
        break;
        
    case 'registrarProductoProveedor': // NUEVO
        $compras->registrarProductoProveedor();
        break;

            case 'listarProductosProveedores': // NUEVO
        $compras->listarProductosProveedores();
        break;

       case 'obtenerProductoProveedorPorId':
    $compras->obtenerProductoProveedorPorId();
    break;
case 'obtenerUnidadesMedidaProductosProveedores':
    $compras->obtenerUnidadesMedidaProductosProveedores();
    break;
case 'editarProductoProveedor':
    $compras->editarProductoProveedor();
    break;

    case 'registrarProveedor':
    $compras->registrarProveedor();
    break;
case 'validarProveedor':
    $compras->validarProveedor();
    break;

    }
    exit; // Importante: terminar ejecución después de API
}

// Si llegamos aquí, es porque no es una API call
// Las vistas ya fueron manejadas por el index.php, así que solo mostramos error
header('Content-Type: application/json');
echo json_encode(responseHTTP::status404('Ruta no encontrada'));