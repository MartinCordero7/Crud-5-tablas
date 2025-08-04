<?php
require_once '../../conexion/db.php';

// Obtener el hobbie a editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM hobbies WHERE id_hobby = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $hobbie = $stmt->fetch();
    
    if (!$hobbie) {
        header("Location: listar.php");
        exit();
    }
} else {
    header("Location: listar.php");
    exit();
}

// Procesar el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_hobby = $_POST['nombre_hobby'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $nivel_dificultad = $_POST['nivel_dificultad'] ?? '';
    $tiempo_estimado_semana = $_POST['tiempo_estimado_semana'] ?? '';
    
    $sql = "UPDATE hobbies SET nombre_hobby = :nombre_hobby, tipo = :tipo, nivel_dificultad = :nivel_dificultad, tiempo_estimado_semana = :tiempo_estimado_semana WHERE id_hobby = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_hobby', $nombre_hobby);
    $stmt->bindParam(':tipo', $tipo);
    $stmt->bindParam(':nivel_dificultad', $nivel_dificultad);
    $stmt->bindParam(':tiempo_estimado_semana', $tiempo_estimado_semana);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Hobbie actualizado exitosamente');
                window.location.href = 'listar.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al actualizar el hobbie.');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Hobbie</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Editar Hobbie</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="nombre_hobby" class="form-label">Nombre del Hobbie</label>
                <input type="text" class="form-control" id="nombre_hobby" name="nombre_hobby" value="<?php echo htmlspecialchars($hobbie['nombre_hobby']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select class="form-control" id="tipo" name="tipo" required>
                    <option value="Físico" <?php echo ($hobbie['tipo'] == 'Físico') ? 'selected' : ''; ?>>Físico</option>
                    <option value="Mental" <?php echo ($hobbie['tipo'] == 'Mental') ? 'selected' : ''; ?>>Mental</option>
                    <option value="Creativo" <?php echo ($hobbie['tipo'] == 'Creativo') ? 'selected' : ''; ?>>Creativo</option>
                    <option value="Social" <?php echo ($hobbie['tipo'] == 'Social') ? 'selected' : ''; ?>>Social</option>
                    <option value="Técnico" <?php echo ($hobbie['tipo'] == 'Técnico') ? 'selected' : ''; ?>>Técnico</option>
                    <option value="Artístico" <?php echo ($hobbie['tipo'] == 'Artístico') ? 'selected' : ''; ?>>Artístico</option>
                    <option value="Deportivo" <?php echo ($hobbie['tipo'] == 'Deportivo') ? 'selected' : ''; ?>>Deportivo</option>
                    <option value="Educativo" <?php echo ($hobbie['tipo'] == 'Educativo') ? 'selected' : ''; ?>>Educativo</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="nivel_dificultad" class="form-label">Nivel de Dificultad</label>
                <select class="form-control" id="nivel_dificultad" name="nivel_dificultad" required>
                    <option value="Principiante" <?php echo ($hobbie['nivel_dificultad'] == 'Principiante') ? 'selected' : ''; ?>>Principiante</option>
                    <option value="Intermedio" <?php echo ($hobbie['nivel_dificultad'] == 'Intermedio') ? 'selected' : ''; ?>>Intermedio</option>
                    <option value="Avanzado" <?php echo ($hobbie['nivel_dificultad'] == 'Avanzado') ? 'selected' : ''; ?>>Avanzado</option>
                    <option value="Experto" <?php echo ($hobbie['nivel_dificultad'] == 'Experto') ? 'selected' : ''; ?>>Experto</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="tiempo_estimado_semana" class="form-label">Tiempo Estimado por Semana (horas)</label>
                <input type="number" class="form-control" id="tiempo_estimado_semana" name="tiempo_estimado_semana" value="<?php echo htmlspecialchars($hobbie['tiempo_estimado_semana']); ?>" min="1" max="168" required>
                <div class="form-text">Ingrese las horas por semana que dedica a este hobbie (1-168 horas)</div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Hobbie</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    
</body>
</html>
