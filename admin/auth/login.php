<?php
require_once '../config/database.php';

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: ../dashboard/index.php');
    exit();
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (!empty($email) && !empty($password)) {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT id, nombre, email, password, rol, activo FROM administradores WHERE email = ? AND activo = 1";
        $stmt = $db->prepare($query);
        $stmt->execute([$email]);
        
        if ($admin = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_nombre'] = $admin['nombre'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_rol'] = $admin['rol'];
                
                $update_query = "UPDATE administradores SET ultimo_acceso = NOW() WHERE id = ?";
                $update_stmt = $db->prepare($update_query);
                $update_stmt->execute([$admin['id']]);
                
                header('Location: ../dashboard/index.php');
                exit();
            } else {
                $error_message = 'Credenciales incorrectas';
            }
        } else {
            $error_message = 'Usuario no encontrado o inactivo';
        }
    } else {
        $error_message = 'Por favor complete todos los campos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrativo - Municipalidad de Lambayeque</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="../../IMG/logo1.png" alt="Logo" class="login-logo">
                <h1>Panel Administrativo</h1>
                <p>Municipalidad de Lambayeque</p>
            </div>
            
            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Iniciar Sesión</button>
            </form>
            
            <div class="login-footer">
                <p><a href="register.php">¿No tienes cuenta? Regístrate aquí</a></p>
                <p><a href="../../indexx.html">← Volver al sitio principal</a></p>
            </div>
        </div>
    </div>
</body>
</html>
