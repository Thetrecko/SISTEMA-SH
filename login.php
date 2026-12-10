<?php

session_start();

include("conexion.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST["usuario"];
    $contrasena = $_POST["contrasena"];

    $sql = "SELECT id, usuario, contraseña FROM administradores WHERE usuario = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conn->error);
    }

    $stmt->bind_param("s", $usuario);

    $stmt->execute();

    $stmt->bind_result($id, $usuarioBD, $contrasenaBD);

    if ($stmt->fetch()) {

        if (password_verify($contrasena, $contrasenaBD)) {

            $_SESSION["usuario"] = $usuarioBD;

            $stmt->close();

            header("Location: admin.php");
            exit();

        } else {

            $error = "La contraseña es incorrecta.";

        }

    } else {

        $error = "El usuario no existe.";

    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión - Instituto Casa Stark</title>

    <link rel="stylesheet" href="/PARCIAL2CLASE12/estilos.css?v=<?php echo filemtime('estilos.css'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <header class="barra-superior">

        <div class="logo-instituto">
            <a href="index.php">
                <img src="/PARCIAL2CLASE12/LOGONEGRO.png" alt="Escudo Instituto Casa Stark">
            </a>
        </div>

        <nav class="menu-principal">
            <a href="index.php">Inicio</a>
        </nav>

        <a href="index.php" class="boton">
            Volver
        </a>

    </header>

    <div class="franja-secundaria"></div>

    <main class="login-contenedor">

        <div class="login-caja">

            <img src="/PARCIAL2CLASE12/LOGONEGRO.png" alt="Escudo Instituto Casa Stark">

            <h1>INSTITUTO CASA STARK</h1>

            <p class="login-descripcion">
                Panel de administración
            </p>

            <div class="login-separador"></div>

            <h2>Iniciar sesión</h2>

            <p>
                Acceso exclusivo para administradores.
            </p>

            <?php if ($error != "") { ?>

                <div class="login-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php } ?>

            <form method="POST" action="login.php">

                <label>Usuario</label>

                <input
                    type="text"
                    name="usuario"
                    placeholder="Ingresá tu usuario"
                    required
                >

                <label>Contraseña</label>

                <input
                    type="password"
                    name="contrasena"
                    placeholder="Ingresá tu contraseña"
                    required
                >

                <button type="submit">INGRESAR</button>

            </form>

            <a href="index.php" class="login-volver">
                Volver al inicio
            </a>
             
        </div>

    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> Instituto Casa Stark
        </p>
    </footer>

</body>
</html>