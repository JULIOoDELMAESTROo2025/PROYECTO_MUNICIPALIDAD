<?php
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$tramite_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$tramite_id) {
    header('Location: tramites.php');
    exit();
}

// Obtener datos del trámite
$query = "SELECT t.*, a.nombre as admin_nombre 
          FROM tramites_mesa_partes t 
          LEFT JOIN administradores a ON t.admin_asignado = a.id 
          WHERE t.id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$tramite_id]);
$tramite = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tramite) {
    header('Location: tramites.php');
    exit();
}

// Obtener historial de seguimiento
$query = "SELECT s.*, a.nombre as admin_nombre 
          FROM seguimiento_tramites s 
          LEFT JOIN administradores a ON s.admin_id = a.id 
          WHERE s.tramite_id = ? 
          ORDER BY s.fecha_cambio DESC";
$stmt = $db->prepare($query);
$stmt->execute([$tramite_id]);
$seguimiento = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Trámite <?php echo htmlspecialchars($tramite['numero_expediente']); ?> - Admin</title>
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
                    <li><a href="tramites.php" class="active"><i class="fas fa-file-alt icon"></i>Trámites</a></li>
                    <li><a href="mensajes.php"><i class="fas fa-envelope icon"></i>Mensajes</a></li>
                    <li><a href="noticias.php"><i class="fas fa-newspaper icon"></i>Noticias</a></li>
                    <li><a href="usuarios.php"><i class="fas fa-users icon"></i>Usuarios</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1 class="content-title">Detalle del Trámite</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </header>

            <div class="mb-lg">
                <a href="tramites.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver a Trámites
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        Expediente: <?php echo htmlspecialchars($tramite['numero_expediente']); ?>
                        <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $tramite['estado'])); ?>" style="margin-left: 1rem;">
                            <?php echo htmlspecialchars($tramite['estado']); ?>
                        </span>
                    </h2>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <h3 style="margin-bottom: 1rem; color: var(--text-primary);">Información General</h3>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.5rem 0; font-weight: 600;">Tipo de Documento:</td>
                                <td style="padding: 0.5rem 0;"><?php echo htmlspecialchars($tramite['tipo_documento']); ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.5rem 0; font-weight: 600;">Asunto:</td>
                                <td style="padding: 0.5rem 0;"><?php echo htmlspecialchars($tramite['asunto']); ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.5rem 0; font-weight: 600;">Remitente:</td>
                                <td style="padding: 0.5rem 0;"><?php echo htmlspecialchars($tramite['remitente']); ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.5rem 0; font-weight: 600;">Email:</td>
                                <td style="padding: 0.5rem 0;">
                                    <a href="mailto:<?php echo htmlspecialchars($tramite['email_remitente']); ?>">
                                        <?php echo htmlspecialchars($tramite['email_remitente']); ?>
                                    </a>
                                </td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.5rem 0; font-weight: 600;">Fecha Ingreso:</td>
                                <td style="padding: 0.5rem 0;"><?php echo date('d/m/Y H:i', strtotime($tramite['fecha_ingreso'])); ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.5rem 0; font-weight: 600;">Última Actualización:</td>
                                <td style="padding: 0.5rem 0;"><?php echo date('d/m/Y H:i', strtotime($tramite['fecha_actualizacion'])); ?></td>
                            </tr>
                            <?php if ($tramite['admin_nombre']): ?>
                            <tr>
                                <td style="padding: 0.5rem 0; font-weight: 600;">Admin Asignado:</td>
                                <td style="padding: 0.5rem 0;"><?php echo htmlspecialchars($tramite['admin_nombre']); ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    
                    <div>
                        <h3 style="margin-bottom: 1rem; color: var(--text-primary);">Descripción</h3>
                        <div style="background: var(--bg-secondary); padding: 1rem; border-radius: var(--border-radius); margin-bottom: 1rem;">
                            <?php echo nl2br(htmlspecialchars($tramite['descripcion'])); ?>
                        </div>
                        
                        <?php if ($tramite['archivo_adjunto']): ?>
                        <h3 style="margin-bottom: 1rem; color: var(--text-primary);">Archivo Adjunto</h3>
                        <div style="background: var(--bg-secondary); padding: 1rem; border-radius: var(--border-radius); margin-bottom: 1rem;">
                            <i class="fas fa-file"></i>
                            <a href="../uploads/<?php echo htmlspecialchars($tramite['archivo_adjunto']); ?>" target="_blank">
                                <?php echo htmlspecialchars($tramite['archivo_adjunto']); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($tramite['observaciones']): ?>
                        <h3 style="margin-bottom: 1rem; color: var(--text-primary);">Observaciones</h3>
                        <div style="background: #fff3cd; color: #856404; padding: 1rem; border-radius: var(--border-radius); border: 1px solid #ffeaa7;">
                            <?php echo nl2br(htmlspecialchars($tramite['observaciones'])); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (!empty($seguimiento)): ?>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Historial de Seguimiento</h2>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Comentario</th>
                                <th>Administrador</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($seguimiento as $item): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($item['fecha_cambio'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $item['estado_nuevo'])); ?>">
                                        <?php echo htmlspecialchars($item['estado_nuevo']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($item['comentario'] ?: 'Sin comentarios'); ?></td>
                                <td><?php echo htmlspecialchars($item['admin_nombre'] ?: 'Sistema'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Acciones</h2>
                </div>
                <div class="d-flex gap-md">
                    <button onclick="editarTramite(<?php echo $tramite['id']; ?>)" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Actualizar Estado
                    </button>
                    <a href="mailto:<?php echo htmlspecialchars($tramite['email_remitente']); ?>?subject=Trámite <?php echo htmlspecialchars($tramite['numero_expediente']); ?>" class="btn btn-secondary">
                        <i class="fas fa-envelope"></i> Contactar Remitente
                    </a>
                    <button onclick="window.print()" class="btn btn-secondary">
                        <i class="fas fa-print"></i> Imprimir
                    </button>
                </div>
            </div>
        </main>
    </div>

    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Actualizar Trámite</h3>
                <span class="close" onclick="cerrarModal()">&times;</span>
            </div>
            <form method="POST" action="tramites.php">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="tramite_id" value="<?php echo $tramite['id']; ?>">
                
                <div class="form-group">
                    <label for="edit_estado">Estado</label>
                    <select name="estado" id="edit_estado" required>
                        <option value="Pendiente" <?php echo $tramite['estado'] == 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="En Proceso" <?php echo $tramite['estado'] == 'En Proceso' ? 'selected' : ''; ?>>En Proceso</option>
                        <option value="Resuelto" <?php echo $tramite['estado'] == 'Resuelto' ? 'selected' : ''; ?>>Resuelto</option>
                        <option value="Rechazado" <?php echo $tramite['estado'] == 'Rechazado' ? 'selected' : ''; ?>>Rechazado</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_observaciones">Observaciones</label>
                    <textarea name="observaciones" id="edit_observaciones" rows="4" placeholder="Agregar comentarios sobre el cambio..."><?php echo htmlspecialchars($tramite['observaciones']); ?></textarea>
                </div>
                
                <div class="d-flex gap-md">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <button type="button" onclick="cerrarModal()" class="btn btn-secondary">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .modal {
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: var(--bg-primary);
            margin: 5% auto;
            padding: var(--spacing-xl);
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 500px;
            box-shadow: var(--shadow-lg);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-lg);
        }
        
        .close {
            color: var(--text-light);
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: var(--text-primary);
        }

        @media print {
            .sidebar, .logout-btn, .btn, .modal {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>

    <script>
        function editarTramite(id) {
            document.getElementById('editModal').style.display = 'block';
        }
        
        function cerrarModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
