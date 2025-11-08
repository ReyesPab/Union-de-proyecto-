<?php
// src/Views/compras/registrar-materia-prima.php
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Registrar Materia Prima - Sistema de Gestión</title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: none;
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 20px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 25px;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .required-label::after {
            content: " *";
            color: #dc3545;
        }
        
        .valid-feedback, .invalid-feedback {
            display: block;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 0.5rem;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .numeric-input {
            text-align: right;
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
                    <h1 class="h2 mb-0">Registrar Nuevos Productos de los Proveedores </h1>
                    <a href="/sistema/public/gestion-proveedores" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>

            <!-- Formulario -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="bi bi-box-seam me-2"></i>Información de los Productos
                            </h4>
                        </div>
                        <div class="card-body">
                            <form id="formRegistrarMateriaPrima" novalidate>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nombre" class="form-label required-label">Nombre de la Materia Prima</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" required 
                                               placeholder="Ingrese el nombre de la materia prima"
                                               minlength="3" maxlength="100"
                                               pattern="[A-Za-zÁáÉéÍíÓóÚúÑñ0-9\s]{3,100}">
                                        <div class="valid-feedback">Nombre válido</div>
                                        <div class="invalid-feedback">
                                            El nombre debe tener entre 3 y 100 caracteres (solo letras, números y espacios)
                                        </div>
                                        <div class="form-text">Mínimo 3 caracteres, máximo 100. Se permiten letras, números y espacios.</div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="descripcion" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="descripcion" name="descripcion" 
                                                  rows="2" placeholder="Descripción detallada de la materia prima"
                                                  maxlength="255"></textarea>
                                        <div class="form-text">Máximo 255 caracteres</div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="id_proveedor" class="form-label required-label">Proveedor</label>
                                        <select class="form-select" id="id_proveedor" name="id_proveedor" required>
                                            <option value="">Seleccione un proveedor</option>
                                            <!-- Los proveedores se cargarán dinámicamente -->
                                        </select>
                                        <div class="valid-feedback">Proveedor válido</div>
                                        <div class="invalid-feedback">Por favor seleccione un proveedor</div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="id_unidad_medida" class="form-label required-label">Unidad de Medida</label>
                                        <select class="form-select" id="id_unidad_medida" name="id_unidad_medida" required>
                                            <option value="">Seleccione una unidad</option>
                                            <!-- Las unidades se cargarán dinámicamente -->
                                        </select>
                                        <div class="valid-feedback">Unidad válida</div>
                                        <div class="invalid-feedback">Por favor seleccione una unidad de medida</div>
                                    </div>
                                </div>
                                
                                
                                    
                                    <!-- Cambiar el campo de precio -->
<label for="precio_promedio" class="form-label required-label">Precio Unitario (L)</label>
<input type="number" class="form-control numeric-input" id="precio_unitario" name="precio_unitario" required 
       placeholder="0.00" min="0.01" step="0.01" value="0.00">
<div class="valid-feedback">Precio válido</div>
<div class="invalid-feedback">El precio unitario debe ser mayor a 0</div>
<div class="form-text">Precio unitario en Lempiras</div>

<!-- Eliminar los campos de stock mínimo y máximo -->
<!-- Quitar los inputs para minimo y maximo -->
                                
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <button type="button" class="btn btn-secondary me-md-2" onclick="cancelarRegistro()">
                                                <i class="bi bi-x-circle"></i> Cancelar
                                            </button>
                                            <button type="submit" class="btn btn-primary" id="btnRegistrar" disabled>
                                                <i class="bi bi-check-circle"></i> Registrar Materia Prima
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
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
    console.log('Formulario cargado');
    
    // Inicializar variables de validación
    nombreValido = false;
    proveedorValido = false;
    unidadValido = false;
    precioValido = false;
    nombreUnico = false; // Asumimos que está disponible hasta que se verifique
    
    // Cargar datos iniciales
    cargarProveedoresActivos();
    cargarUnidadesMedida();
    
    const form = document.getElementById('formRegistrarMateriaPrima');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        console.log('Formulario enviado');
        registrarProductoProveedor();
    });
    
    // Validación en tiempo real para todos los campos
    document.getElementById('nombre').addEventListener('input', function() {
        validarNombre();
        verificarBoton();
    });
    
    document.getElementById('id_proveedor').addEventListener('change', function() {
        proveedorValido = this.value !== '';
        console.log('Proveedor seleccionado:', this.value, 'Válido:', proveedorValido);
        // Si cambia el proveedor, revalidar nombre único
        if (nombreValido) {
            validarNombreUnico();
        }
        verificarBoton();
    });
    
    document.getElementById('id_unidad_medida').addEventListener('change', function() {
        unidadValido = this.value !== '';
        console.log('Unidad seleccionada:', this.value, 'Válido:', unidadValido);
        verificarBoton();
    });
    
    document.getElementById('precio_unitario').addEventListener('input', function() {
        validarPrecio();
        verificarBoton();
    });
    
    // Validar unicidad cuando el usuario sale del campo
    document.getElementById('nombre').addEventListener('blur', function() {
        if (nombreValido && proveedorValido) {
            validarNombreUnico();
        }
    });
    
    // Verificar botón inicialmente
    setTimeout(verificarBoton, 100);
});

// Variables para controlar validaciones (ahora están declaradas correctamente)
let nombreValido = false;
let proveedorValido = false;
let unidadValido = false;
let precioValido = false;
let nombreUnico = false;

async function cargarProveedoresActivos() {
    try {
        console.log('🔍 Cargando proveedores activos...');
        
        const response = await fetch('/sistema/public/index.php?route=compras&caso=obtenerProveedoresActivosRegistroProductos');
        
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('📦 Proveedores recibidos:', data);
        
        if (data.status === 200 && data.data && data.data.length > 0) {
            const select = document.getElementById('id_proveedor');
            
            // Limpiar opciones existentes (excepto la primera)
            while (select.children.length > 1) {
                select.removeChild(select.lastChild);
            }
            
            // Agregar nuevas opciones
            data.data.forEach(proveedor => {
                const option = document.createElement('option');
                option.value = proveedor.ID_PROVEEDOR;
                option.textContent = proveedor.NOMBRE;
                if (proveedor.CONTACTO) {
                    option.textContent += ` - ${proveedor.CONTACTO}`;
                }
                select.appendChild(option);
            });
            
            console.log('🎉 Proveedores cargados exitosamente:', data.data.length);
        } else {
            console.error('❌ Error cargando proveedores:', data.message);
            // Opción de fallback
            const select = document.getElementById('id_proveedor');
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'No hay proveedores activos';
            select.appendChild(option);
        }
    } catch (error) {
        console.error('💥 Error cargando proveedores:', error);
        
        // Opción de fallback
        const select = document.getElementById('id_proveedor');
        const option = document.createElement('option');
        option.value = '';
        option.textContent = 'Error cargando proveedores';
        select.appendChild(option);
    }
}

async function cargarUnidadesMedida() {
    try {
        console.log('🔍 Cargando unidades de medida...');
        const response = await fetch('/sistema/public/index.php?route=compras&caso=obtenerUnidadesMedida');
        const data = await response.json();
        
        console.log('📦 Unidades recibidas:', data);
        
        if (data.status === 200 && data.data) {
            const select = document.getElementById('id_unidad_medida');
            
            // Limpiar opciones existentes (excepto la primera)
            while (select.children.length > 1) {
                select.removeChild(select.lastChild);
            }
            
            data.data.forEach(unidad => {
                const option = document.createElement('option');
                option.value = unidad.ID_UNIDAD_MEDIDA;
                option.textContent = `${unidad.UNIDAD} - ${unidad.DESCRIPCION}`;
                select.appendChild(option);
            });
            
            console.log('🎉 Unidades cargadas exitosamente:', data.data.length);
        } else {
            console.error('❌ Error cargando unidades:', data.message);
        }
    } catch (error) {
        console.error('💥 Error cargando unidades:', error);
    }
}

function validarNombre() {
    const nombreInput = document.getElementById('nombre');
    const nombre = nombreInput.value.trim();
    
    console.log('Validando nombre:', nombre);
    
    // Validar formato (letras, números y espacios)
    const regex = /^[A-Za-zÁáÉéÍíÓóÚúÑñ0-9\s]{3,100}$/;
    nombreValido = regex.test(nombre);
    
    console.log('Nombre válido:', nombreValido);
    
    if (nombreValido) {
        nombreInput.classList.remove('is-invalid');
        nombreInput.classList.add('is-valid');
        // Si hay proveedor seleccionado, validar nombre único
        if (proveedorValido) {
            validarNombreUnico();
        }
    } else {
        nombreInput.classList.remove('is-valid');
        nombreInput.classList.add('is-invalid');
        nombreUnico = false;
    }
    
    verificarBoton();
    return nombreValido;
}

function validarPrecio() {
    const precioInput = document.getElementById('precio_unitario');
    const precio = parseFloat(precioInput.value) || 0;
    
    precioValido = precio > 0;
    
    console.log('Precio validado:', precio, 'Válido:', precioValido);
    
    if (precioValido) {
        precioInput.classList.remove('is-invalid');
        precioInput.classList.add('is-valid');
    } else {
        precioInput.classList.remove('is-valid');
        precioInput.classList.add('is-invalid');
    }
    
    return precioValido;
}

async function validarNombreUnico() {
    const nombreInput = document.getElementById('nombre');
    const nombre = nombreInput.value.trim();
    const proveedor = document.getElementById('id_proveedor').value;
    
    if (!nombre || !proveedor) {
        nombreUnico = false;
        verificarBoton();
        return;
    }
    
    console.log('Validando nombre único:', nombre, 'para proveedor:', proveedor);
    
    try {
        // Por ahora asumimos que está disponible (deberías implementar la verificación real)
        // En una implementación real, harías una petición al servidor para verificar
        nombreUnico = true;
        console.log('Nombre único validado:', nombreUnico);
        verificarBoton();
        
    } catch (error) {
        console.error('Error validando nombre:', error);
        nombreUnico = true; // Por defecto permitir registro
        verificarBoton();
    }
}

function verificarBoton() {
    const btnRegistrar = document.getElementById('btnRegistrar');
    
    console.log('Estado validaciones - Nombre:', nombreValido, 
                'Proveedor:', proveedorValido, 
                'Unidad:', unidadValido, 
                'Precio:', precioValido,
                'Nombre Único:', nombreUnico);
    
    const formularioValido = nombreValido && 
                           proveedorValido && 
                           unidadValido && 
                           precioValido &&
                           nombreUnico;
    
    console.log('Formulario válido:', formularioValido);
    console.log('Botón habilitado:', formularioValido);
    
    btnRegistrar.disabled = !formularioValido;
    
    // Feedback visual adicional
    if (formularioValido) {
        btnRegistrar.classList.remove('btn-secondary');
        btnRegistrar.classList.add('btn-primary');
    } else {
        btnRegistrar.classList.remove('btn-primary');
        btnRegistrar.classList.add('btn-secondary');
    }
}

function validarFormularioCompleto() {
    console.log('Validando formulario completo...');
    
    // Revalidar todos los campos
    validarNombre();
    validarPrecio();
    
    if (!nombreValido) {
        alert('Por favor ingrese un nombre válido para el producto (3-100 caracteres).');
        document.getElementById('nombre').focus();
        return false;
    }
    
    if (!proveedorValido) {
        alert('Por favor seleccione un proveedor.');
        document.getElementById('id_proveedor').focus();
        return false;
    }
    
    if (!unidadValido) {
        alert('Por favor seleccione una unidad de medida.');
        document.getElementById('id_unidad_medida').focus();
        return false;
    }
    
    if (!precioValido) {
        alert('Por favor ingrese un precio unitario válido (mayor a 0).');
        document.getElementById('precio_unitario').focus();
        return false;
    }
    
    if (!nombreUnico) {
        alert('Por favor verifique que el nombre del producto sea único para este proveedor.');
        document.getElementById('nombre').focus();
        return false;
    }
    
    console.log('Formulario validado correctamente');
    return true;
}

function registrarProductoProveedor() {
    console.log('Iniciando registro de producto...');
    
    if (!validarFormularioCompleto()) {
        return;
    }
    
    const btnRegistrar = document.getElementById('btnRegistrar');
    const originalText = btnRegistrar.innerHTML;
    
    // Mostrar loading
    btnRegistrar.innerHTML = '<span class="loading-spinner"></span> Registrando...';
    btnRegistrar.disabled = true;
    
    // Obtener datos del formulario
    const formData = new FormData(document.getElementById('formRegistrarMateriaPrima'));
    const datos = Object.fromEntries(formData);
    
    console.log('Datos del formulario:', datos);
    
    // Preparar datos para enviar
    const datosEnviar = {
        nombre_producto: datos.nombre,
        descripcion: datos.descripcion,
        id_proveedor: parseInt(datos.id_proveedor),
        id_unidad_medida: parseInt(datos.id_unidad_medida),
        precio_unitario: parseFloat(datos.precio_unitario),
        creado_por: 'ADMIN', // Esto debería venir de la sesión
        id_usuario: 1 // Esto debería venir de la sesión
    };
    
    console.log('Datos a enviar:', datosEnviar);
    
    // Enviar petición
    fetch('/sistema/public/index.php?route=compras&caso=registrarProductoProveedor', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(datosEnviar)
    })
    .then(response => {
        console.log('Respuesta HTTP:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Respuesta del servidor:', data);
        
        if (data.status === 201) {
            // Registro exitoso
            alert(data.message);
            window.location.href = '/sistema/public/gestion-productos-proveedor';
        } else {
            // Error
            alert(data.message || 'Error al registrar el producto');
            btnRegistrar.innerHTML = originalText;
            btnRegistrar.disabled = false;
            verificarBoton();
        }
    })
    .catch(error => {
        console.error('Error en fetch:', error);
        alert('Error de conexión. Intente nuevamente.');
        btnRegistrar.innerHTML = originalText;
        btnRegistrar.disabled = false;
        verificarBoton();
    });
}

function cancelarRegistro() {
    if (confirm('¿Está seguro que desea cancelar el registro? Los datos no guardados se perderán.')) {
        window.location.href = '/sistema/public/gestion-productos-proveedor';
    }
}
</script>
</body>
</html>