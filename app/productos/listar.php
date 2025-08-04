<?php
require_once '../../conexion/db.php';

$sql = "SELECT * FROM productos";
$stmt = $conn->prepare($sql);
$stmt->execute();
$productos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <title>Listar Productos</title>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-box-seam me-2"></i>Gestión de Productos</h1>
        <button class="btn btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#crearModal">
            <i class="bi bi-plus-square me-2"></i>Crear Producto
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Categoría</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="productosTableBody">
                    <?php foreach ($productos as $producto): ?>
                        <tr data-id="<?php echo $producto['id_producto']; ?>">
                            <td><?php echo htmlspecialchars($producto['id_producto']); ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                            <td><?php echo htmlspecialchars($producto['categoria']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $producto['stock'] > 0 ? 'success' : 'danger'; ?>">
                                    <?php echo htmlspecialchars($producto['stock']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm me-1" onclick="editarProducto(<?php echo $producto['id_producto']; ?>)">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="eliminarProducto(<?php echo $producto['id_producto']; ?>)">
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="../../index.html" class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left me-2"></i>Volver al inicio
    </a>
</div>

<!-- Modal Crear Producto -->
<div class="modal fade" id="crearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCrearProducto">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="crearNombre" class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" id="crearNombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="crearPrecio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="crearPrecio" required>
                    </div>
                    <div class="mb-3">
                        <label for="crearCategoria" class="form-label">Categoría</label>
                        <select class="form-control" id="crearCategoria" required>
                            <option value="">Seleccionar categoría</option>
                            <option value="Electrónicos">Electrónicos</option>
                            <option value="Ropa">Ropa</option>
                            <option value="Hogar">Hogar</option>
                            <option value="Deportes">Deportes</option>
                            <option value="Libros">Libros</option>
                            <option value="Juguetes">Juguetes</option>
                            <option value="Alimentación">Alimentación</option>
                            <option value="Otros">Otros</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="crearStock" class="form-label">Stock</label>
                        <input type="number" class="form-control" id="crearStock" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning text-dark">Crear Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="toastNotification" class="toast" role="alert">
        <div class="toast-header">
            <i class="bi bi-check-circle-fill text-success me-2" id="toastIcon"></i>
            <strong class="me-auto" id="toastTitle">Notificación</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body" id="toastMessage"></div>
    </div>
</div>

<script src="../../public/lib/bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>

<script>
// Variables globales
const crearModal = new bootstrap.Modal(document.getElementById('crearModal'));
const toast = new bootstrap.Toast(document.getElementById('toastNotification'));

// Crear producto con fetch
document.getElementById('formCrearProducto').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('nombre', document.getElementById('crearNombre').value);
    formData.append('precio', document.getElementById('crearPrecio').value);
    formData.append('categoria', document.getElementById('crearCategoria').value);
    formData.append('stock', document.getElementById('crearStock').value);
    
    try {
        const response = await fetch('api_guardar.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Producto creado exitosamente', 'success');
            crearModal.hide();
            this.reset();
            location.reload();
        } else {
            showToast(result.message || 'Error al crear producto', 'error');
        }
    } catch (error) {
        showToast('Error de conexión', 'error');
    }
});

// Eliminar producto
async function eliminarProducto(id) {
    if (!confirm('¿Estás seguro de eliminar este producto?')) return;
    
    try {
        const response = await fetch('api_eliminar.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: id })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Producto eliminado exitosamente', 'success');
            document.querySelector(`tr[data-id="${id}"]`).remove();
        } else {
            showToast(result.message || 'Error al eliminar producto', 'error');
        }
    } catch (error) {
        showToast('Error de conexión', 'error');
    }
}

function showToast(message, type = 'success') {
    const toastIcon = document.getElementById('toastIcon');
    const toastTitle = document.getElementById('toastTitle');
    const toastMessage = document.getElementById('toastMessage');
    
    if (type === 'success') {
        toastIcon.className = 'bi bi-check-circle-fill text-success me-2';
        toastTitle.textContent = 'Éxito';
    } else {
        toastIcon.className = 'bi bi-exclamation-triangle-fill text-danger me-2';
        toastTitle.textContent = 'Error';
    }
    
    toastMessage.textContent = message;
    toast.show();
}
</script>

</body>
</html>
