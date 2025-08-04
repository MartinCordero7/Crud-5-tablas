<?php

//conectar a la base de datos
require_once '../../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_ciudad = $_POST['nombre_ciudad'] ?? '';
    $pais = $_POST['pais'] ?? '';

    //ingresar datos en la base de datos
    $sql = "INSERT INTO ciudades (nombre_ciudad, pais) VALUES (:nombre_ciudad, :pais)";
    //enviar variables con bindParam
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre_ciudad', $nombre_ciudad);
    $stmt->bindParam(':pais', $pais);
    //ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>
                alert('Ciudad creada exitosamente');
                window.location.href = '../../index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al crear la ciudad.');
                history.back();
              </script>";
    }
}
?>
}
?>
