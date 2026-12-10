<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administración - Instituto Casa Stark</title>

    <link rel="stylesheet" href="/PARCIAL2CLASE12/estilos.css?v=<?php echo filemtime('estilos.css'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon" href="LOGOBLANCO.png">
</head>

<body>

<header class="barra-superior">

    <a href="index.php" class="logo-instituto">
        <img src="/PARCIAL2CLASE12/LOGONEGRO.png" alt="Instituto Casa Stark">
    </a>

    <a href="index.php" class="boton boton-cerrar-sesion">
        CERRAR SESIÓN
    </a>

</header>

<div class="franja"></div>

<div class="contenedor">

    <h2>Panel de administración</h2>

    <p>
        Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>.
    </p>

    <p>
        Desde aquí podés administrar la información del instituto.
    </p>

    <div class="opciones-admin">

        <a href="padres.php" class="boton">
            Administrar Padres
        </a>

        <a href="profesores.php" class="boton">
            Administrar Profesores
        </a>

        <a href="alumnos.php" class="boton">
            Administrar Alumnos
        </a>

        <a href="consultas.php" class="boton">
            Administrar Consultas
        </a>

    </div>

    <footer>
        <p><strong>INSTITUTO CASA STARK</strong></p>
        <p>Panel de administración</p>
    </footer>

</div>

</body>
</html>