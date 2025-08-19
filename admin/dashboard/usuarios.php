<?php
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'toggle_estado') {
        $usuario_id = $_POST['usuario_id'];
        $query = "UPDATE administradores SET activo = NOT activo WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$usuario_id]);
    } elseif ($_POST['action'] == 'cambiar_rol') {
        $usuario_id = $_POST['usuario_id'];
        $nuevo_rol = $_POST['nuevo_rol'];
        $query = "UPDATE administradores SET rol = ? WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$nuevo_rol, $usuario_id]);
    }
}

$query = "SELECT * FROM administradores ORDER BY fecha_creacion DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - Admin</title>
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
                    <li><a href="usuarios.php" class="active"><i class="fas fa-users icon"></i>Usuarios</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1 class="content-title">Gestión de Usuarios</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </header>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Administradores del Sistema</h2>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Último Acceso</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $usuario['rol'] == 'super_admin' ? 'resolved' : 'process'; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $usuario['rol'])); ?>
                                    </span>
                                </td>
                                <td><?php echo $usuario['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($usuario['ultimo_acceso'])) : 'Nunca'; ?></td>
                                <td>
                                    <span class="status-badge <?php echo $usuario['activo'] ? 'status-resolved' : 'status-rejected'; ?>">
                                        <?php echo $usuario['activo'] ? 'Activo' : 'Inactivo'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($usuario['id'] != $_SESSION['admin_id']): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="toggle_estado">
                                            <input type="hidden" name="usuario_id" value="<?php echo $usuario['id']; ?>">
                                            <button type="submit" class="btn btn-sm <?php echo $usuario['activo'] ? 'btn-warning' : 'btn-success'; ?>">
                                                <?php echo $usuario['activo'] ? 'Desactivar' : 'Activar'; ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
