<?php
// Solo la conexión (conexion.php no dibuja HTML)
include 'conexion.php';

$docentes = [];

try {
    $stmt = $conexion->prepare(
        "SELECT d.*, s.nombre AS sede
         FROM docente d
         JOIN sede s ON s.id_sede = d.id_sede
         ORDER BY d.apellidos"
    );
    $stmt->execute();
    $docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al consultar los datos: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Docentes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007BFF; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

    <h2>Lista de Docentes Registrados</h2>
    <p><a href="conexion2.php">Ir a búsqueda de docentes</a></p>

    <table>
        <tr>
            <th>Código</th>
            <th>Apellidos</th>
            <th>Nombres</th>
            <th>Condición</th>
            <th>Categoría</th>
            <th>Modalidad</th>
            <th>Horas</th>
            <th>Cargo</th>
            <th>Sede</th>
            <th>DNI</th>
        </tr>
        <?php if (!empty($docentes)) { ?>
            <?php foreach ($docentes as $doc) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($doc['id_docente'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['apellidos'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['nombres'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['condicion'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['categoria'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['modalidad'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['horas_semanales'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['cargo'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['sede'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($doc['dni'] ?? ''); ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="10" style="text-align: center;">No hay docentes registrados.</td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>