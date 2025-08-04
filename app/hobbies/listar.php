<?php
require_once '../../conexion/db.php';

$sql = "SELECT * FROM hobbies";
$stmt = $conn->prepare($sql);
$stmt->execute();
$hobbies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <title>Listar Hobbies</title>
</head>
<body>

<div class="container py-5">
    <h1>Listar Hobbies</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Hobbie</th>
                <th>Tipo</th>
                <th>Nivel de Dificultad</th>
                <th>Tiempo/Semana (hrs)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($hobbies as $hobbie): ?>
                <tr>
                    <td><?php echo htmlspecialchars($hobbie['id_hobby']); ?></td>
                    <td><?php echo htmlspecialchars($hobbie['nombre_hobby']); ?></td>
                    <td>
                        <span class="badge bg-primary"><?php echo htmlspecialchars($hobbie['tipo']); ?></span>
                    </td>
                    <td>
                        <span class="badge bg-<?php 
                            echo $hobbie['nivel_dificultad'] == 'Principiante' ? 'success' : 
                                ($hobbie['nivel_dificultad'] == 'Intermedio' ? 'warning' : 
                                ($hobbie['nivel_dificultad'] == 'Avanzado' ? 'danger' : 'dark')); 
                        ?>">
                            <?php echo htmlspecialchars($hobbie['nivel_dificultad']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($hobbie['tiempo_estimado_semana']); ?> hrs</td>
                    <td>
                        <a href="editar.php?id=<?php echo $hobbie['id_hobby']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?php echo $hobbie['id_hobby']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este hobbie?')">Eliminar</a>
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
