<?php
header('Content-Type: application/json');
require_once '../../conexion/db.php';

try {
    $sql = "SELECT * FROM usuarios ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($usuarios);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Error al obtener usuarios: ' . $e->getMessage()]);
}
?>
