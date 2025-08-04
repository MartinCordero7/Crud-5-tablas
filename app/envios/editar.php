<?php
require_once '../../conexion/db.php';

// Obtener productos disponibles - usando la columna correcta 'nombre'
$sql_productos = "SELECT id_producto, nombre FROM productos";
$stmt_productos = $conn->prepare($sql_productos);
$stmt_productos->execute();
$productos = $stmt_productos->fetchAll();

// Obtener el envío a editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM envios WHERE id_envio = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $envio = $stmt->fetch();
    
    if (!$envio) {
        header("Location: listar.php");
        exit();
    }
} else {
    header("Location: listar.php");
    exit();
}

// Procesar el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha_envio = $_POST['fecha_envio'] ?? '';
    $direccion_destino = $_POST['direccion_destino'] ?? '';
    $estado_envio = $_POST['estado_envio'] ?? '';
    $id_producto = $_POST['id_producto'] ?? '';
    
    $sql = "UPDATE envios SET fecha_envio = :fecha_envio, direccion_destino = :direccion_destino, estado_envio = :estado_envio, id_producto = :id_producto WHERE id_envio = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':fecha_envio', $fecha_envio);
    $stmt->bindParam(':direccion_destino', $direccion_destino);
    $stmt->bindParam(':estado_envio', $estado_envio);
    $stmt->bindParam(':id_producto', $id_producto);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Envío actualizado exitosamente');
                window.location.href = 'listar.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al actualizar el envío.');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Envío</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Editar Envío</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="fecha_envio" class="form-label">Fecha de Envío</label>
                <input type="date" class="form-control" id="fecha_envio" name="fecha_envio" value="<?php echo htmlspecialchars($envio['fecha_envio']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="direccion_destino" class="form-label">Dirección de Destino</label>
                <textarea class="form-control" id="direccion_destino" name="direccion_destino" rows="3" required><?php echo htmlspecialchars($envio['direccion_destino']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="estado_envio" class="form-label">Estado del Envío</label>
                <select class="form-control" id="estado_envio" name="estado_envio" required>
                    <option value="Pendiente" <?php echo ($envio['estado_envio'] == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="En Tránsito" <?php echo ($envio['estado_envio'] == 'En Tránsito') ? 'selected' : ''; ?>>En Tránsito</option>
                    <option value="Entregado" <?php echo ($envio['estado_envio'] == 'Entregado') ? 'selected' : ''; ?>>Entregado</option>
                    <option value="Cancelado" <?php echo ($envio['estado_envio'] == 'Cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                    <option value="Devuelto" <?php echo ($envio['estado_envio'] == 'Devuelto') ? 'selected' : ''; ?>>Devuelto</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="id_producto" class="form-label">Producto</label>
                <select class="form-control" id="id_producto" name="id_producto" required>
                    <option value="">Seleccionar producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?php echo htmlspecialchars($producto['id_producto']); ?>" 
                                <?php echo ($envio['id_producto'] == $producto['id_producto']) ? 'selected' : ''; ?>>
                            ID: <?php echo htmlspecialchars($producto['id_producto']); ?> - <?php echo htmlspecialchars($producto['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Envío</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    
</body>
</html>
