<?php require_once 'partials/header.php'; ?>

<main id="main" class="py-4">
    <div class="container">
        <h3>Producción</h3>
        <div class="card">
            <div class="card-body">
                <p>Formulario de producción (pendiente de implementación completa).</p>
                <form id="formProduccion">
                    <div class="mb-3">
                        <label for="productoP" class="form-label">Producto</label>
                        <input type="text" id="productoP" class="form-control" placeholder="Nombre del producto" />
                    </div>
                    <div class="mb-3">
                        <label for="cantidadP" class="form-label">Cantidad</label>
                        <input type="number" id="cantidadP" class="form-control" min="1" value="1" />
                    </div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary">Registrar producción</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once 'partials/footer.php'; ?>
