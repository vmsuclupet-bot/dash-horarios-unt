<?php
include 'conexion.php';

// Solo estas tablas/vistas se pueden consultar (lista blanca por seguridad)
$permitidas = [
    'docente'            => 'Docentes',
    'curso'              => 'Cursos (malla)',
    'sede'               => 'Sedes',
    'seccion'            => 'Secciones',
    'carga_lectiva'      => 'Carga lectiva',
    'carga_no_lectiva'   => 'Carga no lectiva',
    'regla_carga'        => 'Reglas de horas',
    'v_horas_seccion'    => 'Horas por sección',
    'v_carga_docente'    => 'Carga por docente',
    'v_validacion_carga' => 'Validación de carga',
];

$tabla = $_GET['t'] ?? 'docente';
if (!array_key_exists($tabla, $permitidas)) {
    $tabla = 'docente';
}

$filas = [];
$columnas = [];
$error = '';

try {
    // $tabla viene de la lista blanca, por eso es seguro usarla aquí
    $stmt = $conexion->query("SELECT * FROM `$tabla`");
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($filas)) {
        $columnas = array_keys($filas[0]);
    }
} catch (PDOException $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Carga Horaria</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f9; }
        h2 { color: #333; }
        .menu a { display: inline-block; padding: 8px 14px; margin: 3px 3px 3px 0;
                  background: #e2e6ea; color: #333; text-decoration: none; border-radius: 4px; }
        .menu a.activo { background: #007BFF; color: #fff; }
        .menu span { font-size: 12px; color: #666; margin-right: 8px; }
        #filtro { padding: 8px; margin: 15px 0; width: 280px; border: 1px solid #ccc; border-radius: 4px; }
        .tabla { overflow-x: auto; }
        table { border-collapse: collapse; background: #fff; width: 100%; }
        th, td { padding: 8px 10px; border: 1px solid #ddd; text-align: left; white-space: nowrap; }
        th { background: #007BFF; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        .ok { color: #1b7f3b; font-weight: bold; }
        .alerta { color: #b3261e; font-weight: bold; }
        .error { background: #fde7e9; padding: 10px; border-radius: 4px; color: #b3261e; }
    </style>
</head>
<body>

<h2>Sistema de Carga Horaria</h2>

<div class="menu">
    <?php foreach ($permitidas as $clave => $titulo) { ?>
        <a href="?t=<?php echo $clave; ?>"
           class="<?php echo $clave === $tabla ? 'activo' : ''; ?>">
            <?php echo htmlspecialchars($titulo); ?>
        </a>
    <?php } ?>
</div>

<h3><?php echo htmlspecialchars($permitidas[$tabla]); ?>
    <small style="color:#666;">(<?php echo count($filas); ?> registros)</small>
</h3>

<?php if ($error !== '') { ?>
    <div class="error">Error al consultar: <?php echo htmlspecialchars($error); ?></div>
<?php } else { ?>

    <input type="text" id="filtro" placeholder="Filtrar en esta tabla...">

    <div class="tabla">
    <table id="datos">
        <?php if (!empty($filas)) { ?>
            <tr>
                <?php foreach ($columnas as $c) { ?>
                    <th><?php echo htmlspecialchars($c); ?></th>
                <?php } ?>
            </tr>
            <?php foreach ($filas as $f) { ?>
                <tr>
                    <?php foreach ($f as $valor) {
                        $texto = (string)($valor ?? '');
                        $clase = '';
                        if ($texto === 'OK') $clase = 'ok';
                        elseif (strpos($texto, 'Faltan') === 0 || strpos($texto, 'El total') === 0) $clase = 'alerta';
                    ?>
                        <td class="<?php echo $clase; ?>"><?php echo htmlspecialchars($texto); ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr><td>No hay registros en esta tabla.</td></tr>
        <?php } ?>
    </table>
    </div>

<?php } ?>

<script>
// Filtro rápido: oculta las filas que no contienen el texto escrito
document.getElementById('filtro')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#datos tr').forEach((tr, i) => {
        if (i === 0) return; // encabezado
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

</body>
</html>