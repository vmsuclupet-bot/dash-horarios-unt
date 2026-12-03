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
    <link rel="icon" type="image/png" href="img/escudo-unt.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css?v=3">
</head>
<body class="pagina-busqueda">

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
        <a href="conexion2.php" class="activo">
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
            <h1>Gestión de Docentes</h1>
            <p>Búsqueda por código IBM, apellidos o DNI</p>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <div class="header-row">
                <div class="titulo">
                    <h2>Buscar docentes</h2>
                </div>
            </div>
        <form method="GET" action="" class="formulario">
            <div class="campos">
                <div class="campo">
                    <label for="id_codigo">Código IBM</label>
                    <input id="id_codigo" type="text" name="id_codigo" value="<?php echo htmlspecialchars($busqueda_id); ?>">
                </div>
                <div class="campo">
                    <label for="apellidos">Apellidos</label>
                    <input id="apellidos" type="text" name="apellidos" value="<?php echo htmlspecialchars($busqueda_apellidos); ?>">
                </div>
                <div class="campo">
                    <label for="dni">DNI</label>
                    <input id="dni" type="text" name="dni" value="<?php echo htmlspecialchars($busqueda_dni); ?>">
                </div>
            </div>
            <div class="acciones">
                <button type="submit">Buscar</button>
                <a href="?" class="boton btn-limpiar">Mostrar Todos</a>
            </div>
        </form>
        </section>

        <section class="card">
            <div class="header-row">
                <div class="titulo">
                    <h2>Resultados</h2>
                    <span class="pill"><?php echo count($docentes); ?> registros</span>
                </div>
            </div>
            <div class="tabla">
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
                            <td colspan="10" class="vacio">No se encontraron docentes con esos criterios.</td>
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
