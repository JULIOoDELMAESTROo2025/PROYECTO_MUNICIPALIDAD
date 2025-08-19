<?php
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'nueva_noticia') {
        $titulo = trim($_POST['titulo']);
        $contenido = trim($_POST['contenido']);
        $enlace_externo = trim($_POST['enlace_externo']);
        
        $query = "INSERT INTO noticias (titulo, contenido, enlace_externo, admin_autor) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$titulo, $contenido, $enlace_externo, $_SESSION['admin_id']]);
        
        $success_message = 'Noticia creada exitosamente';
    } elseif ($_POST['action'] == 'toggle_estado') {
        $noticia_id = $_POST['noticia_id'];
        $query = "UPDATE noticias SET activa = NOT activa WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$noticia_id]);
    }
}

$query = "SELECT n.*, a.nombre as autor_nombre FROM noticias n 
          LEFT JOIN administradores a ON n.admin_autor = a.id 
          ORDER BY n.fecha_publicacion DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noticias - Admin</title>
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
                    <li><a href="noticias.php" class="active"><i class="fas fa-newspaper icon"></i>Noticias</a></li>
                    <li><a href="usuarios.php"><i class="fas fa-users icon"></i>Usuarios</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1 class="content-title">Gestión de Noticias</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </header>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Nueva Noticia</h2>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="nueva_noticia">
                    <div class="form-group">
                        <label for="titulo">Título</label>
                        <input type="text" name="titulo" id="titulo" required>
                    </div>
                    <div class="form-group">
                        <label for="contenido">Contenido</label>
                        <textarea name="contenido" id="contenido" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="enlace_externo">Enlace Externo (opcional)</label>
                        <input type="url" name="enlace_externo" id="enlace_externo">
                    </div>
                    <button type="submit" class="btn btn-primary">Crear Noticia</button>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Noticias Existentes</h2>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Contenido</th>
                                <th>Autor</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($noticias as $noticia): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($noticia['titulo']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($noticia['contenido'], 0, 100)) . '...'; ?></td>
                                <td><?php echo htmlspecialchars($noticia['autor_nombre']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($noticia['fecha_publicacion'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $noticia['activa'] ? 'status-resolved' : 'status-pending'; ?>">
                                        <?php echo $noticia['activa'] ? 'Activa' : 'Inactiva'; ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="toggle_estado">
                                        <input type="hidden" name="noticia_id" value="<?php echo $noticia['id']; ?>">
                                        <button type="submit" class="btn btn-sm <?php echo $noticia['activa'] ? 'btn-warning' : 'btn-success'; ?>">
                                            <?php echo $noticia['activa'] ? 'Desactivar' : 'Activar'; ?>
                                        </button>
                                    </form>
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
