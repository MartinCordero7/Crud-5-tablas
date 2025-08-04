<?php
require_once '../../conexion/db.php';

$sql = "SELECT * FROM usuarios";
$stmt = $conn->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <title>Listar usuarios</title>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-people me-2"></i>Gestión de Usuarios</h1>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearModal">
            <i class="bi bi-person-plus me-2"></i>Crear Usuario
        </button>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="text-center d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover" id="tablaUsuarios">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Edad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="usuariosTableBody">
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr data-id="<?php echo $usuario['id']; ?>">
                            <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['edad']); ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm me-1" onclick="editarUsuario(<?php echo $usuario['id']; ?>)">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="eliminarUsuario(<?php echo $usuario['id']; ?>)">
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

<!-- Modal Crear Usuario -->
<div class="modal fade" id="crearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCrearUsuario">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="crearNombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="crearNombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="crearEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="crearEmail" required>
                    </div>
                    <div class="mb-3">
                        <label for="crearEdad" class="form-label">Edad</label>
                        <input type="number" class="form-control" id="crearEdad" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Usuario -->
<div class="modal fade" id="editarModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditarUsuario">
                <div class="modal-body">
                    <input type="hidden" id="editarId">
                    <div class="mb-3">
                        <label for="editarNombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="editarNombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="editarEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="editarEmail" required>
                    </div>
                    <div class="mb-3">
                        <label for="editarEdad" class="form-label">Edad</label>
                        <input type="number" class="form-control" id="editarEdad" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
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
const editarModal = new bootstrap.Modal(document.getElementById('editarModal'));
const toast = new bootstrap.Toast(document.getElementById('toastNotification'));

// Crear usuario con fetch
document.getElementById('formCrearUsuario').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('nombre', document.getElementById('crearNombre').value);
    formData.append('email', document.getElementById('crearEmail').value);
    formData.append('edad', document.getElementById('crearEdad').value);
    
    try {
        showLoading(true);
        const response = await fetch('api_guardar.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Usuario creado exitosamente', 'success');
            crearModal.hide();
            this.reset();
            await cargarUsuarios();
        } else {
            showToast(result.message || 'Error al crear usuario', 'error');
        }
    } catch (error) {
        showToast('Error de conexión', 'error');
    } finally {
        showLoading(false);
    }
});

// Editar usuario
async function editarUsuario(id) {
    try {
        showLoading(true);
        const response = await fetch('buscar_usuario.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: id })
        });
        
        const usuario = await response.json();
        
        if (usuario && !usuario.error) {
            document.getElementById('editarId').value = usuario.id;
            document.getElementById('editarNombre').value = usuario.nombre;
            document.getElementById('editarEmail').value = usuario.email;
            document.getElementById('editarEdad').value = usuario.edad;
            editarModal.show();
        } else {
            showToast('Usuario no encontrado', 'error');
        }
    } catch (error) {
        showToast('Error al cargar datos del usuario', 'error');
    } finally {
        showLoading(false);
    }
}

// Actualizar usuario
document.getElementById('formEditarUsuario').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('id', document.getElementById('editarId').value);
    formData.append('nombre', document.getElementById('editarNombre').value);
    formData.append('email', document.getElementById('editarEmail').value);
    formData.append('edad', document.getElementById('editarEdad').value);
    
    try {
        showLoading(true);
        const response = await fetch('api_actualizar.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Usuario actualizado exitosamente', 'success');
            editarModal.hide();
            await cargarUsuarios();
        } else {
            showToast(result.message || 'Error al actualizar usuario', 'error');
        }
    } catch (error) {
        showToast('Error de conexión', 'error');
    } finally {
        showLoading(false);
    }
});

// Eliminar usuario
async function eliminarUsuario(id) {
    if (!confirm('¿Estás seguro de eliminar este usuario?')) return;
    
    try {
        showLoading(true);
        const response = await fetch('api_eliminar.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: id })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Usuario eliminado exitosamente', 'success');
            await cargarUsuarios();
        } else {
            showToast(result.message || 'Error al eliminar usuario', 'error');
        }
    } catch (error) {
        showToast('Error de conexión', 'error');
    } finally {
        showLoading(false);
    }
}

// Cargar usuarios dinámicamente
async function cargarUsuarios() {
    try {
        const response = await fetch('api_listar.php');
        const usuarios = await response.json();
        
        const tbody = document.getElementById('usuariosTableBody');
        tbody.innerHTML = '';
        
        usuarios.forEach(usuario => {
            const row = `
                <tr data-id="${usuario.id}">
                    <td>${usuario.id}</td>
                    <td>${usuario.nombre}</td>
                    <td>${usuario.email}</td>
                    <td>${usuario.edad}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-1" onclick="editarUsuario(${usuario.id})">
                            <i class="bi bi-pencil"></i> Editar
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="eliminarUsuario(${usuario.id})">
                            <i class="bi bi-trash"></i> Eliminar
                        </button>
                    </td>
                </tr>
            `;
            tbody.innerHTML += row;
        });
    } catch (error) {
        showToast('Error al cargar usuarios', 'error');
    }
}

// Utilidades
function showLoading(show) {
    const spinner = document.getElementById('loadingSpinner');
    if (show) {
        spinner.classList.remove('d-none');
    } else {
        spinner.classList.add('d-none');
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
