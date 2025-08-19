<?php
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST as $clave => $valor) {
        if ($clave !== 'submit') {
            $query = "UPDATE configuracion_sitio SET valor = ? WHERE clave = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([trim($valor), $clave]);
        }
    }
    $success_message = 'Configuración actualizada correctamente';
}

$query = "SELECT * FROM configuracion_sitio ORDER BY clave";
$stmt = $db->prepare($query);
$stmt->execute();
$configuraciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

$config = [];
foreach ($configuraciones as $item) {
    $config[$item['clave']] = $item['valor'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="../../IMG/logo1.png" alt="Logo" class="sidebar-logo">
                <div class="sidebar-title">Admin Panel</div>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="index.php"><i class="fas fa-tachometer-alt icon"></i>Dashboard</a></li>
                    <li><a href="tramites.php"><i class="fas fa-file-alt icon"></i>Trámites</a></li>
                    <li><a href="mensajes.php"><i class="fas fa-envelope icon"></i>Mensajes</a></li>
                    <li><a href="noticias.php"><i class="fas fa-newspaper icon"></i>Noticias</a></li>
                    <li><a href="usuarios.php"><i class="fas fa-users icon"></i>Usuarios</a></li>
                    <li><a href="configuracion.php" class="active"><i class="fas fa-cog icon"></i>Configuración</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1 class="content-title">Configuración del Sistema</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </header>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Configuración General</h2>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label for="sitio_nombre">Nombre del Sitio</label>
                        <input type="text" name="sitio_nombre" id="sitio_nombre" 
                               value="<?php echo htmlspecialchars($config['sitio_nombre'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="sitio_email">Email Principal</label>
                        <input type="email" name="sitio_email" id="sitio_email" 
                               value="<?php echo htmlspecialchars($config['sitio_email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="sitio_telefono">Teléfono</label>
                        <input type="text" name="sitio_telefono" id="sitio_telefono" 
                               value="<?php echo htmlspecialchars($config['sitio_telefono'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="sitio_direccion">Dirección</label>
                        <textarea name="sitio_direccion" id="sitio_direccion" rows="3"><?php echo htmlspecialchars($config['sitio_direccion'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="mantenimiento">Modo Mantenimiento</label>
                        <select name="mantenimiento" id="mantenimiento">
                            <option value="false" <?php echo ($config['mantenimiento'] ?? '') == 'false' ? 'selected' : ''; ?>>Desactivado</option>
                            <option value="true" <?php echo ($config['mantenimiento'] ?? '') == 'true' ? 'selected' : ''; ?>>Activado</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="submit" class="btn btn-primary">Guardar Configuración</button>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Información del Sistema</h2>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <h3>Accesos Rápidos</h3>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.5rem;">
                                <a href="../../indexx.html" target="_blank" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-external-link-alt"></i> Ver Sitio Web
                                </a>
                            </li>
                            <li style="margin-bottom: 0.5rem;">
                                <a href="../auth/register.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-user-plus"></i> Registrar Nuevo Admin
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3>Estado del Sistema</h3>
                        <p><strong>Base de Datos:</strong> <span class="status-badge status-resolved">Conectada</span></p>
                        <p><strong>Versión:</strong> 1.0.0</p>
                        <p><strong>Última Actualización:</strong> <?php echo date('d/m/Y H:i'); ?></p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
