<?php
include 'conexion.php';

if (isset($conexion) && $conexion instanceof PDO) {
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}

$msg = '';
$error = '';

$horasInicio = [
    '07:00:00' => '07:00 (7-8)',
    '08:00:00' => '08:00 (8-9)',
    '09:00:00' => '09:00 (9-10)',
    '10:00:00' => '10:00 (10-11)',
    '11:00:00' => '11:00 (11-12)',
    '12:00:00' => '12:00 (12-1)',
    '13:00:00' => '13:00 (1-2)',
    '14:00:00' => '14:00 (2-3)',
    '15:00:00' => '15:00 (3-4)',
    '16:00:00' => '16:00 (4-5)',
    '17:00:00' => '17:00 (5-6)',
    '18:00:00' => '18:00 (6-7)',
    '19:00:00' => '19:00 (7-8N)',
    '20:00:00' => '20:00 (8-9N)',
];

$horasFin = [
    '08:00:00' => '08:00',
    '09:00:00' => '09:00',
    '10:00:00' => '10:00',
    '11:00:00' => '11:00',
    '12:00:00' => '12:00',
    '13:00:00' => '13:00',
    '14:00:00' => '14:00',
    '15:00:00' => '15:00',
    '16:00:00' => '16:00',
    '17:00:00' => '17:00',
    '18:00:00' => '18:00',
    '19:00:00' => '19:00',
    '20:00:00' => '20:00',
    '21:00:00' => '21:00',
];

function normalizarHora($hora, $permitidas) {
    $h = trim((string)$hora);
    if ($h === '') {
        return '';
    }
    if (isset($permitidas[$h])) {
        return $h;
    }
    if (preg_match('/^\d{2}:\d{2}$/', $h)) {
        $conSeg = $h . ':00';
        if (isset($permitidas[$conSeg])) {
            return $conSeg;
        }
    }
    return '';
}

$diasDisponibles = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
$romanos = [1=>'I', 2=>'II', 3=>'III', 4=>'IV', 5=>'V', 6=>'VI', 7=>'VII', 8=>'VIII', 9=>'IX', 10=>'X'];

$selCarga  = isset($_POST['id_carga']) ? (int)$_POST['id_carga'] : 0;
$selGrupo  = isset($_POST['nro_grupo']) ? (int)$_POST['nro_grupo'] : 1;
$selDia    = isset($_POST['dia']) ? trim((string)$_POST['dia']) : 'Lunes';
$selInicio = normalizarHora(isset($_POST['hora_inicio']) ? $_POST['hora_inicio'] : '07:00:00', $horasInicio);
if ($selInicio === '') { $selInicio = '07:00:00'; }
$selFin    = normalizarHora(isset($_POST['hora_fin']) ? $_POST['hora_fin'] : '08:00:00', $horasFin);
if ($selFin === '') { $selFin = '08:00:00'; }
$selAmb    = isset($_POST['ambiente']) ? trim((string)$_POST['ambiente']) : '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = isset($_POST['accion']) ? (string)$_POST['accion'] : '';

        if ($accion === 'programar_bloque') {
            $id_carga   = isset($_POST['id_carga']) ? (int)$_POST['id_carga'] : 0;
            $nro_grupo  = isset($_POST['nro_grupo']) ? (int)$_POST['nro_grupo'] : 0;
            $dia        = isset($_POST['dia']) ? trim((string)$_POST['dia']) : '';
            $rawIni     = isset($_POST['hora_inicio']) ? (string)$_POST['hora_inicio'] : '';
            $rawFin     = isset($_POST['hora_fin']) ? (string)$_POST['hora_fin'] : '';
            $horaInicio = normalizarHora($rawIni, $horasInicio);
            $horaFin    = normalizarHora($rawFin, $horasFin);
            $ambiente   = isset($_POST['ambiente']) ? trim((string)$_POST['ambiente']) : '';

            if ($id_carga <= 0 || $nro_grupo <= 0 || !in_array($dia, $diasDisponibles, true)
                || $horaInicio === '' || $horaFin === '' || $ambiente === '') {
                throw new Exception(
                    'Completa la asignación, el grupo, el día, las horas y el ambiente. [Debug: carga=' . $id_carga
                    . ', grupo=' . $nro_grupo
                    . ', dia=' . $dia
                    . ', ini=' . $rawIni
                    . ', fin=' . $rawFin
                    . ', amb=' . $ambiente . ']'
                );
            }

            if ($horaFin <= $horaInicio) {
                throw new Exception('La hora de fin debe ser mayor que la hora de inicio.');
            }

            $st = $conexion->prepare(
                "SELECT id_docente, id_seccion, tipo, grupos FROM carga_lectiva WHERE id_carga = ?"
            );
            $st->execute([$id_carga]);
            $carga = $st->fetch(PDO::FETCH_ASSOC);

            if (!$carga) {
                throw new Exception('La asignación docente seleccionada no existe.');
            }

            if ($nro_grupo > (int)$carga['grupos']) {
                throw new Exception("Esta asignación solo tiene {$carga['grupos']} grupo(s) para {$carga['tipo']}.");
            }

            $st = $conexion->prepare(
                "SELECT COUNT(*) FROM horario_bloque
                 WHERE id_docente = ? AND dia = ? AND hora_inicio < ? AND hora_fin > ?"
            );
            $st->execute([(int)$carga['id_docente'], $dia, $horaFin, $horaInicio]);
            if ((int)$st->fetchColumn() > 0) {
                throw new Exception("Cruce de docente: ya tiene clase el $dia entre " . substr($horaInicio, 0, 5) . " y " . substr($horaFin, 0, 5) . ".");
            }

            $st = $conexion->prepare(
                "SELECT COUNT(*) FROM horario_bloque
                 WHERE UPPER(ambiente) = UPPER(?) AND dia = ? AND hora_inicio < ? AND hora_fin > ?"
            );
            $st->execute([$ambiente, $dia, $horaFin, $horaInicio]);
            if ((int)$st->fetchColumn() > 0) {
                throw new Exception("Cruce de ambiente: $ambiente ya está ocupado el $dia en ese rango horario.");
            }

            $st = $conexion->prepare(
                "INSERT INTO horario_bloque (id_seccion, id_docente, tipo, nro_grupo, dia, hora_inicio, hora_fin, ambiente)
                 VALUES (?,?,?,?,?,?,?,?)"
            );
            $st->execute([
                (int)$carga['id_seccion'],
                (int)$carga['id_docente'],
                $carga['tipo'],
                $nro_grupo,
                $dia,
                $horaInicio,
                $horaFin,
                $ambiente
            ]);
            $msg = 'Bloque horario guardado correctamente.';
            $selCarga = 0;
            $selGrupo = 1;
            $selAmb = '';
        }

        if ($accion === 'quitar_bloque') {
            $st = $conexion->prepare("DELETE FROM horario_bloque WHERE id_bloque = ?");
            $st->execute([(int)$_POST['id_bloque']]);
            $msg = 'Bloque horario eliminado.';
        }
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

$asignaciones = $conexion->query(
    "SELECT cl.id_carga, cl.id_docente, cl.id_seccion, d.apellidos, d.nombres,
            c.nombre AS curso, c.ciclo, s.seccion, s.semestre, cl.tipo, cl.grupos
     FROM carga_lectiva cl
     JOIN docente d ON d.id_docente = cl.id_docente
     JOIN seccion s ON s.id_seccion = cl.id_seccion
     JOIN curso c   ON c.id_curso = s.id_curso
     ORDER BY s.semestre DESC, c.ciclo, d.apellidos, c.nombre"
)->fetchAll(PDO::FETCH_ASSOC);

$bloques = [];
try {
    $bloques = $conexion->query(
        "SELECT hb.id_bloque, hb.dia, hb.hora_inicio, hb.hora_fin, hb.tipo, hb.nro_grupo, hb.ambiente,
                d.apellidos, d.nombres, c.nombre AS curso, c.ciclo, s.seccion, s.semestre
         FROM horario_bloque hb
         JOIN docente d ON d.id_docente = hb.id_docente
         JOIN seccion s ON s.id_seccion = hb.id_seccion
         JOIN curso c   ON c.id_curso = s.id_curso
         ORDER BY s.semestre DESC, c.ciclo, FIELD(hb.dia, 'Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'), hb.hora_inicio"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = $error ?: ('No se pudo leer horario_bloque: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programación de Horarios</title>
    <link rel="icon" type="image/png" href="img/escudo-unt.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css?v=3">
</head>
<body class="pagina-programar">

<div class="app">
<aside class="lateral">
    <div class="brand">
        <img src="img/escudo-unt.png" alt="Escudo de la Universidad Nacional de Trujillo">
        <div>
            <strong>Universidad Nacional de Trujillo</strong>
            <span>Carga horaria docente</span>
        </div>
    </div>
    <nav class="nav-links" aria-label="Navegación principal">
        <a href="index.php">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11 12 3l9 8M5 10v10h5v-6h4v6h5V10"/></svg>
            Inicio
        </a>
        <a href="conexion2.php">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            Buscar docentes
        </a>
        <a href="gestion.php">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4ZM13 7l4 4"/></svg>
            Gestión de carga
        </a>
        <a href="programar_horario.php" class="activo">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M12 13v5M9.5 15.5h5"/></svg>
            Programar horarios
        </a>
        <a href="horario_alumno.php">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5L2 9ZM6 11.5V16c3.5 2.7 8.5 2.7 12 0v-4.5M22 9v6"/></svg>
            Horario alumno
        </a>
        <a href="ver.php">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M10 10v10"/></svg>
            Ver tablas
        </a>
    </nav>
</aside>

<div class="contenido">
    <div class="portada" role="img" aria-label="Vista aérea del campus universitario"></div>

    <header class="letrero">
        <img src="img/escudo-unt.png" alt="">
        <div>
            <h1>Programación de Bloques Horarios</h1>
            <p>Asigna día, rango de horas y aula/laboratorio sobre la carga docente ya registrada</p>
        </div>
    </header>

    <main class="container">
    <?php if ($msg !== '') { ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php } ?>
    <?php if ($error !== '') { ?><div class="err"><?php echo htmlspecialchars($error); ?></div><?php } ?>

    <section class="card">
        <div class="header-row"><div class="titulo"><h2>Nuevo bloque horario</h2></div></div>
        <form method="POST" class="formulario">
            <input type="hidden" name="accion" value="programar_bloque">
            <div class="campos">
            <label class="campo completo">Asignación docente
                <select name="id_carga" required>
                    <option value="">-- elegir asignación --</option>
                    <?php foreach ($asignaciones as $a) {
                        $cRom = isset($romanos[(int)$a['ciclo']]) ? $romanos[(int)$a['ciclo']] : $a['ciclo'];
                        $selected = ($selCarga === (int)$a['id_carga']) ? ' selected' : '';
                    ?>
                        <option value="<?php echo $a['id_carga']; ?>"<?php echo $selected; ?>>
                            <?php echo htmlspecialchars('Ciclo ' . $cRom . ' · ' . $a['apellidos'] . ', ' . $a['nombres'] . ' · ' . $a['curso']
                                . ' (' . $a['semestre'] . ' · Sec. ' . $a['seccion'] . ' · ' . $a['tipo'] . ' x' . $a['grupos'] . ')'); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <label class="campo">N° Grupo
                <input type="number" name="nro_grupo" min="1" value="<?php echo $selGrupo; ?>" required>
            </label>
            <label class="campo">Día
                <select name="dia" required>
                    <?php foreach ($diasDisponibles as $diaOpt) { ?>
                        <option value="<?php echo $diaOpt; ?>"<?php echo $selDia === $diaOpt ? ' selected' : ''; ?>><?php echo $diaOpt; ?></option>
                    <?php } ?>
                </select>
            </label>
            <label class="campo">Inicio
                <select name="hora_inicio" required>
                    <?php foreach ($horasInicio as $val => $etq) { ?>
                        <option value="<?php echo $val; ?>"<?php echo $selInicio === $val ? ' selected' : ''; ?>><?php echo $etq; ?></option>
                    <?php } ?>
                </select>
            </label>
            <label class="campo">Fin
                <select name="hora_fin" required>
                    <?php foreach ($horasFin as $val => $etq) { ?>
                        <option value="<?php echo $val; ?>"<?php echo $selFin === $val ? ' selected' : ''; ?>><?php echo $etq; ?></option>
                    <?php } ?>
                </select>
            </label>
            <label class="campo doble">Ambiente
                <input type="text" name="ambiente" value="<?php echo htmlspecialchars($selAmb); ?>" placeholder="Ej. AULA C 27 o Laboratorio de Computo N°02" required>
            </label>
            </div>
            <div class="acciones"><button type="submit">Guardar bloque</button></div>
        </form>
        <small class="nota">Primero registra la asignación docente en <strong>Gestión de carga</strong>; aquí solo defines cuándo y en qué ambiente se dicta.</small>
    </section>

    <section class="card">
        <div class="header-row"><div class="titulo"><h2>Bloques horarios registrados</h2></div></div>
        <div class="tabla">
            <table>
                <thead>
                    <tr>
                        <th>Semestre</th><th>Ciclo</th><th>Día</th><th>Horario</th><th>Sección</th><th>Curso</th><th>Docente</th><th>Tipo / Grupo</th><th>Ambiente</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bloques)) { ?>
                        <tr><td colspan="10" class="vacio">Aún no hay bloques horarios programados.</td></tr>
                    <?php } foreach ($bloques as $b) {
                        $cRom = isset($romanos[(int)$b['ciclo']]) ? $romanos[(int)$b['ciclo']] : $b['ciclo'];
                        $rango = substr($b['hora_inicio'], 0, 5) . ' - ' . substr($b['hora_fin'], 0, 5);
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($b['semestre']); ?></td>
                            <td><strong><?php echo $cRom; ?></strong></td>
                            <td><?php echo htmlspecialchars($b['dia']); ?></td>
                            <td><?php echo htmlspecialchars($rango); ?></td>
                            <td><?php echo htmlspecialchars($b['seccion']); ?></td>
                            <td><?php echo htmlspecialchars($b['curso']); ?></td>
                            <td><?php echo htmlspecialchars($b['apellidos'] . ', ' . $b['nombres']); ?></td>
                            <td><?php echo htmlspecialchars($b['tipo'] . ' · Grupo ' . $b['nro_grupo']); ?></td>
                            <td><strong><?php echo htmlspecialchars($b['ambiente']); ?></strong></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('¿Quitar este bloque horario?');" style="margin:0;">
                                    <input type="hidden" name="accion" value="quitar_bloque">
                                    <input type="hidden" name="id_bloque" value="<?php echo $b['id_bloque']; ?>">
                                    <button class="rojo" type="submit">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
        <p class="pie">Universidad Nacional de Trujillo</p>
    </main>
</div>
</div>

</body>
</html>