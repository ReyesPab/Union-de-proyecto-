<?php require_once 'partials/header.php'; ?>

<main id="main" class="py-4">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title"></h3>
                <p></p>

                <div class="text-center">
                    <h4 class="mb-4">Seleccione el área a la que desea acceder</h4>
                    
                    <div class="row justify-content-center gap-3">
                        <div class="col-md-4">
                            <button type="button" class="btn btn-primary btn-lg w-100 p-4" onclick="solicitarAcceso('VENTAS')">
                                <i class="bi bi-cart-check fs-2"></i>
                                <div class="mt-2">Ventas</div>
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-outline-secondary btn-lg w-100 p-4" onclick="solicitarAcceso('PRODUCCION')">
                                <i class="bi bi-gear fs-2"></i>
                                <div class="mt-2">Producción</div>
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-outline-secondary btn-lg w-100 p-4" onclick="solicitarAcceso('BODEGA')">
                                <i class="bi bi-box-seam fs-2"></i>
                                <div class="mt-2">Bodega</div>
                            </button>
                        </div>
                    </div>

                    <div id="mensajeEspera" class="alert alert-info mt-4 d-none">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <span class="ms-2">Enviando solicitud de acceso, por favor espere...</span>
                    </div>
                </div>

                <script>
                async function solicitarAcceso(area) {
                    try {
                        const btnVentas = document.querySelector('button[onclick="solicitarAcceso(\'VENTAS\')"]');
                        const mensajeEspera = document.getElementById('mensajeEspera');
                        
                        // Deshabilitar botón y mostrar mensaje de espera
                        btnVentas.disabled = true;
                        mensajeEspera.classList.remove('d-none');

                        const response = await fetch('/sistema/public/index.php?route=solicitudes&caso=solicitar-acceso', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                area: area,
                                user_id: sessionStorage.getItem('user_id'),
                                user_name: sessionStorage.getItem('user_name')
                            })
                        });

                        const result = await response.json();

                        if (result.status === '200') {
                            showAlert('Solicitud enviada correctamente. Espere la autorización del administrador.', 'success');
                            // Iniciar polling para estado de la solicitud si se devolvió id_solicitud
                            const id = result.data?.id_solicitud || null;
                            if (id) {
                                await pollEstadoSolicitud(id, area);
                            }
                        } else {
                            showAlert(result.message || 'Error al enviar la solicitud', 'error');
                            btnVentas.disabled = false;
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        showAlert('Error de conexión', 'error');
                        btnVentas.disabled = false;
                    } finally {
                        mensajeEspera.classList.add('d-none');
                    }
                }

                    // Polling para estado de solicitud
                    async function pollEstadoSolicitud(idSolicitud, area) {
                        const interval = 3000; // cada 3s
                        const maxAttempts = 120; // hasta 6 minutos
                        let attempts = 0;

                        return new Promise((resolve, reject) => {
                            const timer = setInterval(async () => {
                                attempts++;
                                try {
                                    const res = await fetch(`/sistema/public/index.php?route=solicitudes&caso=estado-solicitud&id=${idSolicitud}`);
                                    const j = await res.json();
                                    if (j.status === '200' && j.data && j.data.solicitud) {
                                        const estado = j.data.solicitud.ESTADO_SOLICITUD;
                                        console.log('Estado solicitud:', estado);
                                        if (estado === 'APROBADA') {
                                            clearInterval(timer);
                                            // Redirigir según area
                                            if (area === 'VENTAS') window.location.href = '/sistema/public/ventas';
                                            else if (area === 'PRODUCCION') window.location.href = '/sistema/public/produccion';
                                            else if (area === 'BODEGA') window.location.href = '/sistema/public/bodega';
                                            resolve(true);
                                        } else if (estado === 'DENEGADA') {
                                            clearInterval(timer);
                                            showAlert('Acceso denegado por el administrador. Serás redirigido al login.', 'error');
                                            setTimeout(() => { window.location.href = '/sistema/public/index.php?route=login'; }, 2000);
                                            resolve(false);
                                        }
                                    }
                                } catch (err) {
                                    console.error('Error polling estado:', err);
                                }

                                if (attempts >= maxAttempts) {
                                    clearInterval(timer);
                                    showAlert('Tiempo de espera agotado. Intente de nuevo más tarde.', 'error');
                                    resolve(false);
                                }
                            }, interval);
                        });
                    }

                // Función para mostrar alertas
                function showAlert(message, type) {
                    Swal.fire({
                        title: type === 'success' ? '¡Éxito!' : 'Error',
                        text: message,
                        icon: type,
                        confirmButtonText: 'Aceptar'
                    });
                }
                </script>
            </div>
        </div>
    </div>
</main>

<?php require_once 'partials/footer.php'; ?>

<!-- No hay formulario clásico en esta vista; la selección se maneja con los botones -->
