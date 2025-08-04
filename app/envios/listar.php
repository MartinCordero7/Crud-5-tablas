<?php
require_once '../../conexion/db.php';

$sql = "SELECT e.*, p.nombre as nombre_producto 
        FROM envios e 
        LEFT JOIN productos p ON e.id_producto = p.id_producto";
$stmt = $conn->prepare($sql);
$stmt->execute();
$envios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <title>Listar Envíos</title>
</head>
<body>

<div class="container py-5">
    <h1>Listar Envíos</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID Envío</th>
                <th>Fecha de Envío</th>
                <th>Dirección de Destino</th>
                <th>Estado del Envío</th>
                <th>Producto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($envios as $envio): ?>
                <tr>
                    <td><?php echo htmlspecialchars($envio['id_envio']); ?></td>
                    <td><?php echo htmlspecialchars($envio['fecha_envio']); ?></td>
                    <td><?php echo htmlspecialchars($envio['direccion_destino']); ?></td>
                    <td><?php echo htmlspecialchars($envio['estado_envio']); ?></td>
                    <td>
                        <?php if ($envio['nombre_producto']): ?>
                            ID: <?php echo htmlspecialchars($envio['id_producto']); ?> - <?php echo htmlspecialchars($envio['nombre_producto']); ?>
                        <?php else: ?>
                            <span class="text-muted">Producto no encontrado (ID: <?php echo htmlspecialchars($envio['id_producto']); ?>)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="editar.php?id=<?php echo $envio['id_envio']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?php echo $envio['id_envio']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este envío?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="../../index.html" class="btn btn-secondary">Volver al inicio</a>
</div>

<script src="../../public/lib/bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
