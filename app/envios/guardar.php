<?php

//conectar a la base de datos
require_once '../../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha_envio = $_POST['fecha_envio'] ?? '';
    $direccion_destino = $_POST['direccion_destino'] ?? '';
    $estado_envio = $_POST['estado_envio'] ?? '';
    $id_producto = $_POST['id_producto'] ?? '';

    //ingresar datos en la base de datos
    $sql = "INSERT INTO envios (fecha_envio, direccion_destino, estado_envio, id_producto) VALUES (:fecha_envio, :direccion_destino, :estado_envio, :id_producto)";
    //enviar variables con bindParam
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':fecha_envio', $fecha_envio);
    $stmt->bindParam(':direccion_destino', $direccion_destino);
    $stmt->bindParam(':estado_envio', $estado_envio);
    $stmt->bindParam(':id_producto', $id_producto);
    //ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>
                alert('Envío creado exitosamente');
                window.location.href = '../../index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al crear el envío.');
                history.back();
              </script>";
    }
}
?>
