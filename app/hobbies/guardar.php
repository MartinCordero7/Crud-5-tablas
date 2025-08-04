<?php

//conectar a la base de datos
require_once '../../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_hobby = $_POST['nombre_hobby'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $nivel_dificultad = $_POST['nivel_dificultad'] ?? '';
    $tiempo_estimado_semana = $_POST['tiempo_estimado_semana'] ?? '';

    //ingresar datos en la base de datos
    $sql = "INSERT INTO hobbies (nombre_hobby, tipo, nivel_dificultad, tiempo_estimado_semana) VALUES (:nombre_hobby, :tipo, :nivel_dificultad, :tiempo_estimado_semana)";
    //enviar variables con bindParam
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_hobby', $nombre_hobby);
    $stmt->bindParam(':tipo', $tipo);
    $stmt->bindParam(':nivel_dificultad', $nivel_dificultad);
    $stmt->bindParam(':tiempo_estimado_semana', $tiempo_estimado_semana);
    //ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>
                alert('Hobbie creado exitosamente');
                window.location.href = '../../index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al crear el hobbie.');
                history.back();
              </script>";
    }
}
?>
