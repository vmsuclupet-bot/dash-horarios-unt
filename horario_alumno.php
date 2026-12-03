<?php
include 'conexion.php';

$semestre   = strtoupper(trim($_GET['semestre'] ?? '2026-II'));
$esImpar    = (substr($semestre, -2) === '-I');
$ciclosTab  = $esImpar
    ? [1 => 'I', 3 => 'III', 5 => 'V', 7 => 'VII', 9 => 'IX']
    : [2 => 'II', 4 => 'IV', 6 => 'VI', 8 => 'VIII', 10 => 'X'];

$cicloDefault = $esImpar ? '5' : '6';
$cicloParam   = strtoupper(trim($_GET['ciclo'] ?? $cicloDefault));
$seccionSel   = strtoupper(trim($_GET['seccion'] ?? 'A'));
$inicioCiclo  = trim($_GET['inicio'] ?? ($esImpar ? '04 mayo 2026' : '24 agosto 2026'));
$terminoCiclo = trim($_GET['termino'] ?? ($esImpar ? '28 de agosto del 2026' : '19 de diciembre del 2026'));

$mapaRomanoNum = ['I'=>1,'II'=>2,'III'=>3,'IV'=>4,'V'=>5,'VI'=>6,'VII'=>7,'VIII'=>8,'IX'=>9,'X'=>10];
if (isset($mapaRomanoNum[$cicloParam])) {
    $cicloNum = $mapaRomanoNum[$cicloParam];
} elseif (ctype_digit($cicloParam)) {
    $cicloNum = (int)$cicloParam;
} else {
    $cicloNum = 0; // REPETICION
}

$romanos = [1=>'I', 2=>'II', 3=>'III', 4=>'IV', 5=>'V', 6=>'VI', 7=>'VII', 8=>'VIII', 9=>'IX', 10=>'X'];
$cicloEtiqueta = $cicloNum > 0 ? ($romanos[$cicloNum] ?? (string)$cicloNum) : 'REPETICIÓN';

$paleta = [
    1 => ['bg' => '#fef08a', 'border' => '#ca8a04', 'fg' => '#713f12'],
    2 => ['bg' => '#fed7aa', 'border' => '#ea580c', 'fg' => '#7c2d12'],
    3 => ['bg' => '#dcfce7', 'border' => '#16a34a', 'fg' => '#14532d'],
    4 => ['bg' => '#fce7f3', 'border' => '#db2777', 'fg' => '#831843'],
    5 => ['bg' => '#e2e8f0', 'border' => '#475569', 'fg' => '#1e293b'],
    6 => ['bg' => '#dbeafe', 'border' => '#2563eb', 'fg' => '#1e3a8a'],
    7 => ['bg' => '#f3e8ff', 'border' => '#9333ea', 'fg' => '#581c87'],
    8 => ['bg' => '#ccfbf1', 'border' => '#0d9488', 'fg' => '#134e4a'],
];

$filasResumen = [];
$mapaCursoNum = [];
$mapaCursoNombre = [];
$celdasInicio = [];
$celdasOcupadas = [];

$horasLista = [7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
$etiquetasHora = [
    7 => '7-8', 8 => '8-9', 9 => '9-10', 10 => '10-11', 11 => '11-12', 12 => '12-1',
    13 => '1-2', 14 => '2-3', 15 => '3-4', 16 => '4-5', 17 => '5-6', 18 => '6-7', 19 => '7-8', 20 => '8-9'
];
$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

try {
    if ($cicloNum > 0) {
        $sqlCursos = "SELECT c.id_curso, c.codigo, c.nombre AS curso, c.ciclo,
                             c.horas_teoria, c.horas_practica, c.horas_lab,
                             s.id_seccion, s.seccion, s.semestre,
                             COALESCE(SUM(cl.grupos), 0) AS grupos_asignados,
                             GROUP_CONCAT(DISTINCT UPPER(CONCAT(d.nombres, ' ', d.apellidos)) SEPARATOR ' / ') AS docentes
                      FROM seccion s
                      JOIN curso c ON c.id_curso = s.id_curso
                      LEFT JOIN carga_lectiva cl ON cl.id_seccion = s.id_seccion
                      LEFT JOIN docente d ON d.id_docente = cl.id_docente
                      WHERE c.ciclo = ? AND UPPER(s.seccion) = ? AND UPPER(s.semestre) = ?
                      GROUP BY c.id_curso, c.codigo, c.nombre, c.ciclo, c.horas_teoria, c.horas_practica, c.horas_lab,
                               s.id_seccion, s.seccion, s.semestre
                      ORDER BY c.nombre";
        $st = $conexion->prepare($sqlCursos);
        $st->execute([$cicloNum, $seccionSel, $semestre]);
    } else {
        $modFiltro = $esImpar ? 0 : 1;
        $sqlCursos = "SELECT c.id_curso, c.codigo, c.nombre AS curso, c.ciclo,
                             c.horas_teoria, c.horas_practica, c.horas_lab,
                             s.id_seccion, s.seccion, s.semestre,
                             COALESCE(SUM(cl.grupos), 0) AS grupos_asignados,
                             GROUP_CONCAT(DISTINCT UPPER(CONCAT(d.nombres, ' ', d.apellidos)) SEPARATOR ' / ') AS docentes
                      FROM seccion s
                      JOIN curso c ON c.id_curso = s.id_curso
                      LEFT JOIN carga_lectiva cl ON cl.id_seccion = s.id_seccion
                      LEFT JOIN docente d ON d.id_docente = cl.id_docente
                      WHERE (c.ciclo % 2) = ? AND UPPER(s.seccion) = ? AND UPPER(s.semestre) = ?
                      GROUP BY c.id_curso, c.codigo, c.nombre, c.ciclo, c.horas_teoria, c.horas_practica, c.horas_lab,
                               s.id_seccion, s.seccion, s.semestre
                      ORDER BY c.ciclo, c.nombre";
        $st = $conexion->prepare($sqlCursos);
        $st->execute([$modFiltro, $seccionSel, $semestre]);
    }

    $rowsCursos = $st->fetchAll(PDO::FETCH_ASSOC);

    $idx = 1;
    foreach ($rowsCursos as $rc) {
        $t = (int)($rc['horas_teoria'] ?? 0);
        $p = (int)($rc['horas_practica'] ?? 0);
        $l = (int)($rc['horas_lab'] ?? 0);
        $g = (int)($rc['grupos_asignados'] ?? 0);
        $idCurso = (int)$rc['id_curso'];

        $filasResumen[] = [
            'num'     => $idx,
            'docente' => $rc['docentes'] ?: 'POR ASIGNAR',
            'curso'   => $rc['curso'],
            't'       => $t,
            'p'       => $p,
            'l'       => $l,
            'g'       => $g > 0 ? $g : '',
            'total'   => $t + $p + $l,
            'depto'   => 'Informática',
        ];
        $mapaCursoNum[$idCurso] = $idx;
        $mapaCursoNombre[$idCurso] = $rc['curso'];
        $idx++;
    }

    if ($cicloNum > 0) {
        $sqlBloques = "SELECT hb.dia, hb.hora_inicio, hb.hora_fin, hb.tipo, hb.nro_grupo, hb.ambiente,
                              c.id_curso, c.nombre AS curso
                       FROM horario_bloque hb
                       JOIN seccion s ON s.id_seccion = hb.id_seccion
                       JOIN curso c   ON c.id_curso = s.id_curso
                       WHERE c.ciclo = ? AND UPPER(s.seccion) = ? AND UPPER(s.semestre) = ?
                       ORDER BY hb.hora_inicio";
        $stB = $conexion->prepare($sqlBloques);
        $stB->execute([$cicloNum, $seccionSel, $semestre]);
    } else {
        $modFiltro = $esImpar ? 0 : 1;
        $sqlBloques = "SELECT hb.dia, hb.hora_inicio, hb.hora_fin, hb.tipo, hb.nro_grupo, hb.ambiente,
                              c.id_curso, c.nombre AS curso
                       FROM horario_bloque hb
                       JOIN seccion s ON s.id_seccion = hb.id_seccion
                       JOIN curso c   ON c.id_curso = s.id_curso
                       WHERE (c.ciclo % 2) = ? AND UPPER(s.seccion) = ? AND UPPER(s.semestre) = ?
                       ORDER BY hb.hora_inicio";
        $stB = $conexion->prepare($sqlBloques);
        $stB->execute([$modFiltro, $seccionSel, $semestre]);
    }

    $bloquesDb = $stB->fetchAll(PDO::FETCH_ASSOC);

    $bloquesPorDia = [];
    foreach ($bloquesDb as $b) {
        $hIni = (int)substr($b['hora_inicio'], 0, 2);
        $hFin = (int)substr($b['hora_fin'], 0, 2);
        $idCurso = (int)$b['id_curso'];
        $numCurso = $mapaCursoNum[$idCurso] ?? 1;

        $subTipo = strtoupper($b['tipo']);
        if ((int)$b['nro_grupo'] > 1 || $b['tipo'] === 'Laboratorio') {
            $subTipo .= ' · GRUPO ' . (int)$b['nro_grupo'];
        }

        $bloquesPorDia[$b['dia']][] = [
            'ini'    => $hIni,
            'fin'    => max($hIni + 1, $hFin),
            'num'    => $numCurso,
            'curso'  => $mapaCursoNombre[$idCurso] ?? $b['curso'],
            'sub'    => $subTipo,
            'amb'    => strtoupper($b['ambiente']),
            'rango'  => substr($b['hora_inicio'], 0, 5) . ' - ' . substr($b['hora_fin'], 0, 5),
            'grupo'  => (int)$b['nro_grupo'],
        ];
    }

    // Los bloques que se cruzan en un mismo día comparten celda, así ninguno se pierde
    foreach ($bloquesPorDia as $dia => $lista) {
        usort($lista, function ($x, $y) {
            return [$x['ini'], $x['num'], $x['grupo']] <=> [$y['ini'], $y['num'], $y['grupo']];
        });

        $inicio = 0;
        $fin = 0;
        foreach ($lista as $item) {
            if ($item['ini'] >= $fin) {
                $inicio = $item['ini'];
                $fin = $item['fin'];
            } else {
                $fin = max($fin, $item['fin']);
            }

            $celdasInicio[$inicio][$dia]['rowspan'] = $fin - $inicio;
            $celdasInicio[$inicio][$dia]['bloques'][] = $item;

            for ($h = $inicio + 1; $h < $fin; $h++) {
                $celdasOcupadas[$h][$dia] = true;
            }
        }
    }
} catch (PDOException $ignored) {
}

$anioTexto = explode('-', $semestre)[0] ?? '2026';
$semRomano = explode('-', $semestre)[1] ?? 'II';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horario <?php echo htmlspecialchars($semestre); ?> · Ciclo <?php echo htmlspecialchars($cicloEtiqueta); ?></title>
    <link rel="icon" type="image/png" href="img/escudo-unt.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css?v=4">
</head>
<body class="pagina-alumno">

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
        <a href="programar_horario.php">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M12 13v5M9.5 15.5h5"/></svg>
            Programar horarios
        </a>
        <a href="horario_alumno.php" class="activo">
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
            <h1>Horarios <?php echo htmlspecialchars($semestre); ?> · Ingeniería Informática (Valle)</h1>
            <p>Universidad Nacional de Trujillo</p>
        </div>
        <button class="btn-print" onclick="window.print()">Imprimir / PDF</button>
    </header>

    <main class="container">
    <div class="toolbar">
        <form method="GET">
            <input type="hidden" name="ciclo" value="<?php echo htmlspecialchars($cicloParam); ?>">
            <label><strong>Semestre:</strong>
                <input type="text" name="semestre" value="<?php echo htmlspecialchars($semestre); ?>" style="width:85px;">
            </label>
            <label><strong>Sección:</strong>
                <input type="text" name="seccion" value="<?php echo htmlspecialchars($seccionSel); ?>" maxlength="1" style="width:45px;">
            </label>
            <label><strong>Inicio:</strong>
                <input type="text" name="inicio" value="<?php echo htmlspecialchars($inicioCiclo); ?>" style="width:130px;">
            </label>
            <label><strong>Término:</strong>
                <input type="text" name="termino" value="<?php echo htmlspecialchars($terminoCiclo); ?>" style="width:165px;">
            </label>
            <button class="apply" type="submit">Aplicar</button>
        </form>
        <span class="regimen">
            Régimen: <strong><?php echo $esImpar ? 'Semestre Impar (I, III, V, VII, IX)' : 'Semestre Par (II, IV, VI, VIII, X)'; ?></strong>
        </span>
    </div>

    <div class="ciclo-tabs">
        <?php foreach ($ciclosTab as $numC => $romC) {
            $activo = ($cicloNum === $numC) ? 'activo' : '';
            $url = '?semestre=' . urlencode($semestre) . '&ciclo=' . $numC . '&seccion=' . urlencode($seccionSel);
        ?>
            <a href="<?php echo $url; ?>" class="<?php echo $activo; ?>">Ciclo <?php echo $romC; ?></a>
        <?php } ?>
        <a href="?semestre=<?php echo urlencode($semestre); ?>&ciclo=REPETICION&seccion=<?php echo urlencode($seccionSel); ?>"
           class="<?php echo $cicloNum === 0 ? 'activo' : ''; ?>">REPETICIÓN</a>
    </div>

    <section class="sheet">
        <div class="top-grid">
            <div class="meta-box">
                <div class="meta-head">
                    <img src="img/escudo-unt.png" alt="">
                    UNIVERSIDAD NACIONAL DE TRUJILLO<br>
                    FACULTAD DE CIENCIAS FÍSICAS Y MATEMÁTICAS
                </div>
                <div class="meta-row"><span>ESCUELA:</span><span>INGENIERÍA INFORMÁTICA</span></div>
                <div class="meta-row"><span>CICLO:</span><span><?php echo htmlspecialchars($cicloEtiqueta); ?></span></div>
                <div class="meta-row"><span>SECCIÓN:</span><span><?php echo htmlspecialchars($seccionSel); ?></span></div>
                <div class="meta-row"><span>SEDE:</span><span>VALLE JEQUETEPEQUE</span></div>
                <div class="meta-row"><span>AÑO ACADÉMICO:</span><span><?php echo htmlspecialchars($anioTexto . ' · SEMESTRE ' . $semRomano); ?></span></div>
                <div class="meta-fechas">
                    Inicio del Ciclo: <?php echo htmlspecialchars($inicioCiclo); ?><br>
                    Término Ciclo: <?php echo htmlspecialchars($terminoCiclo); ?>
                </div>
            </div>

            <div class="table-wrap">
                <table class="cursos-tbl">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>PROFESOR</th>
                            <th>ASIGNATURA</th>
                            <th>T</th>
                            <th>P</th>
                            <th>L</th>
                            <th>G</th>
                            <th>T. HORAS</th>
                            <th>DPTO. ACAD.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($filasResumen)) { ?>
                            <tr><td colspan="9" class="vacio-msg">No hay secciones registradas para Ciclo <?php echo htmlspecialchars($cicloEtiqueta); ?> · Sección <?php echo htmlspecialchars($seccionSel); ?> (<?php echo htmlspecialchars($semestre); ?>).</td></tr>
                        <?php } else { foreach ($filasResumen as $f) {
                            $col = $paleta[$f['num']] ?? ['bg' => '#f1f5f9', 'border' => '#64748b', 'fg' => '#0f172a'];
                        ?>
                            <tr style="background:<?php echo $col['bg']; ?>;">
                                <td class="num"><?php echo $f['num']; ?></td>
                                <td><strong><?php echo htmlspecialchars($f['docente']); ?></strong></td>
                                <td><?php echo htmlspecialchars($f['curso']); ?></td>
                                <td class="center"><?php echo $f['t']; ?></td>
                                <td class="center"><?php echo $f['p']; ?></td>
                                <td class="center"><?php echo $f['l']; ?></td>
                                <td class="center"><?php echo htmlspecialchars((string)$f['g']); ?></td>
                                <td class="center"><?php echo $f['total']; ?></td>
                                <td style="text-align:center;"><?php echo htmlspecialchars($f['depto']); ?></td>
                            </tr>
                        <?php } } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-wrap">
            <table class="horario-tbl">
                <thead>
                    <tr>
                        <th>HORA</th>
                        <?php foreach ($dias as $d) { ?>
                            <th><?php echo strtoupper($d); ?></th>
                        <?php } ?>
                        <th>HORA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($horasLista as $h) {
                        $etq = $etiquetasHora[$h];
                    ?>
                        <tr>
                            <td class="hora"><?php echo $etq; ?></td>
                            <?php foreach ($dias as $d) {
                                if (!empty($celdasOcupadas[$h][$d])) {
                                    continue;
                                }
                                $bloque = $celdasInicio[$h][$d] ?? null;
                                if ($bloque) {
                                    $rs = (int)$bloque['rowspan'];
                                    $hayCruce = count($bloque['bloques']) > 1;

                                    if ($hayCruce) {
                                        echo '<td class="celda celda-cruce" rowspan="' . $rs . '"><div class="cruce">';
                                    }
                                    foreach ($bloque['bloques'] as $item) {
                                        $col = $paleta[$item['num']] ?? ['bg' => '#e2e8f0', 'border' => '#475569', 'fg' => '#0f172a'];
                                        if ($hayCruce) {
                                            echo '<div class="cruce-item" style="background:' . $col['bg'] . ';">';
                                        } else {
                                            echo '<td class="celda" rowspan="' . $rs . '" style="background:' . $col['bg'] . ';">';
                                        }
                                        echo '<span class="bloque-curso">' . htmlspecialchars($item['curso']) . '</span>';
                                        echo '<span class="bloque-sub">' . htmlspecialchars($item['sub']) . '</span>';
                                        if ($hayCruce) {
                                            echo '<span class="bloque-hora">' . htmlspecialchars($item['rango']) . '</span>';
                                        }
                                        echo '<span class="bloque-amb">' . htmlspecialchars($item['amb']) . '</span>';
                                        echo $hayCruce ? '</div>' : '</td>';
                                    }
                                    if ($hayCruce) {
                                        echo '</div></td>';
                                    }
                                } else {
                                    echo '<td class="celda"></td>';
                                }
                            } ?>
                            <td class="hora"><?php echo $etq; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
    </main>
</div>
</div>

</body>
</html>
