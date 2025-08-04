<?php

//conectar a la base de datos
require_once '../../conexion/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $stock = $_POST['stock'] ?? '';

    //ingresar datos en la base de datos
    $sql = "INSERT INTO productos (nombre, precio, categoria, stock) VALUES (:nombre, :precio, :categoria, :stock)";
    //enviar variables con bindParam
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':precio', $precio);
    $stmt->bindParam(':categoria', $categoria);
    $stmt->bindParam(':stock', $stock);
    //ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>
                alert('Producto creado exitosamente');
                window.location.href = '../../index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al crear el producto.');
                history.back();
              </script>";
    }
}
?>
