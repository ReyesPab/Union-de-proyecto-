<?php require_once 'partials/header.php'; ?>

<main id="main" class="py-4">
    <div class="container">
        <h3>Ventas</h3>
        <div class="mb-3">
            <!-- Categorías -->
            <div class="btn-group" role="group" aria-label="Categorias" id="categoriaButtons">
                <button type="button" class="btn btn-outline-primary active" data-cat="MAIZ" onclick="filtrarCategoria('MAIZ')">Productos de Maíz</button>
                <button type="button" class="btn btn-outline-primary" data-cat="BEBIDAS" onclick="filtrarCategoria('BEBIDAS')">Bebidas</button>
                <button type="button" class="btn btn-outline-primary" data-cat="GOLOSINAS" onclick="filtrarCategoria('GOLOSINAS')">Golosinas</button>
                <button type="button" class="btn btn-outline-primary" data-cat="ESPECIALES" onclick="filtrarCategoria('ESPECIALES')">Productos Especiales</button>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div id="listaProductos" class="row gy-3">
                    <div class="col-12 text-center text-muted">Cargando productos...</div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'partials/footer.php'; ?>

<script>
let productosTodos = [];
let categoriaActiva = 'MAIZ';

async function cargarProductos() {
    try {
        const res = await fetch('/sistema/public/index.php?route=inventario&caso=listarProductos');
        const data = await res.json();
        const cont = document.getElementById('listaProductos');
        productosTodos = [];

        if (data.status === 200 || data.status === '200') {
            // data.data may be an array of products
            const arr = Array.isArray(data.data) ? data.data : (data.data.productos || []);
            productosTodos = arr;
            renderProductos();
        } else {
            cont.innerHTML = '<div class="col-12 alert alert-warning">No hay productos disponibles</div>';
        }
    } catch (error) {
        console.error('Error cargando productos', error);
        document.getElementById('listaProductos').innerHTML = '<div class="col-12 alert alert-danger">Error cargando productos</div>';
    }
}

function obtenerCategoria(producto) {
    // Intentar detectar categoría a partir de distintos campos
    const p = producto;
    const fields = [p.CATEGORIA, p.CATEGORIA_PRODUCTO, p.CAT, p.TIPO, p.TIPO_PRODUCTO, p.CLASIFICACION];
    for (const f of fields) {
        if (!f) continue;
        const val = String(f).toUpperCase();
        if (val.includes('MAIZ') || val.includes('MAÍZ')) return 'MAIZ';
        if (val.includes('BEB') || val.includes('BEBID')) return 'BEBIDAS';
        if (val.includes('GOLO') || val.includes('DULCE')) return 'GOLOSINAS';
        if (val.includes('ESPECIAL')) return 'ESPECIALES';
    }
    // Fallback: buscar palabras en el nombre
    const nombre = (p.NOMBRE || p.NOMBRE_PRODUCTO || p.nombre || '').toUpperCase();
    if (nombre.includes('MAIZ') || nombre.includes('TORTILLA') || nombre.includes('HARINA')) return 'MAIZ';
    if (nombre.includes('REFRES') || nombre.includes('JUGO') || nombre.includes('BEBIDA')) return 'BEBIDAS';
    if (nombre.includes('GOL') || nombre.includes('CHICLE') || nombre.includes('DULCE')) return 'GOLOSINAS';
    return 'ESPECIALES';
}

function renderProductos() {
    const cont = document.getElementById('listaProductos');
    const filtered = productosTodos.filter(p => obtenerCategoria(p) === categoriaActiva);
    if (filtered.length === 0) {
        cont.innerHTML = '<div class="col-12 alert alert-info">No hay productos para esta categoría</div>';
        return;
    }
    let html = '';
    filtered.forEach(p => {
        const id = p.ID_PRODUCTO || p.id_producto || p.ID || p.id;
        const nombre = p.NOMBRE || p.NOMBRE_PRODUCTO || p.nombre || 'Producto';
        const precio = Number(p.PRECIO_VENTA || p.PRECIO || p.precio || 0).toFixed(2);
        const stock = p.STOCK ?? p.CANTIDAD ?? p.cantidad ?? 'N/A';
        html += `
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h6>${nombre}</h6>
                        <p class="mb-1">Precio: <strong>$${precio}</strong></p>
                        <p class="mb-2 small text-muted">Stock: ${stock}</p>
                        <div class="mt-auto">
                            <div class="input-group mb-2">
                                <input type="number" min="1" value="1" class="form-control cantidad-input" data-id="${id}" />
                                <button class="btn btn-primary btn-add" data-id="${id}" data-precio="${precio}">Agregar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    cont.innerHTML = html;

    // Attach events
    document.querySelectorAll('.btn-add').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            const id = btn.dataset.id;
            const precio = Number(btn.dataset.precio || 0);
            const input = document.querySelector(`.cantidad-input[data-id="${id}"]`);
            const cantidad = Number(input.value) || 1;
            await procesarVentaSingle(id, cantidad, precio);
        });
    });
}

function filtrarCategoria(cat) {
    categoriaActiva = cat;
    document.querySelectorAll('#categoriaButtons button').forEach(b => b.classList.remove('active'));
    document.querySelectorAll(`#categoriaButtons button[data-cat="${cat}"]`).forEach(b => b.classList.add('active'));
    renderProductos();
}

async function procesarVentaSingle(id_producto, cantidad, precio_unitario) {
    const userId = sessionStorage.getItem('user_id');
    if (!userId) { Swal.fire('Error','Usuario no identificado, por favor inicie sesión','error'); return; }
    const subtotal = cantidad * precio_unitario;
    const payload = {
        user_id: userId,
        items: [{ id_producto: id_producto, cantidad: cantidad, precio_unitario: precio_unitario }],
        total: subtotal
    };
    try {
        const res = await fetch('/sistema/public/index.php?route=ventas&caso=procesar-venta', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.status === 200 || data.status === '200') {
            Swal.fire('Éxito','Venta registrada','success').then(() => {
                cargarProductos();
            });
        } else {
            Swal.fire('Error', data.message || 'Error registrando venta','error');
        }
    } catch (error) {
        console.error('Error procesando venta', error);
        Swal.fire('Error','Error de conexión','error');
    }
}

// Cargar productos al iniciar
document.addEventListener('DOMContentLoaded', () => {
    cargarProductos();
});
</script>
