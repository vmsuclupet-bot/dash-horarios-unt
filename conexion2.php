<?php
include 'conexion.php';

$busqueda_id = trim($_GET['id_codigo'] ?? '');
$busqueda_apellidos = trim($_GET['apellidos'] ?? '');
$busqueda_dni = trim($_GET['dni'] ?? '');

$docentes = [];

try {
    $sql = "SELECT d.*, s.nombre AS sede
            FROM docente d
            JOIN sede s ON s.id_sede = d.id_sede
            WHERE 1=1";
    $params = [];

    if ($busqueda_id !== '') {
        $sql .= " AND d.id_docente LIKE ?";
        $params[] = "%$busqueda_id%";
    }
    if ($busqueda_apellidos !== '') {
        $sql .= " AND d.apellidos LIKE ?";
        $params[] = "%$busqueda_apellidos%";
    }
    if ($busqueda_dni !== '') {
        $sql .= " AND d.dni LIKE ?";
        $params[] = "%$busqueda_dni%";
    }
    $sql .= " ORDER BY d.apellidos";

    $stmt = $conexion->prepare($sql);
    $stmt->execute($params);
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
    <title>Lista y Búsqueda de Docentes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        h2 { color: #333; }
        .form-busqueda { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-busqueda label { margin-right: 5px; font-weight: bold; }
        .form-busqueda input { padding: 8px; margin-right: 15px; border: 1px solid #ddd; border-radius: 4px; }
        .form-busqueda button { padding: 8px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-limpiar { background-color: #6c757d; text-decoration: none; color: white; padding: 8px 15px; border-radius: 4px; display: inline-block; }
        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007BFF; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

    <h2>Gestión de Docentes</h2>

    <div class="form-busqueda">
        <form method="GET" action="">
            <label>Código IBM:</label>
            <input type="text" name="id_codigo" value="<?php echo htmlspecialchars($busqueda_id); ?>">
            <label>Apellidos:</label>
            <input type="text" name="apellidos" value="<?php echo htmlspecialchars($busqueda_apellidos); ?>">
            <label>DNI:</label>
            <input type="text" name="dni" value="<?php echo htmlspecialchars($busqueda_dni); ?>">
            <div style="margin-top: 15px;">
                <button type="submit">Buscar</button>
                <a href="?" class="btn-limpiar">Mostrar Todos</a>
            </div>
        </form>
    </div>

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
                <td colspan="10" style="text-align: center;">No se encontraron docentes con esos criterios.</td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>