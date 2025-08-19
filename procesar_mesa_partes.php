<?php
require_once 'admin/config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $year = date('Y');
    $query = "SELECT COUNT(*) as total FROM tramites_mesa_partes WHERE YEAR(fecha_ingreso) = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$year]);
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['total'] + 1;
    $numero_expediente = "EXP-$year-" . str_pad($count, 3, '0', STR_PAD_LEFT);
    
    $archivo_adjunto = null;
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
        $upload_dir = 'admin/uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
        $archivo_adjunto = $numero_expediente . '.' . $file_extension;
        move_uploaded_file($_FILES['archivo']['tmp_name'], $upload_dir . $archivo_adjunto);
    }
    
    $query = "INSERT INTO tramites_mesa_partes (numero_expediente, tipo_documento, asunto, remitente, email_remitente, descripcion, archivo_adjunto) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->execute([
        $numero_expediente,
        $_POST['tipo_documento'],
        $_POST['asunto'],
        $_POST['remitente'],
        $_POST['email'],
        $_POST['descripcion'],
        $archivo_adjunto
    ]);
    
    header("Location: mesapartee.html?success=1&expediente=$numero_expediente");
    exit();
}
?>
