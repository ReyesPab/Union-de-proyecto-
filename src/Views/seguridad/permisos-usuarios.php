<?php
use App\config\SessionHelper;
use App\models\userModel;

SessionHelper::startSession();

$idUsuario = SessionHelper::getUserId();

// Obtener datos del perfil usando el nuevo método
$perfilData = null;
if ($idUsuario) {
    $result = userModel::obtenerPerfilUsuarioDirecto($idUsuario);
    if ($result['success']) {
        $perfilData = $result['data'];
    }
}

// Si no se pudieron obtener los datos, usar valores por defecto
if (!$perfilData) {
    $perfilData = [
        'ID_USUARIO' => $idUsuario,
        'USUARIO' => $_SESSION['user_usuario'] ?? 'N/A',
        'NOMBRE_USUARIO' => $_SESSION['user_name'] ?? 'Invitado',
        'CORREO_ELECTRONICO' => $_SESSION['user_email'] ?? 'No especificado',
        'ROL' => $_SESSION['user_rol'] ?? 'Sin rol',
        'ESTADO_USUARIO' => $_SESSION['user_estado'] ?? 'Desconocido',
        'FECHA_CREACION' => $_SESSION['user_fecha_creacion'] ?? date('Y-m-d H:i:s'),
        'FECHA_ULTIMA_CONEXION' => $_SESSION['user_ultima_conexion'] ?? date('Y-m-d H:i:s'),
        'FOTO_PERFIL' => $_SESSION['user_foto'] ?? 'perfil.jpg',
        'ID_ROL' => $_SESSION['user_rol_id'] ?? 0
    ];
}

// Definir variables compatibles con el código existente
$id_usuario = $perfilData['ID_USUARIO'];
$nombre_usuario = $perfilData['NOMBRE_USUARIO'];
$usuario = $perfilData['USUARIO'];
$id_rol = $perfilData['ID_ROL'];
$rol_nombre = $perfilData['ROL'];

// Preparar datos para mostrar (escapar para seguridad)
$nombre = htmlspecialchars($nombre_usuario, ENT_QUOTES, 'UTF-8');
$rol = htmlspecialchars($rol_nombre, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($perfilData['CORREO_ELECTRONICO'], ENT_QUOTES, 'UTF-8');
$usuario_login = htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8');
$estado = htmlspecialchars($perfilData['ESTADO_USUARIO'], ENT_QUOTES, 'UTF-8');
$fechaCreacion = date('d/m/Y', strtotime($perfilData['FECHA_CREACION']));
$fechaUltimaConexion = $perfilData['FECHA_ULTIMA_CONEXION'] ? 
    date('d/m/Y H:i', strtotime($perfilData['FECHA_ULTIMA_CONEXION'])) : 'Nunca';

// Foto de perfil
$fotoPerfil = $perfilData['FOTO_PERFIL'];
$rutaFoto = "/sistema/public/uploads/profiles/" . $fotoPerfil;
$rutaDefault = "/sistema/src/Views/assets/img/perfil.jpg";
$rutaFinal = file_exists($_SERVER['DOCUMENT_ROOT'] . $rutaFoto) ? $rutaFoto : $rutaDefault;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Permisos - Sistema Rosquilleria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background-color: #f8f9fa;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
        }
        .main-content {
            margin-left: 280px;
            padding: 20px;
        }
        .permiso-checkbox {
            transform: scale(1.2);
        }
        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }
        .nav-tabs .nav-link.active {
            font-weight: bold;
            border-bottom: 3px solid #0d6efd;
        }
        .card-header {
            font-weight: bold;
        }
        .nav-link {
            color: #495057;
        }
        .nav-link:hover {
            color: #0d6efd;
        }
        .nav-link.active {
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-shield-alt"></i> Sistema de Seguridad
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> <?= htmlspecialchars($nombre_usuario) ?>
                    <small class="d-block text-muted">Administrador</small>
                </span>
                <a class="btn btn-outline-light btn-sm" href="/dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar d-md-block">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#permisos-tab" data-bs-toggle="tab">
                                <i class="fas fa-key"></i> Gestión de Permisos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#parametros-seguridad-tab" data-bs-toggle="tab">
                                <i class="fas fa-cog"></i> Parámetros de Seguridad
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#parametros-sistema-tab" data-bs-toggle="tab">
                                <i class="fas fa-sliders-h"></i> Parámetros del Sistema
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Información del Usuario:</strong> 
                    ID: <?= $id_usuario ?> | 
                    Usuario: <?= $usuario ?> | 
                    Rol: Administrador (ID: <?= $id_rol ?>)
                </div>

                <div class="tab-content">
                    <!-- Pestaña de Gestión de Permisos -->
                    <div class="tab-pane fade show active" id="permisos-tab">
                        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                            <h1 class="h2">
                                <i class="fas fa-key"></i> Gestión de Permisos
                            </h1>
                            <div class="btn-toolbar mb-2 mb-md-0">
                                <button class="btn btn-sm btn-outline-secondary" onclick="recargarPagina()">
                                    <i class="fas fa-sync-alt"></i> Recargar
                                </button>
                                <button class="btn btn-sm btn-outline-info ms-2" onclick="debugSession()">
                                    <i class="fas fa-bug"></i> Debug
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-users-cog"></i> Seleccionar Rol
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <select id="selectRol" class="form-select">
                                            <option value="">Seleccione un rol</option>
                                        </select>
                                        <div class="mt-3">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle"></i> Seleccione un rol para gestionar sus permisos
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Información del Rol Seleccionado -->
                                <div class="card mt-3 d-none" id="infoRolCard">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-info-circle"></i> Información del Rol
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <p id="infoRolNombre" class="mb-1"><strong>Rol:</strong> <span id="rolNombre"></span></p>
                                        <p id="infoRolDesc" class="mb-0"><strong>Descripción:</strong> <span id="rolDesc"></span></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-user-shield"></i> Permisos del Rol
                                            <span id="contadorPermisos" class="badge bg-light text-dark ms-2">0 permisos</span>
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="permisosContainer">
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-key fa-3x mb-3"></i>
                                                <p>Seleccione un rol para ver y gestionar sus permisos</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pestaña de Parámetros de Seguridad -->
                    <div class="tab-pane fade" id="parametros-seguridad-tab">
                        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                            <h1 class="h2">
                                <i class="fas fa-cog"></i> Parámetros de Seguridad
                            </h1>
                        </div>

                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-user-lock"></i> Configuración de Seguridad
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> 
                                    <strong>Información:</strong> Estos parámetros controlan el comportamiento de seguridad del sistema.
                                </div>
                                <div id="parametrosSeguridadContainer">
                                    <div class="text-center">
                                        <div class="spinner-border text-warning" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                        <p class="mt-2">Cargando parámetros de seguridad...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pestaña de Parámetros del Sistema -->
                    <div class="tab-pane fade" id="parametros-sistema-tab">
                        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                            <h1 class="h2">
                                <i class="fas fa-sliders-h"></i> Parámetros del Sistema
                            </h1>
                        </div>

                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-database"></i> Configuración del Sistema
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> 
                                    <strong>Información:</strong> Estos parámetros controlan el comportamiento general del sistema.
                                </div>
                                <div id="parametrosSistemaContainer">
                                    <div class="text-center">
                                        <div class="spinner-border text-info" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                        <p class="mt-2">Cargando parámetros del sistema...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variables globales
        let roles = [];
        let objetos = [];
        let rolSeleccionado = null;

        // Inicializar la página
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Inicializando módulo de permisos...');
            console.log('Usuario ID:', '<?= $id_usuario ?>');
            console.log('Rol ID:', '<?= $id_rol ?>');
            
            cargarRoles();
            cargarParametrosSeguridad();
            cargarParametrosSistema();
            
            // Activar pestañas de Bootstrap
            const triggerTabList = [].slice.call(document.querySelectorAll('a[data-bs-toggle="tab"]'));
            triggerTabList.forEach(function (triggerEl) {
                const tabTrigger = new bootstrap.Tab(triggerEl);
                triggerEl.addEventListener('click', function (event) {
                    event.preventDefault();
                    tabTrigger.show();
                });
            });
        });

        // Función para debug de sesión
        function debugSession() {
            console.log('Información de sesión:');
            console.log('- Usuario ID:', '<?= $id_usuario ?>');
            console.log('- Nombre:', '<?= $nombre_usuario ?>');
            console.log('- Usuario:', '<?= $usuario ?>');
            console.log('- Rol ID:', '<?= $id_rol ?>');
            
            alert('Información de sesión:\n' +
                  'Usuario ID: <?= $id_usuario ?>\n' +
                  'Nombre: <?= $nombre_usuario ?>\n' +
                  'Usuario: <?= $usuario ?>\n' +
                  'Rol ID: <?= $id_rol ?>');
        }

        // Función para recargar la página
        function recargarPagina() {
            location.reload();
        }

        // Cargar lista de roles
        async function cargarRoles() {
            try {
                console.log('Cargando roles...');
                const response = await fetch('/sistema/public/index.php?route=permisos&caso=obtenerRoles');
                
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('Respuesta de roles:', result);
                
                if (result.status === 200 && result.data) {
                    roles = result.data;
                    const selectRol = document.getElementById('selectRol');
                    
                    selectRol.innerHTML = '<option value="">Seleccione un rol</option>';
                    roles.forEach(rol => {
                        const option = document.createElement('option');
                        option.value = rol.ID_ROL;
                        option.textContent = `${rol.ROL} - ${rol.DESCRIPCION}`;
                        option.setAttribute('data-desc', rol.DESCRIPCION);
                        selectRol.appendChild(option);
                    });
                    
                    console.log(`Se cargaron ${roles.length} roles`);
                    
                    // Event listener para cambio de rol
                    selectRol.addEventListener('change', function() {
                        rolSeleccionado = this.value;
                        const selectedOption = this.options[this.selectedIndex];
                        
                        if (rolSeleccionado) {
                            // Mostrar información del rol
                            document.getElementById('infoRolCard').classList.remove('d-none');
                            document.getElementById('rolNombre').textContent = selectedOption.text.split(' - ')[0];
                            document.getElementById('rolDesc').textContent = selectedOption.getAttribute('data-desc');
                            
                            cargarPermisosRol(rolSeleccionado);
                        } else {
                            document.getElementById('infoRolCard').classList.add('d-none');
                            mostrarMensajeSinSeleccion();
                        }
                    });
                } else {
                    throw new Error(result.message || 'Error desconocido al cargar roles');
                }
            } catch (error) {
                console.error('Error al cargar roles:', error);
                mostrarError('Error al cargar la lista de roles: ' + error.message);
            }
        }

        // [El resto del código JavaScript permanece igual...]
        // Cargar permisos del rol seleccionado
        async function cargarPermisosRol(idRol) {
            try {
                mostrarCargandoPermisos();
                console.log(`Cargando permisos para rol: ${idRol}`);
                
                const response = await fetch(`/sistema/public/index.php?route=permisos&caso=obtenerPermisosRol&id_rol=${idRol}`);
                
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('Respuesta de permisos:', result);
                
                if (result.status === 200) {
                    const permisos = result.data;
                    mostrarPermisos(permisos);
                } else {
                    throw new Error(result.message || 'Error desconocido al cargar permisos');
                }
            } catch (error) {
                console.error('Error al cargar permisos:', error);
                mostrarError('Error al cargar los permisos del rol: ' + error.message);
            }
        }

        // Mostrar permisos en la tabla
        async function mostrarPermisos(permisos) {
            try {
                console.log('Mostrando permisos...');
                
                // Cargar objetos si no están cargados
                if (objetos.length === 0) {
                    console.log('Cargando objetos del sistema...');
                    const response = await fetch('/sistema/public/index.php?route=permisos&caso=obtenerObjetos');
                    
                    if (!response.ok) {
                        throw new Error(`Error HTTP: ${response.status}`);
                    }
                    
                    const result = await response.json();
                    if (result.status === 200) {
                        objetos = result.data;
                        console.log(`Se cargaron ${objetos.length} objetos`);
                    } else {
                        throw new Error(result.message || 'No se pudieron cargar los objetos');
                    }
                }

                const container = document.getElementById('permisosContainer');
                let html = `
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Objeto/Pantalla</th>
                                    <th class="text-center">Consultar</th>
                                    <th class="text-center">Crear</th>
                                    <th class="text-center">Editar</th>
                                    <th class="text-center">Eliminar</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                let totalPermisos = 0;

                objetos.forEach(objeto => {
                    const permiso = permisos.find(p => p.ID_OBJETO == objeto.ID_OBJETO);
                    const tienePermiso = permiso ? 
                        (permiso.PERMISO_CONSULTAR || permiso.PERMISO_CREACION || permiso.PERMISO_ACTUALIZACION || permiso.PERMISO_ELIMINACION) : 
                        false;
                    
                    if (tienePermiso) totalPermisos++;

                    html += `
                        <tr>
                            <td>
                                <strong>${objeto.OBJETO}</strong><br>
                                <small class="text-muted">${objeto.DESCRIPCION || 'Sin descripción'}</small>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input permiso-checkbox" 
                                    data-objeto="${objeto.ID_OBJETO}" data-tipo="consultar"
                                    ${permiso && permiso.PERMISO_CONSULTAR == 1 ? 'checked' : ''}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input permiso-checkbox" 
                                    data-objeto="${objeto.ID_OBJETO}" data-tipo="crear"
                                    ${permiso && permiso.PERMISO_CREACION == 1 ? 'checked' : ''}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input permiso-checkbox" 
                                    data-objeto="${objeto.ID_OBJETO}" data-tipo="actualizar"
                                    ${permiso && permiso.PERMISO_ACTUALIZACION == 1 ? 'checked' : ''}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input permiso-checkbox" 
                                    data-objeto="${objeto.ID_OBJETO}" data-tipo="eliminar"
                                    ${permiso && permiso.PERMISO_ELIMINACION == 1 ? 'checked' : ''}>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary guardar-permiso" 
                                    data-objeto="${objeto.ID_OBJETO}">
                                    <i class="fas fa-save"></i> Guardar
                                </button>
                            </td>
                        </tr>
                    `;
                });

                html += `</tbody></table></div>`;
                container.innerHTML = html;

                // Actualizar contador
                document.getElementById('contadorPermisos').textContent = `${totalPermisos} permisos activos`;

                // Agregar event listeners a los botones de guardar
                document.querySelectorAll('.guardar-permiso').forEach(btn => {
                    btn.addEventListener('click', function() {
                        guardarPermiso(rolSeleccionado, this.dataset.objeto);
                    });
                });

                console.log('Tabla de permisos cargada correctamente');

            } catch (error) {
                console.error('Error al mostrar permisos:', error);
                mostrarError('Error al mostrar la tabla de permisos: ' + error.message);
            }
        }

        // Guardar permiso individual
        async function guardarPermiso(idRol, idObjeto) {
            const consultar = document.querySelector(`input[data-objeto="${idObjeto}"][data-tipo="consultar"]`).checked;
            const crear = document.querySelector(`input[data-objeto="${idObjeto}"][data-tipo="crear"]`).checked;
            const actualizar = document.querySelector(`input[data-objeto="${idObjeto}"][data-tipo="actualizar"]`).checked;
            const eliminar = document.querySelector(`input[data-objeto="${idObjeto}"][data-tipo="eliminar"]`).checked;

            try {
                console.log(`Guardando permiso para rol ${idRol}, objeto ${idObjeto}`);
                
                const response = await fetch('/sistema/public/index.php?route=permisos&caso=gestionarPermiso', {
    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id_rol: idRol,
                        id_objeto: idObjeto,
                        permiso_creacion: crear ? 1 : 0,
                        permiso_eliminacion: eliminar ? 1 : 0,
                        permiso_actualizacion: actualizar ? 1 : 0,
                        permiso_consultar: consultar ? 1 : 0,
                        usuario_accion: '<?= $usuario ?>'
                    })
                });

                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }

                const result = await response.json();

                if (result.status === 200) {
                    mostrarAlerta('success', 'Permisos guardados correctamente');
                    // Recargar permisos para reflejar cambios
                    cargarPermisosRol(idRol);
                } else {
                    mostrarAlerta('error', 'Error al guardar permisos: ' + result.message);
                }
            } catch (error) {
                console.error('Error al guardar permiso:', error);
                mostrarAlerta('error', 'Error al guardar permisos: ' + error.message);
            }
        }

        // Cargar parámetros de seguridad
        async function cargarParametrosSeguridad() {
            try {
                console.log('Cargando parámetros de seguridad...');
                const response = await fetch('/sistema/public/index.php?route=permisos&caso=obtenerParametrosGenerales');
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('Respuesta parámetros seguridad:', result);
                
                if (result.status === 200) {
                    mostrarParametrosSeguridad(result.data);
                } else {
                    throw new Error(result.message || 'Error desconocido al cargar parámetros de seguridad');
                }
            } catch (error) {
                console.error('Error al cargar parámetros de seguridad:', error);
                mostrarErrorParametros('Error al cargar parámetros de seguridad: ' + error.message);
            }
        }

        // Mostrar parámetros de seguridad
        function mostrarParametrosSeguridad(parametros) {
            const container = document.getElementById('parametrosSeguridadContainer');
            
            if (!parametros || parametros.length === 0) {
                container.innerHTML = '<div class="alert alert-warning">No hay parámetros de seguridad configurados</div>';
                return;
            }
            
            let html = `
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Parámetro</th>
                                <th>Descripción</th>
                                <th>Valor Actual</th>
                                <th>Nuevo Valor</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            parametros.forEach(parametro => {
                html += `
                    <tr>
                        <td><strong>${parametro.PARAMETRO}</strong></td>
                        <td>${parametro.DESCRIPCION || 'Sin descripción'}</td>
                        <td><span class="badge bg-secondary">${parametro.VALOR}</span></td>
                        <td>
                            <input type="text" class="form-control form-control-sm" 
                                id="param_${parametro.ID_PARAMETRO}" 
                                value="${parametro.VALOR}">
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning actualizar-parametro" 
                                data-id="${parametro.ID_PARAMETRO}">
                                <i class="fas fa-sync-alt"></i> Actualizar
                            </button>
                        </td>
                    </tr>
                `;
            });

            html += `</tbody></table></div>`;
            container.innerHTML = html;

            // Agregar event listeners a los botones de actualizar
            document.querySelectorAll('.actualizar-parametro').forEach(btn => {
                btn.addEventListener('click', function() {
                    actualizarParametroSeguridad(this.dataset.id);
                });
            });
        }

        // Actualizar parámetro de seguridad
        async function actualizarParametroSeguridad(idParametro) {
            const nuevoValor = document.getElementById(`param_${idParametro}`).value;
            
            if (!nuevoValor) {
                mostrarAlerta('warning', 'Por favor ingrese un valor');
                return;
            }

            try {
                const response = await fetch('/sistema/public/index.php?route=permisos&caso=actualizarParametroSeguridad', {

                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id_parametro: idParametro,
                        valor: nuevoValor,
                        modificado_por: '<?= $usuario ?>'
                    })
                });

                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }

                const result = await response.json();

                if (result.status === 200) {
                    mostrarAlerta('success', 'Parámetro actualizado correctamente');
                    cargarParametrosSeguridad(); // Recargar para mostrar valores actualizados
                } else {
                    mostrarAlerta('error', 'Error al actualizar parámetro: ' + result.message);
                }
            } catch (error) {
                console.error('Error al actualizar parámetro:', error);
                mostrarAlerta('error', 'Error al actualizar parámetro: ' + error.message);
            }
        }

        // Cargar parámetros del sistema
        async function cargarParametrosSistema() {
            try {
                console.log('Cargando parámetros del sistema...');
               const response = await fetch('/sistema/public/index.php?route=permisos&caso=obtenerParametrosGenerales');
                
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('Respuesta parámetros sistema:', result);
                
                if (result.status === 200) {
                    mostrarParametrosSistema(result.data);
                } else {
                    throw new Error(result.message || 'Error desconocido al cargar parámetros del sistema');
                }
            } catch (error) {
                console.error('Error al cargar parámetros del sistema:', error);
                mostrarErrorParametrosSistema('Error al cargar parámetros del sistema: ' + error.message);
            }
        }

        // Mostrar parámetros del sistema
        function mostrarParametrosSistema(parametros) {
            const container = document.getElementById('parametrosSistemaContainer');
            
            if (!parametros || parametros.length === 0) {
                container.innerHTML = '<div class="alert alert-warning">No hay parámetros del sistema configurados</div>';
                return;
            }
            
            let html = `
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Parámetro</th>
                                <th>Descripción</th>
                                <th>Valor Actual</th>
                                <th>Nuevo Valor</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            parametros.forEach(parametro => {
                html += `
                    <tr>
                        <td><strong>${parametro.PARAMETRO}</strong></td>
                        <td>${parametro.DESCRIPCION || 'Sin descripción'}</td>
                        <td><span class="badge bg-info">${parametro.VALOR}</span></td>
                        <td>
                            <input type="text" class="form-control form-control-sm" 
                                id="param_sistema_${parametro.ID_PARAMETRO}" 
                                value="${parametro.VALOR}">
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info actualizar-parametro-sistema" 
                                data-id="${parametro.ID_PARAMETRO}">
                                <i class="fas fa-sync-alt"></i> Actualizar
                            </button>
                        </td>
                    </tr>
                `;
            });

            html += `</tbody></table></div>`;
            container.innerHTML = html;

            // Agregar event listeners a los botones de actualizar
            document.querySelectorAll('.actualizar-parametro-sistema').forEach(btn => {
                btn.addEventListener('click', function() {
                    actualizarParametroSistema(this.dataset.id);
                });
            });
        }

        // Actualizar parámetro del sistema
        async function actualizarParametroSistema(idParametro) {
            const nuevoValor = document.getElementById(`param_sistema_${idParametro}`).value;
            
            if (!nuevoValor) {
                mostrarAlerta('warning', 'Por favor ingrese un valor');
                return;
            }

            try {
                const response = await fetch('/sistema/public/index.php?route=permisos&caso=actualizarParametroSeguridad', {
    method: 'POST',
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id_parametro: idParametro,
                        valor: nuevoValor,
                        modificado_por: '<?= $usuario ?>'
                    })
                });

                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }

                const result = await response.json();

                if (result.status === 200) {
                    mostrarAlerta('success', 'Parámetro actualizado correctamente');
                    cargarParametrosSistema(); // Recargar para mostrar valores actualizados
                } else {
                    mostrarAlerta('error', 'Error al actualizar parámetro: ' + result.message);
                }
            } catch (error) {
                console.error('Error al actualizar parámetro:', error);
                mostrarAlerta('error', 'Error al actualizar parámetro: ' + error.message);
            }
        }

        // Funciones auxiliares
        function mostrarCargandoPermisos() {
            const container = document.getElementById('permisosContainer');
            container.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando permisos...</p>
                </div>
            `;
        }

        function mostrarMensajeSinSeleccion() {
            const container = document.getElementById('permisosContainer');
            container.innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="fas fa-key fa-3x mb-3"></i>
                    <p>Seleccione un rol para ver y gestionar sus permisos</p>
                </div>
            `;
            document.getElementById('contadorPermisos').textContent = '0 permisos';
        }

        function mostrarError(mensaje) {
            const container = document.getElementById('permisosContainer');
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Error:</strong> ${mensaje}
                    <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="recargarPagina()">
                        <i class="fas fa-sync-alt"></i> Reintentar
                    </button>
                </div>
            `;
        }

        function mostrarErrorParametros(mensaje) {
            const container = document.getElementById('parametrosSeguridadContainer');
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Error:</strong> ${mensaje}
                </div>
            `;
        }

        function mostrarErrorParametrosSistema(mensaje) {
            const container = document.getElementById('parametrosSistemaContainer');
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Error:</strong> ${mensaje}
                </div>
            `;
        }

        function mostrarAlerta(tipo, mensaje) {
            const alertClass = tipo === 'success' ? 'alert-success' : 
                             tipo === 'warning' ? 'alert-warning' : 'alert-danger';
            const icon = tipo === 'success' ? 'fa-check-circle' : 
                        tipo === 'warning' ? 'fa-exclamation-triangle' : 'fa-times-circle';
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert ${alertClass} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                <i class="fas ${icon}"></i> ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.querySelector('.main-content').insertBefore(alertDiv, document.querySelector('.main-content').firstChild);
            
            // Auto-remover después de 5 segundos
            setTimeout(() => {
                if (alertDiv.parentElement) {
                    alertDiv.remove();
                }
            }, 5000);
        }
    </script>
</body>
</html>