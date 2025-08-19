<?php
require_once '../config/database.php';

// Verificar autenticación
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Obtener estadísticas
$stats = [];

// Total de trámites
$query = "SELECT COUNT(*) as total FROM tramites_mesa_partes";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_tramites'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Trámites pendientes
$query = "SELECT COUNT(*) as total FROM tramites_mesa_partes WHERE estado = 'Pendiente'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['tramites_pendientes'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Mensajes sin leer
$query = "SELECT COUNT(*) as total FROM mensajes_contacto WHERE leido = 0";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['mensajes_sin_leer'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Noticias activas
$query = "SELECT COUNT(*) as total FROM noticias WHERE activa = 1";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['noticias_activas'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Últimos trámites
$query = "SELECT * FROM tramites_mesa_partes ORDER BY fecha_ingreso DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$ultimos_tramites = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Últimos mensajes
$query = "SELECT * FROM mensajes_contacto ORDER BY fecha_envio DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$ultimos_mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Municipalidad de Lambayeque</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="sty  lesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                    <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt icon"></i>Dashboard</a></li>
                    <li><a href="tramites.php"><i class="fas fa-file-alt icon"></i>Trámites</a></li>
                    <li><a href="mensajes.php"><i class="fas fa-envelope icon"></i>Mensajes</a></li>
                    <li><a href="noticias.php"><i class="fas fa-newspaper icon"></i>Noticias</a></li>
                    <li><a href="usuarios.php"><i class="fas fa-users icon"></i>Usuarios</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1 class="content-title">Dashboard</h1>
                <div class="user-info">
                    <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_tramites']; ?></div>
                    <div class="stat-label">Total Trámites</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['tramites_pendientes']; ?></div>
                    <div class="stat-label">Trámites Pendientes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['mensajes_sin_leer']; ?></div>
                    <div class="stat-label">Mensajes Sin Leer</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['noticias_activas']; ?></div>
                    <div class="stat-label">Noticias Activas</div>
                </div>
            </div> 

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Últimos Trámites</h2>
                    </div>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Expediente</th>
                                    <th>Remitente</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimos_tramites as $tramite): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($tramite['numero_expediente']); ?></td>
                                    <td><?php echo htmlspecialchars($tramite['remitente']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $tramite['estado'])); ?>">
                                            <?php echo htmlspecialchars($tramite['estado']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($tramite['fecha_ingreso'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-lg">
                        <a href="tramites.php" class="btn btn-primary">Ver Todos los Trámites</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Últimos Mensajes</h2>
                    </div>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimos_mensajes as $mensaje): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($mensaje['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($mensaje['email']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $mensaje['leido'] ? 'status-resolved' : 'status-pending'; ?>">
                                            <?php echo $mensaje['leido'] ? 'Leído' : 'No Leído'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($mensaje['fecha_envio'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-lg">
                        <a href="mensajes.php" class="btn btn-primary">Ver Todos los Mensajes</a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Acciones Rápidas</h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <a href="tramites.php?action=new" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Trámite
                    </a>
                    <a href="noticias.php?action=new" class="btn btn-success">
                        <i class="fas fa-newspaper"></i> Nueva Noticia
                    </a>
                    <a href="mensajes.php?filter=unread" class="btn btn-warning">
                        <i class="fas fa-envelope"></i> Mensajes Sin Leer
                    </a>
                    <a href="../../indexx.html" target="_blank" class="btn btn-secondary">
                        <i class="fas fa-external-link-alt"></i> Ver Sitio Web
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script>
        setTimeout(() => {
            location.reload();
        }, 300000);
    </script>
</body>
</html>
