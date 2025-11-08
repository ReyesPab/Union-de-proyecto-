<?php
// Crear Receta - Vista
use App\models\produccionModel;

// Obtener datos necesarios para el formulario
try {
    require_once __DIR__ . '/../../models/produccionModel.php';
    $productos = produccionModel::obtenerProductosProduccion();
    $materiasPrimas = produccionModel::obtenerMateriasPrimas();
} catch (Exception $e) {
    error_log("Error al cargar datos para recetas: " . $e->getMessage());
    $productos = [];
    $materiasPrimas = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Crear Receta - Rosquilleria</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #8B4513;
            --secondary-color: #D2691E;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --light-bg: #f8f9fa;
            --border-color: #dee2e6;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .main {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .pagetitle {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .pagetitle h1 {
            color: var(--primary-color);
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 0;
        }
        
        .breadcrumb-item a {
            color: var(--secondary-color);
            text-decoration: none;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: none;
            margin-bottom: 25px;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .card-title {
            color: var(--primary-color);
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-bg);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid var(--border-color);
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.95rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(210, 105, 30, 0.25);
        }
        
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .table-detalles th {
            background: linear-gradient(135deg, var(--primary-color), #A0522D);
            color: white;
            font-weight: 600;
            padding: 15px 12px;
            border: none;
        }
        
        .table-detalles td {
            padding: 15px 12px;
            vertical-align: middle;
            border-color: var(--border-color);
        }
        
        .btn {
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 600;
            border: none;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-sm {
            padding: 8px 16px;
            font-size: 0.85rem;
        }
        
        .btn-agregar {
            background: linear-gradient(135deg, var(--success-color), #219653);
            color: white;
        }
        
        .btn-eliminar {
            background: linear-gradient(135deg, var(--danger-color), #c0392b);
            color: white;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color), #CD853F);
            color: white;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: white;
        }
        
        .unidad-display {
            font-size: 0.8rem;
            margin-top: 5px;
            display: block;
            color: #6c757d;
        }
        
        .stock-info {
            font-size: 0.75rem;
            color: #28a745;
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .main {
                padding: 15px;
            }
            
            .card-body {
                padding: 20px;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 10px;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
<?php require_once dirname(__DIR__) . '/partials/header.php'; ?>
<?php require_once dirname(__DIR__) . '/partials/sidebar.php'; ?>
    
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Crear Receta</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/sistema/public/index.php?route=dashboard">Inicio</a></li>
                <li class="breadcrumb-item"><a href="/sistema/public/index.php?route=produccion">Producción</a></li>
                <li class="breadcrumb-item active">Crear Receta</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Información de la Receta</h5>
                        
                        <form id="formReceta">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="id_producto" class="form-label">Producto *</label>
                                    <select class="form-select" id="id_producto" name="id_producto" required>
                                        <option value="">Seleccionar producto...</option>
                                        <?php foreach ($productos['data'] ?? [] as $producto): ?>
                                            <option value="<?php echo $producto['ID_PRODUCTO']; ?>">
                                                <?php echo htmlspecialchars($producto['NOMBRE']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-muted">Productos disponibles: <?php echo count($productos['data'] ?? []); ?></small>
                                </div>
                                <div class="col-md-6">
                                    <label for="descripcion" class="form-label">Descripción de la Receta</label>
                                    <textarea class="form-control" id="descripcion" name="descripcion" rows="2" placeholder="Descripción opcional de la receta..."></textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12">
                                    <h5 class="card-title">Ingredientes de la Receta</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-detalles">
                                            <thead>
                                                <tr>
                                                    <th width="45%">Materia Prima</th>
                                                    <th width="20%">Unidad de Medida</th>
                                                    <th width="20%">Cantidad Necesaria</th>
                                                    <th width="15%">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="detalles-body">
                                                <!-- Las filas de detalles se agregarán aquí dinámicamente -->
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4" class="text-center">
                                                        <button type="button" class="btn btn-agregar btn-sm" onclick="agregarDetalle()">
                                                            <i class="bi bi-plus-circle"></i> Agregar Ingrediente
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 text-end">
                                    <button type="button" class="btn btn-secondary" onclick="cancelarReceta()">
                                        <i class="bi bi-x-circle"></i> Cancelar
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Guardar Receta
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
// Variables globales
let contadorDetalles = 0;
let detalles = [];
let materiasPrimas = <?php echo json_encode($materiasPrimas['data'] ?? []); ?>;

document.addEventListener('DOMContentLoaded', function() {
    // Agregar primera fila vacía
    agregarDetalle();
    
    // Configurar formulario
    document.getElementById('formReceta').addEventListener('submit', guardarReceta);
});

function agregarDetalle() {
    contadorDetalles++;
    const tbody = document.getElementById('detalles-body');
    
    const tr = document.createElement('tr');
    tr.id = `detalle-${contadorDetalles}`;
    
    tr.innerHTML = `
        <td>
            <select class="form-select materia-prima-select" name="detalles[${contadorDetalles}][id_materia_prima]" required onchange="actualizarUnidad(this)">
                <option value="">Seleccionar materia prima...</option>
                ${materiasPrimas.length > 0 ? materiasPrimas.map(mp => 
                    `<option value="${mp.ID_MATERIA_PRIMA}" 
                            data-unidad="${mp.UNIDAD}"
                            data-stock="${mp.STOCK_ACTUAL}">
                        ${mp.NOMBRE}
                    </option>`
                ).join('') : '<option value="">No hay materias primas disponibles</option>'}
            </select>
            <small class="unidad-display" id="unidad-${contadorDetalles}"></small>
            <small class="stock-info" id="stock-${contadorDetalles}"></small>
        </td>
        <td>
            <span class="form-control-plaintext unidad-texto fw-bold" id="unidad-texto-${contadorDetalles}">-</span>
        </td>
        <td>
            <input type="number" class="form-control cantidad" name="detalles[${contadorDetalles}][cantidad_necesaria]" 
                   step="0.001" min="0.001" required placeholder="0.000">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-eliminar btn-sm" onclick="eliminarDetalle(${contadorDetalles})" ${contadorDetalles === 1 ? 'disabled' : ''}>
                <i class="bi bi-trash"></i> Eliminar
            </button>
        </td>
    `;
    
    tbody.appendChild(tr);
    
    // Inicializar el detalle
    detalles.push({
        id: contadorDetalles,
        id_materia_prima: '',
        cantidad_necesaria: 0
    });
    
    console.log('DEBUG: Detalle agregado. Total detalles:', detalles.length);
}

function eliminarDetalle(id) {
    const tr = document.getElementById(`detalle-${id}`);
    if (tr) {
        tr.remove();
        
        // Actualizar el array de detalles
        const detalleIndex = detalles.findIndex(d => d.id === id);
        if (detalleIndex !== -1) {
            detalles.splice(detalleIndex, 1);
        }
        
        // Habilitar botones de eliminar si hay más de una fila
        const deleteButtons = document.querySelectorAll('.btn-eliminar');
        if (deleteButtons.length > 1) {
            deleteButtons.forEach(btn => btn.disabled = false);
        }
        
        console.log('DEBUG: Detalle eliminado. Detalles restantes:', detalles.length);
    }
}

function actualizarUnidad(select) {
    const id = parseInt(select.name.match(/\[(\d+)\]/)[1]);
    const selectedOption = select.options[select.selectedIndex];
    const unidadDisplay = document.getElementById(`unidad-${id}`);
    const stockDisplay = document.getElementById(`stock-${id}`);
    const unidadTexto = document.getElementById(`unidad-texto-${id}`);
    
    if (selectedOption.value) {
        const unidad = selectedOption.getAttribute('data-unidad');
        const stock = selectedOption.getAttribute('data-stock');
        
        unidadDisplay.textContent = `Unidad: ${unidad}`;
        stockDisplay.textContent = `Stock disponible: ${parseFloat(stock || 0).toFixed(2)}`;
        unidadTexto.textContent = unidad;
        
        const detalleIndex = detalles.findIndex(d => d.id === id);
        if (detalleIndex !== -1) {
            detalles[detalleIndex].id_materia_prima = selectedOption.value;
        }
    } else {
        unidadDisplay.textContent = '';
        stockDisplay.textContent = '';
        unidadTexto.textContent = '-';
        
        const detalleIndex = detalles.findIndex(d => d.id === id);
        if (detalleIndex !== -1) {
            detalles[detalleIndex].id_materia_prima = '';
        }
    }
}

function cancelarReceta() {
    if (confirm('¿Está seguro de que desea cancelar? Se perderán todos los datos ingresados.')) {
        window.location.href = '/sistema/public/index.php?route=produccion';
    }
}

// Función para verificar receta existente
function verificarRecetaExistente(idProducto) {
    if (!idProducto) return;
    
    const url = `/sistema/public/index.php?route=produccion&caso=verificarRecetaExistente&id_producto=${idProducto}`;
    
    fetch(url)
    .then(response => response.json())
    .then(data => {
        if (data.data && data.data.existe_receta) {
            mostrarAlertaRecetaExistente(data.data);
        } else {
            ocultarAlertaRecetaExistente();
        }
    })
    .catch(error => {
        console.error('Error al verificar receta:', error);
    });
}

// Función para mostrar alerta de receta existente
function mostrarAlertaRecetaExistente(datos) {
    let alerta = document.getElementById('alerta-receta-existente');
    
    if (!alerta) {
        alerta = document.createElement('div');
        alerta.id = 'alerta-receta-existente';
        alerta.className = 'alert alert-warning alert-dismissible fade show';
        alerta.innerHTML = `
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>¡Atención!</strong> Ya existe una receta para <strong>${datos.nombre_producto}</strong> 
            con ${datos.total_ingredientes} ingrediente(s). 
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="sobreescribir-receta" name="sobreescribir">
                <label class="form-check-label" for="sobreescribir-receta">
                    Sobreescribir receta existente
                </label>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const cardBody = document.querySelector('.card-body');
        const form = document.getElementById('formReceta');
        cardBody.insertBefore(alerta, form);
    }
}


// Event listener para cambio de producto
document.getElementById('id_producto').addEventListener('change', function() {
    const idProducto = this.value;
    if (idProducto) {
        verificarRecetaExistente(idProducto);
    } else {
        ocultarAlertaRecetaExistente();
    }
});

function guardarReceta(event) {
    event.preventDefault();
    
    console.log('DEBUG: Iniciando guardado de receta...');
    
    const producto = document.getElementById('id_producto').value;
    if (!producto) {
        mostrarAlerta('Debe seleccionar un producto', 'warning');
        document.getElementById('id_producto').focus();
        return;
    }
    
    // OBTENER VALOR DE SOBREESCRIBIR
    const sobreescribirCheckbox = document.getElementById('sobreescribir-receta');
    const sobreescribir = sobreescribirCheckbox ? sobreescribirCheckbox.checked : false;
    
    // Validar y recolectar detalles
    const detallesValidos = [];
    const detallesRows = document.querySelectorAll('#detalles-body tr');
    let detallesValidosCount = 0;
    let hayErrores = false;
    
    detallesRows.forEach((row, index) => {
        const materiaPrimaSelect = row.querySelector('.materia-prima-select');
        const idMateriaPrima = materiaPrimaSelect.value;
        const cantidadInput = row.querySelector('.cantidad');
        const cantidad = parseFloat(cantidadInput.value) || 0;
        
        // Validar materia prima seleccionada
        if (!idMateriaPrima) {
            mostrarAlerta(`Debe seleccionar una materia prima en la fila ${index + 1}`, 'warning');
            materiaPrimaSelect.focus();
            hayErrores = true;
            return;
        }
        
        // Validar cantidad
        if (cantidad <= 0) {
            mostrarAlerta(`La cantidad debe ser mayor a 0 en la fila ${index + 1}`, 'warning');
            cantidadInput.focus();
            hayErrores = true;
            return;
        }
        
        if (idMateriaPrima && cantidad > 0) {
            detallesValidos.push({
                id_materia_prima: parseInt(idMateriaPrima),
                cantidad_necesaria: cantidad
            });
            detallesValidosCount++;
        }
    });
    
    if (hayErrores) return;
    
    console.log('DEBUG: Detalles válidos encontrados:', detallesValidos);
    
    if (detallesValidosCount === 0) {
        mostrarAlerta('Debe agregar al menos un ingrediente con cantidad válida', 'warning');
        return;
    }

    const datosEnvio = {
        id_producto: parseInt(producto),
        detalles: detallesValidos,
        descripcion: document.getElementById('descripcion').value
    };

    console.log('DEBUG: Enviando datos:', datosEnvio);
    
    const submitBtn = document.querySelector('#formReceta button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Procesando...';
    submitBtn.disabled = true;
    
    // 🆕 DECIDIR QUÉ ENDPOINT USAR SEGÚN SOBREESCRIBIR
    let url;
    if (sobreescribir) {
        url = '/sistema/public/index.php?route=produccion&caso=sobreescribirReceta';
    } else {
        url = '/sistema/public/index.php?route=produccion&caso=crearReceta';
    }
    
    console.log('DEBUG: URL completa:', url, 'Sobreescribir:', sobreescribir);
    
    // Usar FormData para enviar los datos
    const formData = new FormData();
    formData.append('id_producto', datosEnvio.id_producto);
    formData.append('detalles', JSON.stringify(datosEnvio.detalles));
    formData.append('descripcion', datosEnvio.descripcion);
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('DEBUG: Respuesta del servidor:', data);
        
        if (data.status === 201 || data.status === 200 || data.success) {
            const mensaje = data.message || (sobreescribir ? 'Receta sobreescrita exitosamente' : 'Receta creada exitosamente');
            mostrarAlerta('✅ ' + mensaje, 'success');
            setTimeout(() => {
                window.location.href = '/sistema/public/index.php?route=produccion';
            }, 2000);
        } else {
            // 🆕 MANEJO ESPECIAL PARA RECETA EXISTENTE
            if (data.status === 409 && data.existe_receta) {
                mostrarAlertaRecetaExistente(data);
            } else {
                mostrarAlerta('❌ ' + (data.message || 'Error desconocido'), 'error');
            }
        }
    })
    .catch(error => {
        console.error('DEBUG: Error completo:', error);
        mostrarAlerta('Error al guardar la receta: ' + error.message, 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// 🆕 FUNCIÓN MEJORADA PARA MOSTRAR ALERTA DE RECETA EXISTENTE
function mostrarAlertaRecetaExistente(datos) {
    let alerta = document.getElementById('alerta-receta-existente');
    
    if (!alerta) {
        alerta = document.createElement('div');
        alerta.id = 'alerta-receta-existente';
        alerta.className = 'alert alert-warning alert-dismissible fade show';
        alerta.innerHTML = `
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>¡Atención!</strong> ${datos.message}
            <div class="mt-2">
                <p class="mb-2"><strong>${datos.nombre_producto}</strong> tiene ${datos.total_ingredientes} ingrediente(s) en su receta actual.</p>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="sobreescribir-receta" name="sobreescribir">
                    <label class="form-check-label fw-bold" for="sobreescribir-receta">
                        <i class="bi bi-arrow-repeat"></i> Sobreescribir receta existente
                    </label>
                </div>
                <small class="text-muted d-block mt-1">Al marcar esta opción, la receta actual será reemplazada completamente.</small>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const cardBody = document.querySelector('.card-body');
        const form = document.getElementById('formReceta');
        cardBody.insertBefore(alerta, form);
        
        // 🆕 AGREGAR EVENT LISTENER AL CHECKBOX
        const checkbox = document.getElementById('sobreescribir-receta');
        if (checkbox) {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    alerta.classList.remove('alert-warning');
                    alerta.classList.add('alert-info');
                } else {
                    alerta.classList.remove('alert-info');
                    alerta.classList.add('alert-warning');
                }
            });
        }
    }
}

function mostrarAlerta(mensaje, tipo = 'info') {
    const alerta = document.createElement('div');
    alerta.className = `alert alert-${tipo === 'error' ? 'danger' : tipo} alert-dismissible fade show`;
    alerta.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insertar al inicio del card-body
    const cardBody = document.querySelector('.card-body');
    cardBody.insertBefore(alerta, cardBody.firstChild);
    
    // Auto-eliminar después de 5 segundos
    setTimeout(() => {
        if (alerta.parentNode) {
            alerta.remove();
        }
    }, 5000);
}

function validarMateriasPrimasDuplicadas() {
    const materiasSeleccionadas = new Set();
    const selects = document.querySelectorAll('.materia-prima-select');
    let hayDuplicados = false;
    
    selects.forEach((select, index) => {
        if (select.value) {
            if (materiasSeleccionadas.has(select.value)) {
                mostrarAlerta(`La materia prima está duplicada en la fila ${index + 1}`, 'warning');
                select.focus();
                hayDuplicados = true;
            }
            materiasSeleccionadas.add(select.value);
        }
    });
    
    return !hayDuplicados;
}

// Actualizar cantidades en tiempo real
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('cantidad')) {
        const row = e.target.closest('tr');
        const id = parseInt(row.id.split('-')[1]);
        const cantidad = parseFloat(e.target.value) || 0;
        
        const detalleIndex = detalles.findIndex(d => d.id === id);
        if (detalleIndex !== -1) {
            detalles[detalleIndex].cantidad_necesaria = cantidad;
        }
    }
});

// ✅ CORREGIDO: Event listener para validar duplicados - FUERA del otro event listener
document.getElementById('formReceta').addEventListener('submit', function(event) {
    if (!validarMateriasPrimasDuplicadas()) {
        event.preventDefault();
        return false;
    }
});
</script>

<?php require_once dirname(__DIR__) . '/partials/footer.php'; ?>
<!-- Agregar antes del cierre del body -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>