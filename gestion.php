<?php
include 'conexion.php';

$msg = '';
$error = '';

// ---------- ACCIONES ----------
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // 1. Crear sección
        if (($_POST['accion'] ?? '') === 'seccion') {
            $id_curso = (int)$_POST['id_curso'];
            $semestre = trim($_POST['semestre']);
            $letra    = strtoupper(substr(trim($_POST['seccion']), 0, 1));
            $alumnos  = (int)$_POST['nro_alumnos'];

            if ($id_curso <= 0 || $semestre === '' || $letra === '' || $alumnos <= 0) {
                throw new Exception('Completa todos los campos de la sección.');
            }
            $st = $conexion->prepare(
                "INSERT INTO seccion (id_curso, semestre, seccion, nro_alumnos) VALUES (?,?,?,?)"
            );
            $st->execute([$id_curso, $semestre, $letra, $alumnos]);
            $msg = 'Sección creada correctamente.';
        }

        // 2. Asignar docente
        if (($_POST['accion'] ?? '') === 'asignar') {
            $id_doc  = (int)$_POST['id_docente'];
            $id_sec  = (int)$_POST['id_seccion'];
            $tipo    = $_POST['tipo'] ?? '';
            $grupos  = (int)$_POST['grupos'];

            if (!in_array($tipo, ['Teoría', 'Práctica', 'Laboratorio'], true) || $grupos <= 0) {
                throw new Exception('Revisa el tipo y la cantidad de grupos.');
            }

            // Grupos totales de ese tipo en la sección
            $col = ['Teoría' => 'grupos_teoria', 'Práctica' => 'grupos_practica', 'Laboratorio' => 'grupos_lab'][$tipo];
            $st = $conexion->prepare("SELECT $col FROM seccion WHERE id_seccion = ?");
            $st->execute([$id_sec]);
            $total = (int)$st->fetchColumn();

            // Grupos ya asignados a otros docentes
            $st = $conexion->prepare(
                "SELECT COALESCE(SUM(grupos),0) FROM carga_lectiva WHERE id_seccion = ? AND tipo = ?"
            );
            $st->execute([$id_sec, $tipo]);
            $usados = (int)$st->fetchColumn();

            if ($usados + $grupos > $total) {
                throw new Exception("No alcanzan los grupos: hay $total de $tipo, ya asignados $usados.");
            }

            $st = $conexion->prepare(
                "INSERT INTO carga_lectiva (id_docente, id_seccion, tipo, grupos) VALUES (?,?,?,?)"
            );
            $st->execute([$id_doc, $id_sec, $tipo, $grupos]);
            $msg = 'Docente asignado correctamente.';
        }

        // 3. Quitar una asignación
        if (($_POST['accion'] ?? '') === 'quitar') {
            $st = $conexion->prepare("DELETE FROM carga_lectiva WHERE id_carga = ?");
            $st->execute([(int)$_POST['id_carga']]);
            $msg = 'Asignación eliminada.';
        }
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

// ---------- DATOS PARA LOS FORMULARIOS ----------
$cursos = $conexion->query("SELECT id_curso, codigo, nombre, ciclo FROM curso ORDER BY ciclo, nombre")->fetchAll(PDO::FETCH_ASSOC);
$docentes = $conexion->query("SELECT id_docente, apellidos, nombres FROM docente ORDER BY apellidos")->fetchAll(PDO::FETCH_ASSOC);
$secciones = $conexion->query(
    "SELECT s.id_seccion, c.nombre, s.semestre, s.seccion, s.nro_alumnos,
            s.grupos_teoria, s.grupos_practica, s.grupos_lab
     FROM seccion s JOIN curso c ON c.id_curso = s.id_curso
     ORDER BY s.semestre, c.nombre, s.seccion"
)->fetchAll(PDO::FETCH_ASSOC);

$asignaciones = $conexion->query(
    "SELECT cl.id_carga, d.apellidos, d.nombres, c.nombre AS curso, s.seccion,
            s.semestre, cl.tipo, cl.grupos
     FROM carga_lectiva cl
     JOIN docente d ON d.id_docente = cl.id_docente
     JOIN seccion s ON s.id_seccion = cl.id_seccion
     JOIN curso c   ON c.id_curso = s.id_curso
     ORDER BY d.apellidos, s.semestre"
)->fetchAll(PDO::FETCH_ASSOC);

$validacion = $conexion->query(
    "SELECT id_docente, apellidos, nombres, cargo, horas_lectivas, horas_lectivas_min,
            horas_no_lectivas, estado
     FROM v_validacion_carga ORDER BY apellidos"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de carga horaria</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f4f9; }
        h2, h3 { color: #333; }
        .caja { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 20px;
                box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        label { font-weight: bold; margin-right: 4px; }
        select, input { padding: 7px; margin: 4px 12px 8px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 8px 16px; background: #007BFF; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        button.rojo { background: #b3261e; padding: 4px 10px; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { padding: 8px 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #007BFF; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        .ok { color: #1b7f3b; font-weight: bold; }
        .alerta { color: #b3261e; font-weight: bold; }
        .msg { background: #e3f6e8; color: #1b7f3b; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .err { background: #fde7e9; color: #b3261e; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        a { color: #007BFF; }
    </style>
</head>
<body>

<h2>Gestión de carga horaria</h2>
<p><a href="ver.php">Ver tablas</a> · <a href="conexion2.php">Buscar docentes</a></p>

<?php if ($msg !== '') { ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php } ?>
<?php if ($error !== '') { ?><div class="err"><?php echo htmlspecialchars($error); ?></div><?php } ?>

<!-- 1. Crear sección -->
<div class="caja">
    <h3>1. Crear sección</h3>
    <form method="POST">
        <input type="hidden" name="accion" value="seccion">
        <label>Curso:</label>
        <select name="id_curso" required>
            <option value="">-- elegir --</option>
            <?php foreach ($cursos as $c) { ?>
                <option value="<?php echo $c['id_curso']; ?>">
                    Ciclo <?php echo $c['ciclo']; ?> · <?php echo htmlspecialchars($c['nombre']); ?>
                </option>
            <?php } ?>
        </select>
        <label>Semestre:</label>
        <input type="text" name="semestre" value="2026-II" size="8" required>
        <label>Sección:</label>
        <input type="text" name="seccion" value="A" size="2" maxlength="1" required>
        <label>Alumnos:</label>
        <input type="number" name="nro_alumnos" min="1" required style="width:80px;">
        <button type="submit">Crear sección</button>
    </form>
    <small>Los grupos se calculan solos: teoría y práctica de 40, laboratorio de 20.</small>
</div>

<!-- 2. Asignar docente -->
<div class="caja">
    <h3>2. Asignar docente</h3>
    <form method="POST">
        <input type="hidden" name="accion" value="asignar">
        <label>Sección:</label>
        <select name="id_seccion" required>
            <option value="">-- elegir --</option>
            <?php foreach ($secciones as $s) { ?>
                <option value="<?php echo $s['id_seccion']; ?>">
                    <?php echo htmlspecialchars($s['nombre'] . ' · ' . $s['semestre'] . ' · ' . $s['seccion']
                        . ' (' . $s['nro_alumnos'] . ' alumnos: T' . $s['grupos_teoria']
                        . ' P' . $s['grupos_practica'] . ' L' . $s['grupos_lab'] . ')'); ?>
                </option>
            <?php } ?>
        </select>
        <label>Docente:</label>
        <select name="id_docente" required>
            <option value="">-- elegir --</option>
            <?php foreach ($docentes as $d) { ?>
                <option value="<?php echo $d['id_docente']; ?>">
                    <?php echo htmlspecialchars($d['apellidos'] . ', ' . $d['nombres']); ?>
                </option>
            <?php } ?>
        </select>
        <label>Tipo:</label>
        <select name="tipo">
            <option>Teoría</option>
            <option>Práctica</option>
            <option>Laboratorio</option>
        </select>
        <label>Grupos:</label>
        <input type="number" name="grupos" min="1" value="1" style="width:60px;">
        <button type="submit">Asignar</button>
    </form>
</div>

<!-- 3. Asignaciones -->
<div class="caja">
    <h3>3. Asignaciones registradas</h3>
    <table>
        <tr><th>Docente</th><th>Curso</th><th>Sec.</th><th>Semestre</th><th>Tipo</th><th>Grupos</th><th></th></tr>
        <?php if (empty($asignaciones)) { ?>
            <tr><td colspan="7">Aún no hay asignaciones.</td></tr>
        <?php } foreach ($asignaciones as $a) { ?>
            <tr>
                <td><?php echo htmlspecialchars($a['apellidos'] . ', ' . $a['nombres']); ?></td>
                <td><?php echo htmlspecialchars($a['curso']); ?></td>
                <td><?php echo htmlspecialchars($a['seccion']); ?></td>
                <td><?php echo htmlspecialchars($a['semestre']); ?></td>
                <td><?php echo htmlspecialchars($a['tipo']); ?></td>
                <td><?php echo (int)$a['grupos']; ?></td>
                <td>
                    <form method="POST" onsubmit="return confirm('¿Quitar esta asignación?');" style="margin:0;">
                        <input type="hidden" name="accion" value="quitar">
                        <input type="hidden" name="id_carga" value="<?php echo $a['id_carga']; ?>">
                        <button class="rojo" type="submit">Quitar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<!-- 4. Validación -->
<div class="caja">
    <h3>4. Carga de cada docente</h3>
    <table>
        <tr><th>Código</th><th>Docente</th><th>Cargo</th><th>Lectivas</th><th>Mínimo</th><th>No lectivas</th><th>Estado</th></tr>
        <?php foreach ($validacion as $v) {
            $clase = $v['estado'] === 'OK' ? 'ok' : 'alerta'; ?>
            <tr>
                <td><?php echo (int)$v['id_docente']; ?></td>
                <td><?php echo htmlspecialchars($v['apellidos'] . ', ' . $v['nombres']); ?></td>
                <td><?php echo htmlspecialchars($v['cargo'] ?? ''); ?></td>
                <td><?php echo (int)$v['horas_lectivas']; ?></td>
                <td><?php echo htmlspecialchars((string)($v['horas_lectivas_min'] ?? '-')); ?></td>
                <td><?php echo (int)$v['horas_no_lectivas']; ?></td>
                <td class="<?php echo $clase; ?>"><?php echo htmlspecialchars($v['estado']); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>