<?php
include("conexion.php");

$mensajeEstado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $asunto = trim($_POST["asunto"]);
    $mensaje = trim($_POST["mensaje"]);

    $sql = "INSERT INTO consultas (nombre, email, asunto, mensaje)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nombre, $email, $asunto, $mensaje);

    if ($stmt->execute()) {
        $mensajeEstado = "¡Tu consulta fue enviada correctamente!";
    } else {
        $mensajeEstado = "No se pudo enviar la consulta. Intentá nuevamente.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contacto - Instituto Casa Stark</title>

    <link rel="stylesheet" href="/PARCIAL2CLASE12/estilos.css?v=<?php echo filemtime('estilos.css'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <header class="barra-superior">

        <a href="index.php" class="logo-instituto">
            <img src="/PARCIAL2CLASE12/LOGONEGRO.png" alt="Instituto Casa Stark">
        </a>

        <nav class="menu-principal">
            <a href="index.php">Inicio</a>
            <a href="index.php#institucion">Institución</a>
            <a href="index.php#carreras">Carreras</a>
            <a href="cotizador.php">Cotizador</a>
        </nav>

        <a href="admin.php" class="boton">
            ADMINISTRACION
           <a>

    </header>

    <div class="franja-secundaria"></div>

    <main class="contenedor">

        <section class="seccion-contacto">

            <h1>Contacto</h1>

            <p>
                ¿Tenés alguna consulta sobre nuestras carreras o el proceso de inscripción?
                Completá el formulario y nos pondremos en contacto.
            </p>

            <div class="datos-contacto">
                <h2>Información institucional</h2>
                <p><strong>Instituto:</strong> INSTITUTO CASA STARK</p>
                <p><strong>Correo:</strong> InstitutoCasaStark</p>
                <p><strong>Teléfono:</strong> 1156440411</p>
                <p><strong>Dirección:</strong> Bergantin General Balcarce 5951</p>
            </div>

            <form class="formulario" method="POST" action="contacto.php">

                <h2>Envianos tu consulta</h2>

                <label for="nombre">Nombre y apellido:</label>
                <input type="text" id="nombre" name="nombre" maxlength="100" required>

                <label for="email">Correo electrónico:</label>
                <input type="email" id="email" name="email" maxlength="100" required>

                <label for="asunto">Asunto:</label>
                <input type="text" id="asunto" name="asunto" maxlength="150" required>

                <label for="mensaje">Mensaje:</label>
                <textarea id="mensaje" name="mensaje" rows="5" required></textarea>

                <button type="submit">Enviar consulta</button>

                <?php if ($mensajeEstado != "") { ?>
                    <p><?php echo htmlspecialchars($mensajeEstado); ?></p>
                <?php } ?>

            </form>

        </section>

    </main>

    <footer>
        <p><strong>INSTITUTO CASA STARK</strong></p>
        <p>Formando profesionales para el futuro.</p>
    </footer>

</body>
</html>