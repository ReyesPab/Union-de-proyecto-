<?php
// src/Views/compras/consultar-ordenes-pendientes.php
use App\models\comprasModel;

try {
    require_once dirname(__DIR__, 2) . '/models/comprasModel.php';
    $proveedores = comprasModel::obtenerProveedores();
} catch (Exception $e) {
    error_log("Error al cargar datos para consultar compras: " . $e->getMessage());
    $proveedores = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Órdenes de Compra Pendientes - Sistema de Gestión</title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-bg: #f8f9fa;
            --border-color: #dee2e6;
        }
        
        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .table {
            font-size: 0.9rem;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }

        .badge {
            font-size: 0.75em;
            padding: 4px 8px;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 40px;
        }

        .loading-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #0d6efd;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .resumen-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
        }

        .resumen-card .card-body {
            padding: 20px;
        }

        .resumen-card h6 {
            color: white;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .table-detalles {
            font-size: 0.85rem;
        }

        .table-detalles th {
            background-color: #e9ecef;
        }

        .bg-estado-pendiente {
            background-color: var(--warning-color) !important;
            color: #000 !important;
        }

        .bg-estado-finalizada {
            background-color: var(--success-color) !important;
        }

        .bg-estado-cancelada {
            background-color: var(--danger-color) !important;
        }

        .accordion-button:not(.collapsed) {
            background-color: var(--light-bg);
            color: var(--primary-color);
        }

        .total-orden {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--success-color);
        }

        .btn-group-actions {
            margin-left: auto;
        }
    </style>
</head>

<body>
    <?php require_once dirname(__DIR__) . '/partials/header.php'; ?>
    <?php require_once dirname(__DIR__) . '/partials/sidebar.php'; ?>
    
    <main id="main" class="main">
        <div class="container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h2 mb-1">Órdenes de Compra Pendientes</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="/sistema/public/index.php?route=dashboard">Inicio</a></li>
                                <li class="breadcrumb-item"><a href="/sistema/public/index.php?route=compras">Compras</a></li>
                                <li class="breadcrumb-item active">Órdenes Pendientes</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex gap-2">
                        <!-- Botones para órdenes canceladas y finalizadas -->
                        <a href="/sistema/public/ordenes-canceladas" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle"></i> Órdenes Canceladas
                        </a>
                        <a href="/sistema/public/ordenes-finalizadas" class="btn btn-outline-success">
                            <i class="bi bi-check-circle"></i> Órdenes Finalizadas
                        </a>
                        <a href="/sistema/public/registrar-compras" class="btn btn-primary">
                            <i class="bi bi-cart-plus"></i> Nueva Orden
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card">
                <div class="card-body">
                    <!-- Filtros -->
                    <div class="row mb-4">
                        <div class="col-md-10">
                            <div class="bg-light p-3 rounded">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                                        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="fecha_fin" class="form-label">Fecha Fin</label>
                                        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="id_proveedor" class="form-label">Proveedor</label>
                                        <select class="form-select" id="id_proveedor" name="id_proveedor">
                                            <option value="">Todos los proveedores</option>
                                            <?php if (!empty($proveedores)): ?>
                                                <?php foreach ($proveedores as $proveedor): ?>
                                                    <option value="<?php echo $proveedor['ID_PROVEEDOR']; ?>">
                                                        <?php echo htmlspecialchars($proveedor['NOMBRE']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-secondary w-100" onclick="limpiarFiltros()" title="Limpiar filtros">
                                            <i class="bi bi-arrow-clockwise"></i> Limpiar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loading -->
                    <div class="loading" id="loading">
                        <div class="loading-spinner"></div>
                        <p class="text-muted mt-2">Cargando órdenes de compra...</p>
                    </div>

                    <!-- Órdenes de Compra -->
                    <div id="ordenes-container">
                        <!-- Las órdenes se cargarán aquí dinámicamente -->
                    </div>

                    <!-- No Results -->
                    <div class="text-center mt-4" id="sinResultados" style="display: none;">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            No se encontraron órdenes de compra con los filtros aplicados.
                        </div>
                    </div>

                    <!-- Resumen -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card resumen-card">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-graph-up me-2"></i>Resumen de Órdenes
                                    </h6>
                                    <div id="resumenOrdenes">
                                        <p>Total de órdenes: <strong id="totalOrdenes">0</strong></p>
                                        <p>Monto total pendiente: <strong id="montoTotal">L 0.00</strong></p>
                                        <p>Productos solicitados: <strong id="totalProductos">0</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            cargarOrdenesPendientes();
            
            // Escuchar cambios en los filtros
            document.getElementById('fecha_inicio').addEventListener('change', cargarOrdenesPendientes);
            document.getElementById('fecha_fin').addEventListener('change', cargarOrdenesPendientes);
            document.getElementById('id_proveedor').addEventListener('change', cargarOrdenesPendientes);
        });

        function cargarOrdenesPendientes() {
            const loading = document.getElementById('loading');
            const container = document.getElementById('ordenes-container');
            const sinResultados = document.getElementById('sinResultados');
            
            loading.style.display = 'block';
            container.innerHTML = '';
            sinResultados.style.display = 'none';
            
            // Obtener filtros
            const filtros = {
                fecha_inicio: document.getElementById('fecha_inicio').value,
                fecha_fin: document.getElementById('fecha_fin').value,
                id_proveedor: document.getElementById('id_proveedor').value
            };
            
            // Construir query string
            const queryParams = new URLSearchParams();
            Object.keys(filtros).forEach(key => {
                if (filtros[key]) {
                    queryParams.append(key, filtros[key]);
                }
            });
            
            fetch(`/sistema/public/index.php?route=compras&caso=obtenerRecepcionesPendientes&${queryParams.toString()}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la respuesta del servidor: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Datos completos recibidos:', data);
                
                if (data.status === 200 && data.data && data.data.recepciones && data.data.recepciones.length > 0) {
                    mostrarOrdenes(data.data.recepciones);
                } else {
                    container.innerHTML = '';
                    sinResultados.style.display = 'block';
                    actualizarResumen([]);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                container.innerHTML = '<div class="alert alert-danger">Error al cargar las órdenes: ' + error.message + '</div>';
                actualizarResumen([]);
            })
            .finally(() => {
                loading.style.display = 'none';
            });
        }

        function mostrarOrdenes(ordenes) {
            const container = document.getElementById('ordenes-container');
            const sinResultados = document.getElementById('sinResultados');
            
            if (ordenes.length === 0) {
                container.innerHTML = '';
                sinResultados.style.display = 'block';
                actualizarResumen([]);
                return;
            }
            
            let html = '<div class="accordion" id="accordionOrdenes">';
            
            ordenes.forEach((orden, index) => {
                const accordionId = `accordion-${orden.ID_RECEPCION}`;
                const collapseId = `collapse-${orden.ID_RECEPCION}`;
                
                html += `
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-${orden.ID_RECEPCION}">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#${collapseId}" aria-expanded="false" 
                                    aria-controls="${collapseId}">
                                <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                    <div>
                                        <strong>Orden #${orden.ID_RECEPCION}</strong> - ${orden.PROVEEDOR}
                                        <span class="badge bg-estado-${orden.ESTADO_RECEPCION?.toLowerCase()} ms-2">
                                            ${orden.ESTADO_RECEPCION}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <div class="total-orden">L ${parseFloat(orden.TOTAL_ORDEN).toFixed(2)}</div>
                                        <small class="text-muted">${new Date(orden.FECHA_RECEPCION).toLocaleDateString()}</small>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="${collapseId}" class="accordion-collapse collapse" 
                             aria-labelledby="heading-${orden.ID_RECEPCION}" 
                             data-bs-parent="#accordionOrdenes">
                            <div class="accordion-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Información de la Orden:</strong><br>
                                        <strong>Proveedor:</strong> ${orden.PROVEEDOR}<br>
                                        <strong>Usuario:</strong> ${orden.NOMBRE_USUARIO}<br>
                                        <strong>Fecha:</strong> ${new Date(orden.FECHA_RECEPCION).toLocaleString()}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Detalles:</strong><br>
                                        <strong>Total Orden:</strong> L ${parseFloat(orden.TOTAL_ORDEN).toFixed(2)}<br>
                                        <strong>Estado:</strong> 
                                        <span class="badge bg-estado-${orden.ESTADO_RECEPCION?.toLowerCase()}">
                                            ${orden.ESTADO_RECEPCION}
                                        </span><br>
                                        ${orden.OBSERVACIONES ? `<strong>Observaciones:</strong> ${orden.OBSERVACIONES}` : ''}
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <strong>Productos Solicitados:</strong>
                                    <div class="table-responsive mt-2">
                                        <table class="table table-sm table-bordered table-detalles">
                                            <thead>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th width="100">Cantidad</th>
                                                    <th width="120">Precio Unitario</th>
                                                    <th width="120">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody id="detalles-${orden.ID_RECEPCION}">
                                                <!-- Los detalles se cargarán aquí -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" class="btn btn-success btn-sm me-2" onclick="finalizarOrden(${orden.ID_RECEPCION})">
                                        <i class="bi bi-check-circle"></i> Finalizar Orden
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm me-2" onclick="verDetalleOrden(${orden.ID_RECEPCION})">
                                        <i class="bi bi-eye"></i> Ver Detalle
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="cancelarOrden(${orden.ID_RECEPCION})">
                                        <i class="bi bi-x-circle"></i> Cancelar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            container.innerHTML = html;
            
            // Cargar detalles para cada orden
            ordenes.forEach(orden => {
                cargarDetallesOrden(orden.ID_RECEPCION);
            });
            
            actualizarResumen(ordenes);
        }

        function cargarDetallesOrden(idRecepcion) {
            fetch(`/sistema/public/index.php?route=compras&caso=obtenerDetalleRecepcion&id_recepcion=${idRecepcion}`)
            .then(response => response.json())
            .then(data => {
                console.log('Detalles recibidos para orden', idRecepcion, ':', data);
                if (data.status === 200 && data.data) {
                    mostrarDetallesOrden(idRecepcion, data.data);
                    
                    // Actualizar el resumen de productos después de cargar los detalles
                    actualizarResumenProductos();
                } else {
                    document.getElementById(`detalles-${idRecepcion}`).innerHTML = 
                        '<tr><td colspan="4" class="text-center text-warning">No se pudieron cargar los detalles</td></tr>';
                }
            })
            .catch(error => {
                console.error('Error cargando detalles:', error);
                document.getElementById(`detalles-${idRecepcion}`).innerHTML = 
                    '<tr><td colspan="4" class="text-center text-danger">Error al cargar detalles: ' + error.message + '</td></tr>';
            });
        }

        function mostrarDetallesOrden(idRecepcion, detalles) {
            const tbody = document.getElementById(`detalles-${idRecepcion}`);
            let html = '';
            
            if (detalles.length === 0) {
                html = '<tr><td colspan="4" class="text-center">No hay productos en esta orden</td></tr>';
            } else {
                detalles.forEach(detalle => {
                    // Calcular subtotal si no viene del servidor (como respaldo)
                    const subtotal = detalle.SUBTOTAL || (parseFloat(detalle.CANTIDAD) * parseFloat(detalle.PRECIO_UNITARIO));
                    
                    html += `
                        <tr>
                            <td>
                                <strong>${detalle.NOMBRE_PRODUCTO}</strong>
                                ${detalle.DESCRIPCION ? `<br><small class="text-muted">${detalle.DESCRIPCION}</small>` : ''}
                                <br><small class="text-muted">Unidad: ${detalle.UNIDAD}</small>
                            </td>
                            <td class="text-center">${parseFloat(detalle.CANTIDAD).toFixed(2)}</td>
                            <td class="text-end">L ${parseFloat(detalle.PRECIO_UNITARIO).toFixed(2)}</td>
                            <td class="text-end">L ${parseFloat(subtotal).toFixed(2)}</td>
                        </tr>
                    `;
                });
                
                // Agregar fila de total
                const totalOrden = detalles.reduce((sum, detalle) => {
                    const subtotal = detalle.SUBTOTAL || (parseFloat(detalle.CANTIDAD) * parseFloat(detalle.PRECIO_UNITARIO));
                    return sum + parseFloat(subtotal);
                }, 0);
                
                html += `
                    <tr class="table-active">
                        <td colspan="3" class="text-end"><strong>Total de la Orden:</strong></td>
                        <td class="text-end"><strong>L ${totalOrden.toFixed(2)}</strong></td>
                    </tr>
                `;
            }
            
            tbody.innerHTML = html;
        }

        function actualizarResumen(ordenes) {
            if (ordenes.length === 0) {
                document.getElementById('totalOrdenes').textContent = '0';
                document.getElementById('montoTotal').textContent = 'L 0.00';
                document.getElementById('totalProductos').textContent = '0';
                return;
            }
            
            const totalOrdenes = ordenes.length;
            const montoTotal = ordenes.reduce((sum, orden) => sum + parseFloat(orden.TOTAL_ORDEN), 0);
            
            document.getElementById('totalOrdenes').textContent = totalOrdenes;
            document.getElementById('montoTotal').textContent = 'L ' + montoTotal.toFixed(2);
            
            // Inicializar total de productos a 0, se actualizará cuando se carguen los detalles
            document.getElementById('totalProductos').textContent = '0';
        }

        // Nueva función para actualizar el total de productos después de cargar los detalles
        function actualizarResumenProductos() {
            // Contar todos los productos en todas las órdenes
            let totalProductos = 0;
            const todasLasTablas = document.querySelectorAll('table.table-detalles tbody');
            
            todasLasTablas.forEach(tbody => {
                // Contar filas que no sean el total
                const filasProductos = tbody.querySelectorAll('tr:not(.table-active)');
                totalProductos += filasProductos.length;
            });
            
            document.getElementById('totalProductos').textContent = totalProductos;
        }

        function finalizarOrden(idRecepcion) {
            if (confirm('¿Está seguro de que desea finalizar esta orden? Esto actualizará el inventario.')) {
                const datos = {
                    id_recepcion: idRecepcion,
                    id_usuario: <?php echo $_SESSION['id_usuario'] ?? 1; ?>,
                    modificado_por: '<?php echo $_SESSION['usuario'] ?? "SISTEMA"; ?>'
                };
                
                fetch('/sistema/public/index.php?route=compras&caso=finalizarCompra', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(datos)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 200 || data.success) {
                        alert('✅ ' + (data.message || 'Orden finalizada exitosamente'));
                        // REDIRECCIÓN CORREGIDA
                        window.location.href = '/sistema/public/index.php?route=consultar-compras';
                    } else {
                        alert('❌ Error: ' + (data.message || 'Error al finalizar la orden'));
                    }
                })
                .catch(error => {
                    alert('Error al finalizar la orden: ' + error.message);
                });
            }
        }

        function verDetalleOrden(idRecepcion) {
            window.open(`/sistema/public/index.php?route=detalle-compra&id_recepcion=${idRecepcion}`, '_blank');
        }

        function cancelarOrden(idRecepcion) {
            const motivo = prompt('Ingrese el motivo de la cancelación:');
            
            if (motivo === null) {
                return; // Usuario canceló
            }
            
            if (!motivo.trim()) {
                alert('Debe ingresar un motivo para cancelar la orden');
                return;
            }
            
            if (confirm('¿Está seguro de que desea cancelar esta orden? Esta acción no se puede deshacer.')) {
                const datos = {
                    id_recepcion: idRecepcion,
                    motivo_cancelacion: motivo.trim(),
                    id_usuario: <?php echo $_SESSION['id_usuario'] ?? 1; ?>,
                    modificado_por: '<?php echo $_SESSION['usuario'] ?? "SISTEMA"; ?>'
                };
                
                fetch('/sistema/public/index.php?route=compras&caso=cancelarOrdenCompra', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(datos)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 200 || data.success) {
                        alert('✅ ' + (data.message || 'Orden cancelada exitosamente'));
                        cargarOrdenesPendientes(); // Recargar la lista
                    } else {
                        alert('❌ Error: ' + (data.message || 'Error al cancelar la orden'));
                    }
                })
                .catch(error => {
                    alert('Error al cancelar la orden: ' + error.message);
                });
            }
        }

        function limpiarFiltros() {
            document.getElementById('fecha_inicio').value = '';
            document.getElementById('fecha_fin').value = '';
            document.getElementById('id_proveedor').value = '';
            cargarOrdenesPendientes();
        }
    </script>
    
    <?php require_once dirname(__DIR__) . '/partials/footer.php'; ?>
</body>
</html>