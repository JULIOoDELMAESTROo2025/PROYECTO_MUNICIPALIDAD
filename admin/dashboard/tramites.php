<?php
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'update_status') {
        $tramite_id = $_POST['tramite_id'];
        $nuevo_estado = $_POST['estado'];
        $observaciones = $_POST['observaciones'];
        
        $query = "UPDATE tramites_mesa_partes SET estado = ?, observaciones = ?, admin_asignado = ? WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$nuevo_estado, $observaciones, $_SESSION['admin_id'], $tramite_id]);
        
        $query = "INSERT INTO seguimiento_tramites (tramite_id, estado_nuevo, comentario, admin_id) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$tramite_id, $nuevo_estado, $observaciones, $_SESSION['admin_id']]);
        
        $success_message = 'Trámite actualizado correctamente';
    }
}

$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$filtro_busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';

$where_conditions = [];
$params = [];

if (!empty($filtro_estado)) {
    $where_conditions[] = "estado = ?";
    $params[] = $filtro_estado;
}

if (!empty($filtro_busqueda)) {
    $where_conditions[] = "(numero_expediente LIKE ? OR remitente LIKE ? OR asunto LIKE ?)";
    $params[] = "%$filtro_busqueda%";
    $params[] = "%$filtro_busqueda%";
    $params[] = "%$filtro_busqueda%";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

$query = "SELECT * FROM tramites_mesa_partes $where_clause ORDER BY fecha_ingreso DESC";
$stmt = $db->prepare($query);
$stmt->execute($params);
$tramites = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Trámites - Admin</title>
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
                <h1 class="content-title">Gestión de Trámites</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </header>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <div class="card">
                <form method="GET" class="d-flex gap-md align-center">
                    <div class="form-group" style="margin-bottom: 0;">
                        <select name="estado">
                            <option value="">Todos los estados</option>
                            <option value="Pendiente" <?php echo $filtro_estado == 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="En Proceso" <?php echo $filtro_estado == 'En Proceso' ? 'selected' : ''; ?>>En Proceso</option>
                            <option value="Resuelto" <?php echo $filtro_estado == 'Resuelto' ? 'selected' : ''; ?>>Resuelto</option>
                            <option value="Rechazado" <?php echo $filtro_estado == 'Rechazado' ? 'selected' : ''; ?>>Rechazado</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0; flex: 1;">
                        <input type="text" name="busqueda" placeholder="Buscar por expediente, remitente o asunto..." 
                               value="<?php echo htmlspecialchars($filtro_busqueda); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="tramites.php" class="btn btn-secondary">Limpiar</a>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Trámites (<?php echo count($tramites); ?>)</h2>
                </div>
                
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Expediente</th>
                                <th>Tipo</th>
                                <th>Asunto</th>
                                <th>Remitente</th>
                                <th>Estado</th>
                                <th>Fecha Ingreso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tramites as $tramite): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($tramite['numero_expediente']); ?></strong></td>
                                <td><?php echo htmlspecialchars($tramite['tipo_documento']); ?></td>
                                <td><?php echo htmlspecialchars(substr($tramite['asunto'], 0, 50)) . (strlen($tramite['asunto']) > 50 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($tramite['remitente']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $tramite['estado'])); ?>">
                                        <?php echo htmlspecialchars($tramite['estado']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($tramite['fecha_ingreso'])); ?></td>
                                <td>
                                    <button onclick="editarTramite(<?php echo $tramite['id']; ?>)" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="verDetalle(<?php echo $tramite['id']; ?>)" class="btn btn-sm btn-secondary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="tramite_id" id="edit_tramite_id">
                
                <div class="form-group">
                    <label for="edit_estado">Estado</label>
                    <select name="estado" id="edit_estado" required>
                        <option value="Pendiente">Pendiente</option>
                        <option value="En Proceso">En Proceso</option>
                        <option value="Resuelto">Resuelto</option>
                        <option value="Rechazado">Rechazado</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_observaciones">Observaciones</label>
                    <textarea name="observaciones" id="edit_observaciones" rows="4"></textarea>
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
    </style>

    <script>
        function editarTramite(id) {
            document.getElementById('edit_tramite_id').value = id;
            document.getElementById('editModal').style.display = 'block';
        }
        
        function verDetalle(id) {
            window.open('detalle_tramite.php?id=' + id, '_blank');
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
