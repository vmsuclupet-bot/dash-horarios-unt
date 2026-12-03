<?php
include 'conexion.php';

$msg = '';
$error = '';

// ---------- ACCIONES ----------
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // 1. Crear sección (calculando grupos de teoría/práctica cada 40 y lab cada 20)
        if (($_POST['accion'] ?? '') === 'seccion') {
            $id_curso = (int)$_POST['id_curso'];
            $semestre = trim($_POST['semestre']);
            $letra    = strtoupper(substr(trim($_POST['seccion']), 0, 1));
            $alumnos  = (int)$_POST['nro_alumnos'];

            if ($id_curso <= 0 || $semestre === '' || $letra === '' || $alumnos <= 0) {
                throw new Exception('Completa todos los campos de la sección.');
            }

            $grupos_tp  = (int)ceil($alumnos / 40);
            $grupos_lab = (int)ceil($alumnos / 20);

            $st = $conexion->prepare(
                "INSERT INTO seccion (id_curso, semestre, seccion, nro_alumnos, grupos_teoria, grupos_practica, grupos_lab)
                 VALUES (?,?,?,?,?,?,?)"
            );
            $st->execute([$id_curso, $semestre, $letra, $alumnos, $grupos_tp, $grupos_tp, $grupos_lab]);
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

// Cálculo directo de validación de carga sin usar v_validacion_carga
$validacion = [];
try {
    // Intenta obtener reglas desde regla_carga si existe
    $reglas = [];
    try {
        $reglas = $conexion->query("SELECT * FROM regla_carga")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ignored) {
        $reglas = [];
    }

    $sqlValidacion = "SELECT d.id_docente,
                             d.apellidos,
                             d.nombres,
                             d.condicion,
                             d.categoria,
                             d.modalidad,
                             d.cargo,
                             d.horas_semanales,
                             COALESCE(lect.horas_lectivas, 0) AS horas_lectivas,
                             COALESCE(nolect.horas_no_lectivas, 0) AS horas_no_lectivas
                      FROM docente d
                      LEFT JOIN (
                          SELECT cl.id_docente,
                                 COALESCE(SUM(cl.grupos * COALESCE(
                                     CASE cl.tipo
                                         WHEN 'Teoría' THEN c.horas_teoria
                                         WHEN 'Práctica' THEN c.horas_practica
                                         WHEN 'Laboratorio' THEN c.horas_lab
                                         ELSE 1
                                     END, 1
                                 )), 0) AS horas_lectivas
                          FROM carga_lectiva cl
                          JOIN seccion s ON s.id_seccion = cl.id_seccion
                          JOIN curso c   ON c.id_curso = s.id_curso
                          GROUP BY cl.id_docente
                      ) lect ON lect.id_docente = d.id_docente
                      LEFT JOIN (
                          SELECT id_docente, COALESCE(SUM(horas), 0) AS horas_no_lectivas
                          FROM carga_no_lectiva
                          GROUP BY id_docente
                      ) nolect ON nolect.id_docente = d.id_docente
                      ORDER BY d.apellidos, d.nombres";

    $filasValidacion = $conexion->query($sqlValidacion)->fetchAll(PDO::FETCH_ASSOC);

    foreach ($filasValidacion as $row) {
        $contrato   = (int)($row['horas_semanales'] ?? 0);
        $lectivas   = (int)($row['horas_lectivas'] ?? 0);
        $noLectivas = (int)($row['horas_no_lectivas'] ?? 0);
        $minimo     = null;

        // Busca regla coincidente por condición/cargo si existen reglas
        foreach ($reglas as $r) {
            $condRegla  = strtolower(trim((string)($r['condicion'] ?? '')));
            $cargoRegla = strtolower(trim((string)($r['cargo'] ?? '')));
            $condDoc    = strtolower(trim((string)($row['condicion'] ?? '')));
            $cargoDoc   = strtolower(trim((string)($row['cargo'] ?? '')));

            if ($cargoRegla !== '' && $cargoRegla === $cargoDoc) {
                $minimo = (int)($r['horas_lectivas_min'] ?? $r['min_lectivas'] ?? 0);
                break;
            }
            if ($minimo === null && $condRegla !== '' && $condRegla === $condDoc) {
                $minimo = (int)($r['horas_lectivas_min'] ?? $r['min_lectivas'] ?? 0);
            }
        }

        // Si no hay regla en tabla, usa contrato como referencia total
        $totalHoras = $lectivas + $noLectivas;
        if ($minimo !== null && $lectivas < $minimo) {
            $estado = "Faltan " . ($minimo - $lectivas) . " h lectivas mín.";
        } elseif ($contrato > 0 && $totalHoras < $contrato) {
            $estado = "Faltan " . ($contrato - $totalHoras) . " h para completar " . $contrato . " h";
        } elseif ($contrato > 0 && $totalHoras > $contrato) {
            $estado = "Excede contrato (" . $totalHoras . " / " . $contrato . " h)";
        } else {
            $estado = 'OK';
        }

        $validacion[] = [
            'id_docente'         => $row['id_docente'],
            'apellidos'          => $row['apellidos'],
            'nombres'            => $row['nombres'],
            'cargo'              => $row['cargo'],
            'horas_lectivas'     => $lectivas,
            'horas_lectivas_min' => $minimo,
            'horas_no_lectivas'  => $noLectivas,
            'estado'             => $estado,
        ];
    }
} catch (PDOException $e) {
    $error = $error ?: ('Error al calcular validación: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de carga horaria</title>
    <link rel="icon" type="image/png" href="img/escudo-unt.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css?v=3">
</head>
<body class="pagina-gestion">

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
        <a href="gestion.php" class="activo">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4ZM13 7l4 4"/></svg>
            Gestión de carga
        </a>
        <a href="programar_horario.php">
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
            <h1>Gestión de carga horaria</h1>
            <p>Crea secciones, asigna docentes y revisa su carga</p>
        </div>
    </header>

    <main class="container">
        <?php if ($msg !== '') { ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php } ?>
        <?php if ($error !== '') { ?><div class="err"><?php echo htmlspecialchars($error); ?></div><?php } ?>

        <!-- 1. Crear sección -->
        <section class="card">
            <div class="header-row"><div class="titulo"><h2>1. Crear sección</h2></div></div>
            <form method="POST" class="formulario">
                <input type="hidden" name="accion" value="seccion">
                <div class="campos">
                    <div class="campo doble">
                        <label for="id_curso">Curso</label>
                        <select id="id_curso" name="id_curso" required>
                    <option value="">-- elegir --</option>
                    <?php foreach ($cursos as $c) { ?>
                        <option value="<?php echo $c['id_curso']; ?>">
                            Ciclo <?php echo $c['ciclo']; ?> · <?php echo htmlspecialchars($c['nombre']); ?>
                        </option>
                    <?php } ?>
                </select>
                    </div>
                    <div class="campo">
                        <label for="semestre">Semestre</label>
                        <input id="semestre" type="text" name="semestre" value="2026-II" required>
                    </div>
                    <div class="campo">
                        <label for="seccion">Sección</label>
                        <input id="seccion" type="text" name="seccion" value="A" maxlength="1" required>
                    </div>
                    <div class="campo">
                        <label for="nro_alumnos">Alumnos</label>
                        <input id="nro_alumnos" type="number" name="nro_alumnos" min="1" required>
                    </div>
                </div>
                <div class="acciones"><button type="submit">Crear sección</button></div>
            </form>
            <small class="nota">Los grupos se calculan solos: teoría y práctica de 40, laboratorio de 20.</small>
        </section>

        <!-- 2. Asignar docente -->
        <section class="card">
            <div class="header-row"><div class="titulo"><h2>2. Asignar docente</h2></div></div>
            <form method="POST" class="formulario">
                <input type="hidden" name="accion" value="asignar">
                <div class="campos">
                    <div class="campo completo">
                        <label for="id_seccion">Sección</label>
                        <select id="id_seccion" name="id_seccion" required>
                    <option value="">-- elegir --</option>
                    <?php foreach ($secciones as $s) { ?>
                        <option value="<?php echo $s['id_seccion']; ?>">
                            <?php echo htmlspecialchars($s['nombre'] . ' · ' . $s['semestre'] . ' · ' . $s['seccion']
                                . ' (' . $s['nro_alumnos'] . ' alumnos: T' . $s['grupos_teoria']
                                . ' P' . $s['grupos_practica'] . ' L' . $s['grupos_lab'] . ')'); ?>
                        </option>
                    <?php } ?>
                </select>
                    </div>
                    <div class="campo doble">
                        <label for="id_docente">Docente</label>
                        <select id="id_docente" name="id_docente" required>
                    <option value="">-- elegir --</option>
                    <?php foreach ($docentes as $d) { ?>
                        <option value="<?php echo $d['id_docente']; ?>">
                            <?php echo htmlspecialchars($d['apellidos'] . ', ' . $d['nombres']); ?>
                        </option>
                    <?php } ?>
                </select>
                    </div>
                    <div class="campo">
                        <label for="tipo">Tipo</label>
                        <select id="tipo" name="tipo">
                    <option>Teoría</option>
                    <option>Práctica</option>
                    <option>Laboratorio</option>
                </select>
                    </div>
                    <div class="campo">
                        <label for="grupos">Grupos</label>
                        <input id="grupos" type="number" name="grupos" min="1" value="1">
                    </div>
                </div>
                <div class="acciones"><button type="submit">Asignar</button></div>
            </form>
        </section>

        <!-- 3. Asignaciones -->
        <section class="card">
            <div class="header-row"><div class="titulo"><h2>3. Asignaciones registradas</h2></div></div>
            <div class="tabla">
            <table>
                <tr><th>Docente</th><th>Curso</th><th>Sec.</th><th>Semestre</th><th>Tipo</th><th>Grupos</th><th></th></tr>
                <?php if (empty($asignaciones)) { ?>
                    <tr><td colspan="7" class="vacio">Aún no hay asignaciones.</td></tr>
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
        </section>

        <!-- 4. Validación -->
        <section class="card">
            <div class="header-row"><div class="titulo"><h2>4. Carga de cada docente</h2></div></div>
            <div class="tabla">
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
        </section>
        <p class="pie">Universidad Nacional de Trujillo</p>
    </main>
</div>
</div>

</body>
</html>
