<?php

$carrera = "";
$cuota = 0;
$duracion = 0;
$total = 0;
$nombreCarrera = "";
$calculado = false;

// Carreras y precios
$carreras = array(

    "redes" => array(
        "nombre" => "Tecnicatura Superior en Redes y Ciberseguridad",
        "duracion" => 36,
        "precio" => 150000
    ),

    "software" => array(
        "nombre" => "Tecnicatura Superior en Desarrollo de Software",
        "duracion" => 36,
        "precio" => 200000
    ),

    "sistemas" => array(
        "nombre" => "Tecnicatura Superior en Análisis de Sistemas",
        "duracion" => 36,
        "precio" => 300000
    )

);

// Comprobar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["carrera"]) && isset($carreras[$_POST["carrera"]])) {

        $carrera = $_POST["carrera"];

        $nombreCarrera = $carreras[$carrera]["nombre"];
        $duracion = $carreras[$carrera]["duracion"];
        $cuota = $carreras[$carrera]["precio"];

        // Calcular costo total
        $total = $cuota * $duracion;

        $calculado = true;
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cotizador - Instituto Casa Stark</title>

    <link rel="stylesheet" href="/PARCIAL2CLASE12/estilos.css?v=<?php echo filemtime('estilos.css'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <!-- BARRA DE NAVEGACION -->

    <header class="barra-superior">

        <div class="logo-instituto">
            <a href="/PARCIAL2CLASE12/index.php">
                <img src="/PARCIAL2CLASE12/LOGONEGRO.png" alt="Escudo Instituto Casa Stark">
            </a>
        </div>

        <nav class="menu-principal">

            <a href="/PARCIAL2CLASE12/index.php">Inicio</a>

            <a href="/PARCIAL2CLASE12/index.php#carreras">Carreras</a>

            <a href="/PARCIAL2CLASE12/cotizador.php">Cotizador</a>

        </nav>

         <a href="admin.php" class="boton">
            ADMINISTRACION
           <a>

    </header>

    <div class="franja-secundaria"></div>

    <!-- CONTENIDO PRINCIPAL -->

    <div class="contenedor">

        <h2>Cotizador de carreras</h2>

        <p>
            Conocé los costos aproximados de estudiar en
            el Instituto Casa Stark. Seleccioná una carrera
            para calcular el presupuesto de tu formación.
        </p>

        <!-- FORMULARIO -->

        <form method="POST" action="cotizador.php" class="formulario">

            <h2>Calculá tu cuota</h2>

            <label>Seleccioná una carrera:</label>

            <select name="carrera" required>

                <option value="">Elegir carrera</option>

                <option value="redes"
                    <?php if ($carrera == "redes") echo "selected"; ?>>
                    Tecnicatura Superior en Redes y Ciberseguridad
                </option>

                <option value="software"
                    <?php if ($carrera == "software") echo "selected"; ?>>
                    Tecnicatura Superior en Desarrollo de Software
                </option>

                <option value="sistemas"
                    <?php if ($carrera == "sistemas") echo "selected"; ?>>
                    Tecnicatura Superior en Análisis de Sistemas
                </option>

            </select>

            <label>Modalidad de cursado:</label>

            <select disabled>
                <option selected>Presencial</option>
            </select>

            <button type="submit">
                Calcular presupuesto
            </button>

        </form>

        <!-- RESULTADO -->

        <?php if ($calculado) { ?>

            <div class="formulario">

                <h2>Resultado del presupuesto</h2>

                <p>
                    <strong>Carrera:</strong>
                    <?php echo htmlspecialchars($nombreCarrera); ?>
                </p>

                <p>
                    <strong>Modalidad:</strong>
                    Presencial
                </p>

                <p>
                    <strong>Duración:</strong>
                    <?php echo $duracion; ?> meses
                </p>

                <p>
                    <strong>Cuota mensual:</strong>
                    $<?php echo number_format($cuota, 0, ",", "."); ?>
                </p>

                <p>
                    <strong>Costo total aproximado:</strong>
                    $<?php echo number_format($total, 0, ",", "."); ?>
                </p>

                <p>
                    <em>
                        Los valores son estimativos y pueden variar.
                    </em>
                </p>

            </div>

        <?php } ?>

        <p style="text-align:center;">

            <a href="/PARCIAL2CLASE12/index.php" class="boton">
                Volver al inicio
            </a>

        </p>

    </div>

    <!-- PIE DE PAGINA -->

    <footer>

        <p>
             <?php echo date("Y"); ?> Instituto Casa Stark
        </p>

    </footer>

</body>

</html>