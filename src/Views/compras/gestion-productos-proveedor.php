<?php
// src/Views/compras/gestion-productos-proveedor.php
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Gestión de Productos por Proveedor - Sistema de Gestión</title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .btn-group-sm .btn {
            padding: 0.2rem 0.4rem;
            font-size: 0.75rem;
            border-radius: 0.2rem;
        }

        .bi {
            font-size: 0.8rem;
        }

        .btn-group {
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            gap: 1px;
        }

        .btn-outline-primary:hover { background-color: #0d6efd; color: white; }
        .btn-outline-info:hover { background-color: #17a2b8; color: white; }
        .btn-outline-warning:hover { background-color: #ffc107; color: black; }
        .btn-outline-danger:hover { background-color: #dc3545; color: white; }
        .btn-outline-success:hover { background-color: #198754; color: white; }

        /* Tabla general */
        .table {
            font-size: 0.85rem !important;
            width: 100% !important;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            white-space: nowrap;
            font-size: 0.9rem;
            padding: 12px 8px;
            border-bottom: 2px solid #dee2e6;
        }

        .table td {
            vertical-align: middle;
            word-wrap: break-word;
            word-break: break-word;
            padding: 10px 8px;
            line-height: 1.3;
            border-bottom: 1px solid #dee2e6;
        }

        .badge {
            font-size: 0.7em;
            padding: 4px 8px;
        }

        /* Columnas específicas */
        .table td:nth-child(1) { /* PROVEEDOR */ 
            min-width: 150px;
            max-width: 200px;
        }

        .table td:nth-child(2) { /* PRODUCTO */
            min-width: 150px;
            max-width: 200px;
        }

        .table td:nth-child(3) { /* DESCRIPCION */
            min-width: 180px;
            max-width: 250px;
        }

        .table td:nth-child(4) { /* UNIDAD */
            min-width: 80px;
            max-width: 100px;
            text-align: center;
        }

        .table td:nth-child(5) { /* PRECIO */
            min-width: 100px;
            max-width: 120px;
            text-align: right;
        }

        .table td:nth-child(6) { /* FECHA CREACION */
            min-width: 120px;
            max-width: 130px;
            white-space: nowrap;
        }

        .table td:nth-child(7) { /* ESTADO */
            min-width: 80px;
            max-width: 90px;
            text-align: center;
        }

        /* Columna de acciones */
        .table th:last-child,
        .table td:last-child {
            width: 120px !important;
            min-width: 120px !important;
            max-width: 120px !important;
            padding: 8px 4px !important;
            text-align: center;
        }

        /* Loading styles */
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

        .bg-estado-activo {
            background-color: #198754 !important;
        }

        .bg-estado-inactivo {
            background-color: #6c757d !important;
        }

        /* Price styling */
        .price {
            font-weight: 600;
            color: #198754;
        }

        /* Header styles */
        .page-header {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .table {
                font-size: 0.8rem !important;
            }
            
            .table th,
            .table td {
                padding: 8px 6px;
            }
        }

        /* Hover effects */
        .table tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.04);
        }

        /* Alertas flotantes */
        .alert-flotante {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }

        .proveedor-header {
            background-color: #e9ecef !important;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php require_once dirname(__DIR__) . '/partials/header.php'; ?>
    <?php require_once dirname(__DIR__) . '/partials/sidebar.php'; ?>
    
    <main id="main" class="main">
        <div class="container-fluid">
            
            <!-- Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 mb-0">Gestión de Productos por Proveedor</h1>
                    <div class="d-flex gap-2">
                        <!-- Botón Nuevo Producto -->
                        <a href="/sistema/public/registrar-materia-prima" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Nuevo Producto
                        </a>
                        
                        <!-- Botón Exportar PDF -->
                        <button class="btn btn-warning" onclick="exportarPDF()">
                            <i class="bi bi-file-pdf"></i> Exportar PDF
                        </button>
                    </div>
                </div>
            </div>

            <!-- Información -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        <div>
                            <strong>Productos por Proveedor:</strong> Visualice todos los productos disponibles organizados por proveedor.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card">
                <div class="card-body">
                    <!-- Filtros -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="bg-light p-3 rounded">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label for="filtro_nombre" class="form-label">Nombre del Producto</label>
                                        <input type="text" class="form-control" id="filtro_nombre" 
                                               placeholder="Buscar por producto...">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="filtro_proveedor" class="form-label">Proveedor</label>
                                        <input type="text" class="form-control" id="filtro_proveedor" 
                                               placeholder="Buscar por proveedor...">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="filtro_estado" class="form-label">Estado</label>
                                        <select class="form-select" id="filtro_estado">
                                            <option value="">Todos los estados</option>
                                            <option value="ACTIVO">Activo</option>
                                            <option value="INACTIVO">Inactivo</option>
                                        </select>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loading -->
                    <div class="loading" id="loading">
                        <div class="loading-spinner"></div>
                        <p class="text-muted mt-2">Cargando productos...</p>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="tablaProductosProveedores">
                            <thead>
                                <tr>
                                    <th>Proveedor</th>
                                    <th>Producto</th>
                                    <th>Descripción</th>
                                    <th>Unidad</th>
                                    <th>Precio Unitario</th>
                                    <th>Fecha Creación</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyProductosProveedores">
                                <!-- Los productos se cargarán aquí dinámicamente -->
                            </tbody>
                        </table>
                    </div>

                    <!-- No Results -->
                    <div class="text-center mt-4" id="sinResultados" style="display: none;">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            No se encontraron productos con los filtros aplicados.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            cargarProductosProveedores();
            
            document.getElementById('filtro_nombre').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') cargarProductosProveedores();
            });
            
            document.getElementById('filtro_proveedor').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') cargarProductosProveedores();
            });
            
            document.getElementById('filtro_estado').addEventListener('change', cargarProductosProveedores);
        });

        function cargarProductosProveedores() {
            const loading = document.getElementById('loading');
            const tbody = document.getElementById('tbodyProductosProveedores');
            const sinResultados = document.getElementById('sinResultados');
            
            loading.style.display = 'block';
            tbody.innerHTML = '';
            sinResultados.style.display = 'none';
            
            const filtros = {
                filtro_nombre: document.getElementById('filtro_nombre').value,
                filtro_proveedor: document.getElementById('filtro_proveedor').value,
                filtro_estado: document.getElementById('filtro_estado').value
            };
            
            const queryParams = new URLSearchParams();
            Object.keys(filtros).forEach(key => {
                if (filtros[key]) queryParams.append(key, filtros[key]);
            });
            
            fetch(`/sistema/public/index.php?route=compras&caso=listarProductosProveedores&${queryParams.toString()}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 200 && data.data && data.data.length > 0) {
                    mostrarProductosProveedores(data.data);
                } else {
                    tbody.innerHTML = '';
                    sinResultados.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error al cargar los productos</td></tr>';
            })
            .finally(() => {
                loading.style.display = 'none';
            });
        }

        function mostrarProductosProveedores(productos) {
            const tbody = document.getElementById('tbodyProductosProveedores');
            const sinResultados = document.getElementById('sinResultados');
            
            if (productos.length === 0) {
                tbody.innerHTML = '';
                sinResultados.style.display = 'block';
                return;
            }
            
            let html = '';
            let proveedorActual = '';
            
            productos.forEach(producto => {
                // Agrupar por proveedor
                if (producto.NOMBRE_PROVEEDOR !== proveedorActual) {
                    proveedorActual = producto.NOMBRE_PROVEEDOR;
                    html += `
                        <tr class="proveedor-header">
                            <td colspan="8" class="fw-bold">
                                <i class="bi bi-building me-2"></i>${proveedorActual}
                                ${producto.CONTACTO ? ` - Contacto: ${producto.CONTACTO}` : ''}
                                ${producto.TELEFONO ? ` - Tel: ${producto.TELEFONO}` : ''}
                            </td>
                        </tr>
                    `;
                }
                
                html += `
                    <tr>
                        <td>
                            <small class="text-muted">${producto.NOMBRE_PROVEEDOR}</small>
                        </td>
                        <td>
                            <strong>${producto.NOMBRE_PRODUCTO}</strong>
                        </td>
                        <td>${producto.DESCRIPCION || '-'}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary">${producto.UNIDAD}</span>
                        </td>
                        <td class="text-end price">
                            L ${parseFloat(producto.PRECIO_UNITARIO).toFixed(2)}
                        </td>
                        <td>
                            ${producto.FECHA_CREACION_FORMATEADA || '-'}
                        </td>
                        <td class="text-center">
                            <span class="badge ${getBadgeClass(producto.ESTADO)}">
                                ${producto.ESTADO}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-info" onclick="editarProductoProveedor(${producto.ID_PROVEEDOR_PRODUCTO})" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-outline-warning" onclick="cambiarEstadoProducto(${producto.ID_PROVEEDOR_PRODUCTO}, '${producto.ESTADO}', '${producto.NOMBRE_PRODUCTO.replace(/'/g, "\\'")}')" title="${producto.ESTADO === 'ACTIVO' ? 'Desactivar' : 'Activar'}">
                                    <i class="bi ${producto.ESTADO === 'ACTIVO' ? 'bi-pause-circle' : 'bi-play-circle'}"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
            sinResultados.style.display = 'none';
        }

        function getBadgeClass(estado) {
            return estado === 'ACTIVO' ? 'bg-estado-activo' : 'bg-estado-inactivo';
        }

        function limpiarFiltros() {
            document.getElementById('filtro_nombre').value = '';
            document.getElementById('filtro_proveedor').value = '';
            document.getElementById('filtro_estado').value = '';
            cargarProductosProveedores();
        }

        function editarProductoProveedor(idProductoProveedor) {
    window.location.href = `/sistema/public/editar-productos-proveedores?id=${idProductoProveedor}`;
}

        function cambiarEstadoProducto(idProductoProveedor, estadoActual, nombreProducto) {
            const nuevoEstado = estadoActual === 'ACTIVO' ? 'INACTIVO' : 'ACTIVO';
            const accion = nuevoEstado === 'ACTIVO' ? 'activar' : 'desactivar';
            
            if (confirm(`¿Está seguro que desea ${accion} el producto: ${nombreProducto}?`)) {
                // Aquí puedes implementar el cambio de estado
                console.log(`Cambiando estado del producto ${idProductoProveedor} a ${nuevoEstado}`);
                // fetch para cambiar estado
                alert(`Producto ${accion}do exitosamente`);
                cargarProductosProveedores(); // Recargar la tabla
            }
        }

        function exportarPDF() {
            const filtros = {
                filtro_nombre: document.getElementById('filtro_nombre').value,
                filtro_proveedor: document.getElementById('filtro_proveedor').value,
                filtro_estado: document.getElementById('filtro_estado').value
            };
            
            const queryParams = new URLSearchParams();
            Object.keys(filtros).forEach(key => {
                if (filtros[key]) queryParams.append(key, filtros[key]);
            });
            
            // Aquí puedes implementar la exportación a PDF
            alert('Funcionalidad de exportación PDF en desarrollo');
            // window.open(`/sistema/public/index.php?route=reporte-productos-proveedores-pdf&${queryParams.toString()}`, '_blank');
        }

        function mostrarAlerta(mensaje, tipo = 'info') {
            const alertClass = {
                'success': 'alert-success',
                'error': 'alert-danger',
                'warning': 'alert-warning',
                'info': 'alert-info'
            }[tipo] || 'alert-info';

            const alertDiv = document.createElement('div');
            alertDiv.className = `alert ${alertClass} alert-dismissible fade show alert-flotante`;
            alertDiv.innerHTML = `
                <i class="bi ${tipo === 'success' ? 'bi-check-circle' : tipo === 'error' ? 'bi-exclamation-circle' : tipo === 'warning' ? 'bi-exclamation-triangle' : 'bi-info-circle'} me-2"></i>
                ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 5000);
        }
    </script>
    
    <?php require_once dirname(__DIR__) . '/partials/footer.php'; ?>
</body>
</html>