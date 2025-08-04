<?php
require_once '../../conexion/db.php';

// Obtener productos disponibles - usando la columna correcta 'nombre'
$sql_productos = "SELECT id_producto, nombre FROM productos";
$stmt_productos = $conn->prepare($sql_productos);
$stmt_productos->execute();
$productos = $stmt_productos->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Envío</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Crear Envío</h1>
        <form action="./guardar.php" method="POST">
            <div class="mb-3">
                <label for="fecha_envio" class="form-label">Fecha de Envío</label>
                <input type="date" class="form-control" id="fecha_envio" name="fecha_envio" required>
            </div>
            <div class="mb-3">
                <label for="direccion_destino" class="form-label">Dirección de Destino</label>
                <textarea class="form-control" id="direccion_destino" name="direccion_destino" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="estado_envio" class="form-label">Estado del Envío</label>
                <select class="form-control" id="estado_envio" name="estado_envio" required>
                    <option value="">Seleccionar estado</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="En Tránsito">En Tránsito</option>
                    <option value="Entregado">Entregado</option>
                    <option value="Cancelado">Cancelado</option>
                    <option value="Devuelto">Devuelto</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="id_producto" class="form-label">Producto</label>
                <select class="form-control" id="id_producto" name="id_producto" required>
                    <option value="">Seleccionar producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?php echo htmlspecialchars($producto['id_producto']); ?>">
                            ID: <?php echo htmlspecialchars($producto['id_producto']); ?> - <?php echo htmlspecialchars($producto['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($productos)): ?>
                    <div class="form-text text-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        No hay productos disponibles. <a href="../productos/crear.php">Crear un producto primero</a>.
                    </div>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary" <?php echo empty($productos) ? 'disabled' : ''; ?>>Crear Envío</button>
            <a href="../../index.html" class="btn btn-secondary">Volver al inicio</a>
        </form>
    </div>
    
</body>
</html>
