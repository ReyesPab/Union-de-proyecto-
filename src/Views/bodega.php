<?php require_once 'partials/header.php'; ?>

<main id="main" class="py-4">
    <div class="container">
        <h3>Bodega</h3>
        <div class="card">
            <div class="card-body">
                <p>Formulario de bodega (pendiente de implementación completa).</p>
                <form id="formBodega">
                    <div class="mb-3">
                        <label for="accion" class="form-label">Acción</label>
                        <select id="accion" class="form-select">
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea id="descripcion" class="form-control"></textarea>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary">Registrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once 'partials/footer.php'; ?>
