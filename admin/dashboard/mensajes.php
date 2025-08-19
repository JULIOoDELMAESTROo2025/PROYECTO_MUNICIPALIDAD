<?php
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'marcar_leido') {
        $mensaje_id = $_POST['mensaje_id'];
        $query = "UPDATE mensajes_contacto SET leido = 1 WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$mensaje_id]);
    }
}

$query = "SELECT * FROM mensajes_contacto ORDER BY fecha_envio DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajes - Admin</title>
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
                    <li><a href="mensajes.php" class="active"><i class="fas fa-envelope icon"></i>Mensajes</a></li>
                    <li><a href="noticias.php"><i class="fas fa-newspaper icon"></i>Noticias</a></li>
                    <li><a href="usuarios.php"><i class="fas fa-users icon"></i>Usuarios</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1 class="content-title">Mensajes de Contacto</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </header>

            <div class="card">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Mensaje</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mensajes as $mensaje): ?>
                            <tr style="<?php echo !$mensaje['leido'] ? 'font-weight: bold;' : ''; ?>">
                                <td><?php echo htmlspecialchars($mensaje['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($mensaje['email']); ?></td>
                                <td><?php echo htmlspecialchars(substr($mensaje['mensaje'], 0, 50)) . '...'; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_envio'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $mensaje['leido'] ? 'status-resolved' : 'status-pending'; ?>">
                                        <?php echo $mensaje['leido'] ? 'Leído' : 'No Leído'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!$mensaje['leido']): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="marcar_leido">
                                        <input type="hidden" name="mensaje_id" value="<?php echo $mensaje['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-success">Marcar Leído</button>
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
