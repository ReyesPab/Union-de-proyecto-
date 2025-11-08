class RestaurarManager {
    constructor() {
        this.baseUrl = '/sistema/public/index.php?route=backup';
        this.backupSeleccionado = null;
        this.init();
    }

    async init() {
        await this.cargarUltimosBackups();
    }

    async cargarUltimosBackups() {
        try {
            console.log('🔄 Cargando últimos backups para restauración...');
            
            const url = `${this.baseUrl}&caso=obtener-ultimos-backups`;
            const response = await fetch(url);
            
            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }
            
            const result = await response.json();
            console.log('📥 Respuesta obtener-ultimos-backups:', result);

            if (result.status === '200') {
                const backups = result.data?.backups || result.data || [];
                console.log(`✅ ${backups.length} backups cargados para restauración`);
                this.mostrarBackups(backups);
            } else {
                this.mostrarError('Error al cargar backups: ' + (result.message || 'Error desconocido'));
            }
        } catch (error) {
            console.error('❌ Error cargando backups:', error);
            this.mostrarError('Error de conexión: ' + error.message);
            
            // Mostrar datos de ejemplo para debugging
            this.mostrarBackups([]);
        }
    }

    mostrarBackups(backups) {
        const tbody = document.getElementById('tbodyBackupsRestaurar');
        if (!tbody) {
            console.error('❌ No se encontró tbodyBackupsRestaurar');
            return;
        }

        tbody.innerHTML = '';

        if (!backups || backups.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-inbox"></i><br>
                        No hay backups ejecutados disponibles para restaurar
                        <br><small class="text-warning">Los backups deben estar en estado "EJECUTADO"</small>
                    </td>
                </tr>
            `;
            return;
        }

        backups.forEach(backup => {
            const fila = document.createElement('tr');
            const tipo = backup.TIPO_RESPALDO || backup.tipo;
            const estado = backup.ESTADO || backup.estado;
            
            // Solo mostrar backups ejecutados
            if (estado !== 'EJECUTADO') {
                return;
            }
            
            fila.innerHTML = `
                <td>
                    <input type="radio" name="backupSeleccionado" value="${backup.ID_BACKUP || backup.id}" 
                           onchange="restaurarManager.seleccionarBackup(${backup.ID_BACKUP || backup.id}, '${backup.NOMBRE_ARCHIVO || backup.nombre_archivo}')">
                </td>
                <td>${backup.NOMBRE_ARCHIVO || backup.nombre_archivo}</td>
                <td>${this.formatearFecha(backup.FECHA_BACKUP || backup.fecha)}</td>
                <td>
                    <span class="badge ${tipo === 'MANUAL' ? 'bg-primary' : 'bg-success'}">
                        ${tipo}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-info" onclick="descargarBackup(${backup.ID_BACKUP || backup.id})" title="Descargar">
                        <i class="bi bi-download"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="verDetallesBackupRestaurar(${backup.ID_BACKUP || backup.id})" title="Ver detalles">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(fila);
        });
    }

    seleccionarBackup(idBackup, nombreArchivo) {
        this.backupSeleccionado = { 
            id: idBackup, 
            nombre: nombreArchivo 
        };
        
        const btnRestaurar = document.getElementById('btnRestaurar');
        if (btnRestaurar) {
            btnRestaurar.disabled = false;
            console.log(`✅ Backup seleccionado: ${nombreArchivo} (ID: ${idBackup})`);
        }
    }

    async confirmarRestauracion() {
        if (!this.backupSeleccionado) {
            this.mostrarError('Selecciona un backup primero');
            return;
        }

        // Verificar que el backup esté ejecutado
        try {
            const url = `${this.baseUrl}&caso=obtener-backup-por-id&id=${this.backupSeleccionado.id}`;
            const response = await fetch(url);
            const result = await response.json();
            
            if (result.status === '200') {
                const backup = result.data;
                if (backup.ESTADO !== 'EJECUTADO') {
                    this.mostrarError('Solo se pueden restaurar backups ejecutados');
                    return;
                }
            }
        } catch (error) {
            console.error('Error verificando backup:', error);
        }

        document.getElementById('nombreBackupSeleccionado').textContent = this.backupSeleccionado.nombre;
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmarRestauracion'));
        modal.show();
    }

    async ejecutarRestauracion() {
        if (!this.backupSeleccionado) {
            this.mostrarError('No hay backup seleccionado');
            return;
        }

        try {
            console.log(`🔄 Iniciando restauración del backup: ${this.backupSeleccionado.id}`);
            
            const url = `${this.baseUrl}&caso=restaurar-backup`;
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id_backup: this.backupSeleccionado.id
                })
            });

            const result = await response.json();
            console.log('📥 Resultado restauración:', result);

            if (result.status === '200') {
                this.mostrarExito(`
                    <h5>✅ Restauración Exitosa</h5>
                    <p>Base de datos restaurada desde:</p>
                    <p><strong>${result.data.backup_restaurado}</strong></p>
                    <p>Fecha del backup: ${result.data.fecha_backup}</p>
                    <button class="btn btn-primary mt-3" onclick="location.reload()">
                        <i class="bi bi-arrow-clockwise"></i> Recargar Página
                    </button>
                `);
                
                // Cerrar modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalConfirmarRestauracion'));
                if (modal) modal.hide();
                
            } else {
                this.mostrarError(result.message || 'Error al restaurar la base de datos');
            }
        } catch (error) {
            console.error('❌ Error en restauración:', error);
            this.mostrarError('Error de conexión: ' + error.message);
        }
    }

    formatearFecha(fechaString) {
        if (!fechaString) return 'N/A';
        try {
            const fecha = new Date(fechaString);
            return fecha.toLocaleString('es-ES');
        } catch (e) {
            return fechaString;
        }
    }

    mostrarExito(mensaje) {
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            html: mensaje,
            confirmButtonText: 'Aceptar'
        });
    }

    mostrarError(mensaje) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: mensaje,
            confirmButtonText: 'Entendido'
        });
    }
}

// Funciones globales
let restaurarManager;

function confirmarRestauracion() {
    if (restaurarManager) {
        restaurarManager.confirmarRestauracion();
    }
}

function ejecutarRestauracion() {
    if (restaurarManager) {
        restaurarManager.ejecutarRestauracion();
    }
}

async function descargarBackup(idBackup) {
    try {
        const url = `/sistema/public/index.php?route=backup&caso=descargar-backup&id=${idBackup}`;
        window.open(url, '_blank');
    } catch (error) {
        console.error('Error al descargar:', error);
        Swal.fire('Error', 'Error al descargar el backup', 'error');
    }
}

function verDetallesBackupRestaurar(idBackup) {
    if (restaurarManager) {
        Swal.fire({
            title: 'Detalles del Backup',
            html: `
                <div class="text-start">
                    <p><strong>ID:</strong> ${idBackup}</p>
                    <p>Obteniendo información del backup...</p>
                </div>
            `,
            icon: 'info',
            showConfirmButton: true
        });
    }
}

function subirBackup() {
    Swal.fire({
        icon: 'info',
        title: 'Función en desarrollo',
        text: 'La función de subir backup estará disponible próximamente',
        confirmButtonText: 'Entendido'
    });
}

// Inicialización
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Inicializando RestaurarManager...');
    restaurarManager = new RestaurarManager();
});