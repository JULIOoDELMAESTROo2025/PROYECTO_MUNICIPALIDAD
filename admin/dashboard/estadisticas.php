<?php
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Estadísticas generales
$stats = [];

// Trámites por estado
$query = "SELECT estado, COUNT(*) as total FROM tramites_mesa_partes GROUP BY estado";
$stmt = $db->prepare($query);
$stmt->execute();
$tramites_por_estado = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Trámites por mes (últimos 6 meses)
$query = "SELECT DATE_FORMAT(fecha_ingreso, '%Y-%m') as mes, COUNT(*) as total 
          FROM tramites_mesa_partes 
          WHERE fecha_ingreso >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
          GROUP BY mes ORDER BY mes";
$stmt = $db->prepare($query);
$stmt->execute();
$tramites_por_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tipos de documento más comunes
$query = "SELECT tipo_documento, COUNT(*) as total FROM tramites_mesa_partes GROUP BY tipo_documento ORDER BY total DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$tipos_documento = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mensajes por mes
$query = "SELECT DATE_FORMAT(fecha_envio, '%Y-%m') as mes, COUNT(*) as total 
          FROM mensajes_contacto 
          WHERE fecha_envio >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
          GROUP BY mes ORDER BY mes";
$stmt = $db->prepare($query);
$stmt->execute();
$mensajes_por_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <li><a href="estadisticas.php" class="active"><i class="fas fa-chart-bar icon"></i>Estadísticas</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1 class="content-title">Estadísticas del Sistema</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </header>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Trámites por Estado</h2>
                    </div>
                    <canvas id="tramitesEstadoChart"></canvas>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Tipos de Documento</h2>
                    </div>
                    <canvas id="tiposDocumentoChart"></canvas>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Trámites por Mes</h2>
                    </div>
                    <canvas id="tramitesMesChart"></canvas>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Mensajes por Mes</h2>
                    </div>
                    <canvas id="mensajesMesChart"></canvas>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Resumen de Datos</h2>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <h3>Trámites por Estado</h3>
                        <table class="table">
                            <thead>
                                <tr><th>Estado</th><th>Cantidad</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tramites_por_estado as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['estado']); ?></td>
                                    <td><?php echo $item['total']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <h3>Tipos de Documento</h3>
                        <table class="table">
                            <thead>
                                <tr><th>Tipo</th><th>Cantidad</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tipos_documento as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['tipo_documento']); ?></td>
                                    <td><?php echo $item['total']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const tramitesEstado = <?php echo json_encode($tramites_por_estado); ?>;
        const tiposDoc = <?php echo json_encode($tipos_documento); ?>;
        const tramitesMes = <?php echo json_encode($tramites_por_mes); ?>;
        const mensajesMes = <?php echo json_encode($mensajes_por_mes); ?>;

        new Chart(document.getElementById('tramitesEstadoChart'), {
            type: 'doughnut',
            data: {
                labels: tramitesEstado.map(item => item.estado),
                datasets: [{
                    data: tramitesEstado.map(item => item.total),
                    backgroundColor: ['#f59e0b', '#2563eb', '#10b981', '#ef4444']
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        new Chart(document.getElementById('tiposDocumentoChart'), {
            type: 'pie',
            data: {
                labels: tiposDoc.map(item => item.tipo_documento),
                datasets: [{
                    data: tiposDoc.map(item => item.total),
                    backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#ef4444']
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        new Chart(document.getElementById('tramitesMesChart'), {
            type: 'line',
            data: {
                labels: tramitesMes.map(item => item.mes),
                datasets: [{
                    label: 'Trámites',
                    data: tramitesMes.map(item => item.total),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    fill: true
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        new Chart(document.getElementById('mensajesMesChart'), {
            type: 'bar',
            data: {
                labels: mensajesMes.map(item => item.mes),
                datasets: [{
                    label: 'Mensajes',
                    data: mensajesMes.map(item => item.total),
                    backgroundColor: '#10b981'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    </script>
</body>
</html>
