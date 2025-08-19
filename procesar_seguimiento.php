<?php
require_once 'admin/config/database.php';

$resultado = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $numero_expediente = trim($_POST['expediente']);
    
    if (!empty($numero_expediente)) {
        $query = "SELECT * FROM tramites_mesa_partes WHERE numero_expediente = ? ORDER BY fecha_ingreso DESC";
        $stmt = $db->prepare($query);
        $stmt->execute([$numero_expediente]);
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($resultado)) {
            $error = 'No se encontró ningún trámite con el número de expediente: ' . htmlspecialchars($numero_expediente);
        }
    } else {
        $error = 'Por favor ingrese el número de expediente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de Búsqueda - Municipalidad de Lambayeque</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="seguimiento.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="IMG/logo1.png" alt="Escudo de Lambayeque" class="logo">
            <h1>Municipalidad Provincial de Lambayeque</h1>
        </div>

        <div class="title-section">
            <h2>Estado de tu Trámite</h2>
        </div>

        <?php if ($error): ?>
            <div style="background: #fef2f2; color: #dc2626; padding: 1rem; border-radius: 0.5rem; margin: 1rem 0;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($resultado): ?>
            <div style="background: white; padding: 2rem; border-radius: 0.5rem; margin: 1rem 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <?php foreach ($resultado as $tramite): ?>
                    <div style="border: 1px solid #e2e8f0; padding: 1.5rem; margin-bottom: 1rem; border-radius: 0.5rem;">
                        <h3 style="color: #2563eb; margin-bottom: 1rem;">Expediente: <?php echo htmlspecialchars($tramite['numero_expediente']); ?></h3>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                            <div>
                                <strong>Tipo:</strong> <?php echo htmlspecialchars($tramite['tipo_documento']); ?><br>
                                <strong>Asunto:</strong> <?php echo htmlspecialchars($tramite['asunto']); ?><br>
                                <strong>Remitente:</strong> <?php echo htmlspecialchars($tramite['remitente']); ?>
                            </div>
                            <div>
                                <strong>Estado:</strong> 
                                <span style="background: <?php 
                                    echo $tramite['estado'] == 'Pendiente' ? '#fef3c7; color: #d97706' : 
                                        ($tramite['estado'] == 'En Proceso' ? '#dbeafe; color: #2563eb' : 
                                        ($tramite['estado'] == 'Resuelto' ? '#dcfce7; color: #16a34a' : '#fecaca; color: #dc2626')); 
                                ?>; padding: 0.25rem 0.5rem; border-radius: 1rem; font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($tramite['estado']); ?>
                                </span><br>
                                <strong>Fecha Ingreso:</strong> <?php echo date('d/m/Y H:i', strtotime($tramite['fecha_ingreso'])); ?><br>
                                <strong>Última Actualización:</strong> <?php echo date('d/m/Y H:i', strtotime($tramite['fecha_actualizacion'])); ?>
                            </div>
                        </div>
                        <?php if ($tramite['descripcion']): ?>
                            <div style="margin-top: 1rem;">
                                <strong>Descripción:</strong><br>
                                <?php echo nl2br(htmlspecialchars($tramite['descripcion'])); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($tramite['observaciones']): ?>
                            <div style="margin-top: 1rem; background: #f8fafc; padding: 1rem; border-radius: 0.5rem;">
                                <strong>Observaciones:</strong><br>
                                <?php echo nl2br(htmlspecialchars($tramite['observaciones'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div style="text-align: center; margin: 2rem 0;">
            <a href="seguimiento.html" style="background: #2563eb; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 0.5rem;">Nueva Búsqueda</a>
            <a href="indexx.html" style="background: #64748b; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 0.5rem; margin-left: 1rem;">Volver al Inicio</a>
        </div>

        <div class="footer">
            <p>Lambayeque ciudad evocadora, benemérita y generosa — Capital del turismo</p>
            <div class="links">
                <a href="mesapartee.html">Libro de reclamaciones</a> |
                <a href="https://munilambayeque.gob.pe">Municipalidad provincial de Lambayeque</a> |
                <a href="https://www.transparencia.gob.pe">Portal de transparencia</a>
            </div>
            <p>© 2025 Municipalidad Provincial de Lambayeque – Derechos Reservados.</p>
        </div>
    </div>
</body>
</html>
