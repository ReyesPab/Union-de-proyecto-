<?php
// src/Views/compras/ordenes-finalizadas.php
use App\models\comprasModel;

try {
    require_once dirname(__DIR__, 2) . '/models/comprasModel.php';
    $proveedores = comprasModel::obtenerProveedores();
} catch (Exception $e) {
    error_log("Error al cargar datos para órdenes finalizadas: " . $e->getMessage());
    $proveedores = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Órdenes de Compra Finalizadas - Sistema de Gestión</title>
    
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

        .bg-estado-finalizada {
            background-color: var(--success-color) !important;
        }

        .bg-estado-pendiente {
            background-color: var(--warning-color) !important;
            color: #000 !important;
        }

        .bg-estado-cancelada {
            background-color: #e74c3c !important;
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

        .text-finalizada {
            color: var(--success-color);
        }

        .info-compra {
            background-color: #f0f9ff;
            border-left: 4px solid var(--secondary-color);
            padding: 10px 15px;
            border-radius: 4px;
            margin: 10px 0;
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
                        <h1 class="h2 mb-1 text-finalizada">Órdenes de Compra Finalizadas</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="/sistema/public/index.php?route=dashboard">Inicio</a></li>
                                <li class="breadcrumb-item"><a href="/sistema/public/index.php?route=compras">Compras</a></li>
                                <li class="breadcrumb-item"><a href="/sistema/public/consultar-ordenes-pendientes">Órdenes Pendientes</a></li>
                                <li class="breadcrumb-item active text-finalizada">Órdenes Finalizadas</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="/sistema/public/consultar-ordenes-pendientes" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left"></i> Ver Órdenes Pendientes
                        </a>
                        <a href="/sistema/public/ordenes-canceladas" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle"></i> Ver Órdenes Canceladas
                        </a>
                        <button class="btn btn-success" onclick="exportarPDF()">
                            <i class="bi bi-file-pdf"></i> Exportar PDF
                        </button>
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
                                        <label for="fecha_inicio" class="form-label">Fecha Finalización Inicio</label>
                                        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="fecha_fin" class="form-label">Fecha Finalización Fin</label>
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
                        <p class="text-muted mt-2">Cargando órdenes finalizadas...</p>
                    </div>

                    <!-- Órdenes Finalizadas -->
                    <div id="ordenes-container">
                        <!-- Las órdenes finalizadas se cargarán aquí dinámicamente -->
                    </div>

                    <!-- No Results -->
                    <div class="text-center mt-4" id="sinResultados" style="display: none;">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            No se encontraron órdenes finalizadas con los filtros aplicados.
                        </div>
                    </div>

                    <!-- Resumen -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card resumen-card">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-graph-up me-2"></i>Resumen de Finalizaciones
                                    </h6>
                                    <div id="resumenOrdenes">
                                        <p>Total de órdenes finalizadas: <strong id="totalOrdenes">0</strong></p>
                                        <p>Monto total finalizado: <strong id="montoTotal">L 0.00</strong></p>
                                        <p>Total de compras registradas: <strong id="totalCompras">0</strong></p>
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
            cargarOrdenesFinalizadas();
            
            // Escuchar cambios en los filtros
            document.getElementById('fecha_inicio').addEventListener('change', cargarOrdenesFinalizadas);
            document.getElementById('fecha_fin').addEventListener('change', cargarOrdenesFinalizadas);
            document.getElementById('id_proveedor').addEventListener('change', cargarOrdenesFinalizadas);
        });

        function cargarOrdenesFinalizadas() {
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
            
            fetch(`/sistema/public/index.php?route=compras&caso=obtenerRecepcionesFinalizadasFiltradas&${queryParams.toString()}`)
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
                container.innerHTML = '<div class="alert alert-danger">Error al cargar las órdenes finalizadas: ' + error.message + '</div>';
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
                const tieneCompra = orden.ID_COMPRA && orden.ESTADO_COMPRA === 'FINALIZADA';
                
                html += `
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-${orden.ID_RECEPCION}">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#${collapseId}" aria-expanded="false" 
                                    aria-controls="${collapseId}">
                                <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                    <div>
                                        <strong>Orden #${orden.ID_RECEPCION}</strong> - ${orden.PROVEEDOR}
                                        <span class="badge bg-estado-finalizada ms-2">
                                            <i class="bi bi-check-circle"></i> FINALIZADA
                                        </span>
                                        ${tieneCompra ? '<span class="badge bg-success ms-1"><i class="bi bi-cart-check"></i> COMPRA REGISTRADA</span>' : ''}
                                    </div>
                                    <div class="text-end">
                                        <div class="total-orden">L ${parseFloat(orden.TOTAL_ORDEN).toFixed(2)}</div>
                                        <small class="text-muted">Finalizada: ${new Date(orden.FECHA_RECEPCION).toLocaleDateString()}</small>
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
                                        <strong>Fecha creación:</strong> ${new Date(orden.FECHA_RECEPCION).toLocaleString()}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Información de Finalización:</strong><br>
                                        <strong>Estado:</strong> ${orden.ESTADO_RECEPCION}<br>
                                        <strong>Total orden:</strong> L ${parseFloat(orden.TOTAL_ORDEN).toFixed(2)}<br>
                                        <strong>Creado por:</strong> ${orden.CREADO_POR || 'SISTEMA'}
                                    </div>
                                </div>
                                
                                ${tieneCompra ? `
                                <div class="info-compra">
                                    <strong><i class="bi bi-info-circle"></i> Información de Compra:</strong><br>
                                    <strong>ID Compra:</strong> ${orden.ID_COMPRA}<br>
                                    <strong>Fecha compra:</strong> ${new Date(orden.FECHA_COMPRA).toLocaleString()}<br>
                                    <strong>Estado compra:</strong> ${orden.ESTADO_COMPRA}<br>
                                    <strong>Total compra:</strong> L ${parseFloat(orden.TOTAL_COMPRA || orden.TOTAL_ORDEN).toFixed(2)}
                                </div>
                                ` : ''}
                                
                                ${orden.OBSERVACIONES ? `
                                <div class="alert alert-info mt-2">
                                    <strong>Observaciones:</strong> ${orden.OBSERVACIONES}
                                </div>
                                ` : ''}
                                
                                <div class="mt-3">
                                    <strong>Productos Recibidos:</strong>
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
                                    <button type="button" class="btn btn-info btn-sm me-2" onclick="verDetalleOrden(${orden.ID_RECEPCION})">
                                        <i class="bi bi-eye"></i> Ver Detalle Completo
                                    </button>
                                    ${tieneCompra ? `
                                    <button type="button" class="btn btn-success btn-sm me-2" onclick="verDetalleCompra(${orden.ID_COMPRA})">
                                        <i class="bi bi-cart-check"></i> Ver Compra
                                    </button>
                                    ` : ''}
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="descargarReporteFinalizacion(${orden.ID_RECEPCION})">
                                        <i class="bi bi-download"></i> Descargar Reporte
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
                console.log('Detalles recibidos para orden finalizada', idRecepcion, ':', data);
                if (data.status === 200 && data.data) {
                    mostrarDetallesOrden(idRecepcion, data.data);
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
                
                const totalOrden = detalles.reduce((sum, detalle) => {
                    const subtotal = detalle.SUBTOTAL || (parseFloat(detalle.CANTIDAD) * parseFloat(detalle.PRECIO_UNITARIO));
                    return sum + parseFloat(subtotal);
                }, 0);
                
                html += `
                    <tr class="table-active">
                        <td colspan="3" class="text-end"><strong>Total de la Orden Finalizada:</strong></td>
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
                document.getElementById('totalCompras').textContent = '0';
                return;
            }
            
            const totalOrdenes = ordenes.length;
            const montoTotal = ordenes.reduce((sum, orden) => sum + parseFloat(orden.TOTAL_ORDEN), 0);
            const totalCompras = ordenes.filter(orden => orden.ID_COMPRA && orden.ESTADO_COMPRA === 'FINALIZADA').length;
            
            document.getElementById('totalOrdenes').textContent = totalOrdenes;
            document.getElementById('montoTotal').textContent = 'L ' + montoTotal.toFixed(2);
            document.getElementById('totalCompras').textContent = totalCompras;
        }

        function limpiarFiltros() {
            document.getElementById('fecha_inicio').value = '';
            document.getElementById('fecha_fin').value = '';
            document.getElementById('id_proveedor').value = '';
            cargarOrdenesFinalizadas();
        }

        function verDetalleOrden(idRecepcion) {
            window.open(`/sistema/public/index.php?route=detalle-orden-finalizada&id_recepcion=${idRecepcion}`, '_blank');
        }

        function verDetalleCompra(idCompra) {
            window.open(`/sistema/public/index.php?route=detalle-compra&id_compra=${idCompra}`, '_blank');
        }

        function descargarReporteFinalizacion(idRecepcion) {
            window.open(`/sistema/public/index.php?route=reporte-finalizacion-pdf&id_recepcion=${idRecepcion}`, '_blank');
        }

        function exportarPDF() {
            const filtros = {
                fecha_inicio: document.getElementById('fecha_inicio').value,
                fecha_fin: document.getElementById('fecha_fin').value,
                id_proveedor: document.getElementById('id_proveedor').value
            };
            
            const queryParams = new URLSearchParams();
            Object.keys(filtros).forEach(key => {
                if (filtros[key]) queryParams.append(key, filtros[key]);
            });
            
            window.open(`/sistema/public/index.php?route=reporte-ordenes-finalizadas-pdf&${queryParams.toString()}`, '_blank');
        }
    </script>
    
    <?php require_once dirname(__DIR__) . '/partials/footer.php'; ?>
</body>
</html>