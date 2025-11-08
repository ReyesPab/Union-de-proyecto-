// Función para cargar las solicitudes pendientes
async function cargarSolicitudesPendientes() {
    try {
        const response = await fetch('/sistema/public/index.php?route=solicitudes&caso=obtener-pendientes');
        const result = await response.json();
        
        if (result.status === '200') {
            const solicitudes = result.data.solicitudes;
            const container = document.getElementById('solicitudesPendientes');
            
            if (solicitudes.length === 0) {
                container.innerHTML = '<div class="alert alert-info">No hay solicitudes pendientes</div>';
                return;
            }
            
            let html = '<div class="table-responsive"><table class="table table-hover">';
            html += `
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Área Solicitada</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
            `;
            
            solicitudes.forEach(solicitud => {
                html += `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="ms-2">
                                    <h6 class="mb-0">${solicitud.NOMBRE_USUARIO}</h6>
                                    <small class="text-muted">${solicitud.USUARIO}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-info">${solicitud.AREA_SOLICITADA}</span></td>
                        <td>${new Date(solicitud.FECHA_SOLICITUD).toLocaleString()}</td>
                        <td>
                            <button class="btn btn-success btn-sm" onclick="procesarSolicitud(${solicitud.ID_SOLICITUD}, 'APROBADA')">
                                <i class="bi bi-check-lg"></i> Aprobar
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="procesarSolicitud(${solicitud.ID_SOLICITUD}, 'DENEGADA')">
                                <i class="bi bi-x-lg"></i> Denegar
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            container.innerHTML = html;
        } else {
            console.error('Error al cargar solicitudes:', result);
            document.getElementById('solicitudesPendientes').innerHTML = 
                '<div class="alert alert-danger">Error al cargar solicitudes</div>';
        }
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('solicitudesPendientes').innerHTML = 
            '<div class="alert alert-danger">Error de conexión</div>';
    }
}

// Función para procesar una solicitud
async function procesarSolicitud(solicitudId, estado) {
    try {
        const response = await fetch('/sistema/public/index.php?route=solicitudes&caso=procesar-solicitud', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                solicitud_id: solicitudId,
                estado: estado,
                procesado_por: sessionStorage.getItem('user_id')
            })
        });
        
        const result = await response.json();
        
        if (result.status === '200') {
            Swal.fire({
                title: '¡Éxito!',
                text: 'Solicitud procesada correctamente',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            });
            
            // Recargar solicitudes
            cargarSolicitudesPendientes();
        } else {
            Swal.fire({
                title: 'Error',
                text: result.message || 'Error al procesar la solicitud',
                icon: 'error',
                confirmButtonText: 'Aceptar'
            });
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error',
            text: 'Error de conexión',
            icon: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

// Cargar solicitudes cuando se carga la página
document.addEventListener('DOMContentLoaded', () => {
    if (sessionStorage.getItem('role_id') === '1') { // Solo para administradores
        cargarSolicitudesPendientes();
        // Actualizar cada 30 segundos
        setInterval(cargarSolicitudesPendientes, 30000);
    }
});