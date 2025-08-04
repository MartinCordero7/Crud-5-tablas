<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Hobbie</title>
    <link rel="stylesheet" href="../../public/lib/bootstrap-5.3.7-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container py-5">
        <h1>Crear Hobbie</h1>
        <form action="./guardar.php" method="POST">
            <div class="mb-3">
                <label for="nombre_hobby" class="form-label">Nombre del Hobbie</label>
                <input type="text" class="form-control" id="nombre_hobby" name="nombre_hobby" required>
            </div>
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select class="form-control" id="tipo" name="tipo" required>
                    <option value="">Seleccionar tipo</option>
                    <option value="Físico">Físico</option>
                    <option value="Mental">Mental</option>
                    <option value="Creativo">Creativo</option>
                    <option value="Social">Social</option>
                    <option value="Técnico">Técnico</option>
                    <option value="Artístico">Artístico</option>
                    <option value="Deportivo">Deportivo</option>
                    <option value="Educativo">Educativo</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="nivel_dificultad" class="form-label">Nivel de Dificultad</label>
                <select class="form-control" id="nivel_dificultad" name="nivel_dificultad" required>
                    <option value="">Seleccionar nivel</option>
                    <option value="Principiante">Principiante</option>
                    <option value="Intermedio">Intermedio</option>
                    <option value="Avanzado">Avanzado</option>
                    <option value="Experto">Experto</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="tiempo_estimado_semana" class="form-label">Tiempo Estimado por Semana (horas)</label>
                <input type="number" class="form-control" id="tiempo_estimado_semana" name="tiempo_estimado_semana" min="1" max="168" required>
                <div class="form-text">Ingrese las horas por semana que dedica a este hobbie (1-168 horas)</div>
            </div>
            <button type="submit" class="btn btn-primary">Crear Hobbie</button>
            <a href="../../index.html" class="btn btn-secondary">Volver al inicio</a>
        </form>
    </div>
    
</body>
</html>
