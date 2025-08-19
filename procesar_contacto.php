<?php
require_once 'admin/config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $nombre = trim($_POST['nombre']);
    $mensaje = trim($_POST['mensaje']);
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    
    if (!empty($nombre) && !empty($mensaje)) {
        $query = "INSERT INTO mensajes_contacto (nombre, email, mensaje) VALUES (?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$nombre, $email, $mensaje]);
        
        header("Location: indexx.html?mensaje_enviado=1");
        exit();
    }
}
?>
