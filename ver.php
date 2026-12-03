<?php
include 'conexion.php';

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
    if ($tabla === 'v_horas_seccion') {
        $sql = "SELECT s.id_seccion,
                       s.semestre,
                       s.seccion,
                       s.id_curso,
                       c.nombre AS curso,
                       s.nro_alumnos,
                       s.grupos_teoria,
                       s.grupos_practica,
                       s.grupos_lab,
                       COUNT(cl.id_carga) AS cantidad_asignaciones,
                       COALESCE(SUM(cl.grupos), 0) AS grupos_asignados
                FROM seccion s
                LEFT JOIN curso c ON c.id_curso = s.id_curso
                LEFT JOIN carga_lectiva cl ON cl.id_seccion = s.id_seccion
                GROUP BY s.id_seccion, s.semestre, s.seccion, s.id_curso, c.nombre,
                         s.nro_alumnos, s.grupos_teoria, s.grupos_practica, s.grupos_lab
                ORDER BY s.semestre, c.nombre, s.seccion";
        $stmt = $conexion->query($sql);
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($tabla === 'v_carga_docente') {
        $sql = "SELECT d.id_docente,
                       d.apellidos,
                       d.nombres,
                       d.condicion,
                       d.categoria,
                       d.modalidad,
                       d.cargo,
                       d.horas_semanales AS horas_contrato,
                       COALESCE(lect.grupos_asignados, 0) AS grupos_asignados,
                       COALESCE(lect.horas_lectivas, 0) AS horas_lectivas,
                       COALESCE(nolect.horas_no_lectivas, 0) AS horas_no_lectivas,
                       (COALESCE(lect.horas_lectivas, 0) + COALESCE(nolect.horas_no_lectivas, 0)) AS total_horas_asignadas
                FROM docente d
                LEFT JOIN (
                    SELECT cl.id_docente,
                           COALESCE(SUM(cl.grupos), 0) AS grupos_asignados,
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
        $stmt = $conexion->query($sql);
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($tabla === 'v_validacion_carga') {
        $sql = "SELECT d.id_docente,
                       d.apellidos,
                       d.nombres,
                       d.condicion,
                       d.categoria,
                       d.modalidad,
                       d.cargo,
                       d.horas_semanales AS horas_contrato,
                       COALESCE(lect.horas_lectivas, 0) AS horas_lectivas,
                       COALESCE(nolect.horas_no_lectivas, 0) AS horas_no_lectivas,
                       (COALESCE(lect.horas_lectivas, 0) + COALESCE(nolect.horas_no_lectivas, 0)) AS total_horas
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
        $stmt = $conexion->query($sql);
        $baseDocentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($baseDocentes as $row) {
            $contrato = (float)($row['horas_contrato'] ?? 0);
            $total    = (float)($row['total_horas'] ?? 0);

            if ($contrato > 0 && abs($total - $contrato) < 0.001) {
                $estado = 'OK';
            } elseif ($total < $contrato) {
                $faltan = $contrato - $total;
                $estado = "Faltan {$faltan} h para completar contrato";
            } else {
                $estado = "El total ({$total} h) supera las horas de contrato ({$contrato} h)";
            }

            $filas[] = [
                'id_docente'        => $row['id_docente'],
                'docente'           => trim(($row['apellidos'] ?? '') . ', ' . ($row['nombres'] ?? '')),
                'condicion'         => $row['condicion'],
                'modalidad'         => $row['modalidad'],
                'cargo'             => $row['cargo'],
                'horas_contrato'    => $row['horas_contrato'],
                'horas_lectivas'    => $row['horas_lectivas'],
                'horas_no_lectivas' => $row['horas_no_lectivas'],
                'total_horas'       => $row['total_horas'],
                'estado_validacion' => $estado,
            ];
        }
    } else {
        $stmt = $conexion->query("SELECT * FROM `$tabla`");
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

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
    <title>Sistema de Carga Horaria · Tablas</title>
    <link rel="icon" type="image/png" href="img/escudo-unt.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css?v=3">
</head>
<body>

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
        <a href="horario_alumno.php">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5L2 9ZM6 11.5V16c3.5 2.7 8.5 2.7 12 0v-4.5M22 9v6"/></svg>
            Horario alumno
        </a>
        <a href="ver.php" class="activo">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M10 10v10"/></svg>
            Ver tablas
        </a>
    </nav>

    <p class="grupo">Tablas y cálculos</p>
    <nav class="menu" aria-label="Tablas">
        <?php foreach ($permitidas as $clave => $titulo) { ?>
            <a href="?t=<?php echo urlencode($clave); ?>"
               class="<?php echo $clave === $tabla ? 'activo' : ''; ?>">
                <?php echo htmlspecialchars($titulo); ?>
            </a>
        <?php } ?>
    </nav>
</aside>

<div class="contenido">
    <div class="portada" role="img" aria-label="Vista aérea del campus universitario"></div>

    <header class="letrero">
        <img src="img/escudo-unt.png" alt="">
        <div>
            <h1>Sistema de Carga Horaria</h1>
            <p>Consulta de tablas y cálculos académicos</p>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <div class="header-row">
                <div class="titulo">
                    <h2><?php echo htmlspecialchars($permitidas[$tabla]); ?></h2>
                    <span class="pill" id="contador-filas"><?php echo count($filas); ?> registros</span>
                </div>
                <?php if ($error === '') { ?>
                    <input type="text" id="filtro" placeholder="Filtrar en esta tabla..." aria-label="Filtrar en esta tabla">
                <?php } ?>
            </div>

            <?php if ($error !== '') { ?>
                <div class="error">Error al consultar: <?php echo htmlspecialchars($error); ?></div>
            <?php } else { ?>
                <div class="tabla">
                    <table id="datos">
                        <?php if (!empty($filas)) { ?>
                            <thead>
                                <tr>
                                    <?php foreach ($columnas as $c) { ?>
                                        <th><?php echo htmlspecialchars($c); ?></th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filas as $f) { ?>
                                    <tr>
                                        <?php foreach ($f as $valor) {
                                            $texto = (string)($valor ?? '');
                                            if ($texto === 'OK') {
                                                echo '<td><span class="badge-ok">OK</span></td>';
                                            } elseif (strpos($texto, 'Faltan') === 0 || strpos($texto, 'El total') === 0) {
                                                echo '<td><span class="badge-alerta">' . htmlspecialchars($texto) . '</span></td>';
                                            } else {
                                                echo '<td>' . htmlspecialchars($texto) . '</td>';
                                            }
                                        } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        <?php } else { ?>
                            <tbody>
                                <tr><td class="vacio">No hay registros en esta tabla.</td></tr>
                            </tbody>
                        <?php } ?>
                    </table>
                </div>
            <?php } ?>
        </section>
        <p class="pie">Universidad Nacional de Trujillo</p>
    </main>
</div>
</div>

<script>
document.getElementById('filtro')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    let visibles = 0;
    document.querySelectorAll('#datos tbody tr').forEach((tr) => {
        if (tr.querySelector('.vacio')) return;
        const coincide = tr.textContent.toLowerCase().includes(q);
        tr.style.display = coincide ? '' : 'none';
        if (coincide) visibles++;
    });
    const contador = document.getElementById('contador-filas');
    if (contador && !document.querySelector('#datos .vacio')) {
        contador.textContent = visibles + ' registros';
    }
});

// Solo presentación: en celular, deja visible la tabla elegida en el menú
const activa = document.querySelector('.menu a.activo');
if (activa) {
    const menu = activa.parentElement;
    menu.scrollLeft += activa.getBoundingClientRect().left - menu.getBoundingClientRect().left;
}

// Solo presentación: muestra "horas_contrato" como "Horas contrato" en los encabezados
document.querySelectorAll('#datos th').forEach((th) => {
    th.textContent = th.textContent.replace(/^v_/, '').replace(/_/g, ' ');
});
</script>

</body>
</html>
