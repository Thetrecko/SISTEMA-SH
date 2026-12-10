<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$error = "";

// ELIMINAR CONSULTA
if (isset($_GET["eliminar"])) {

    $id = intval($_GET["eliminar"]);

    $sql = "DELETE FROM consultas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: consultas.php");
        exit();
    } else {
        $error = "No se pudo eliminar la consulta.";
    }

    $stmt->close();
}

// LISTAR CONSULTAS
$sql = "SELECT * FROM consultas ORDER BY fecha DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Consultas - Instituto Casa Stark</title>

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
            <a href="admin.php">Administración</a>
            <a href="index.php">Inicio</a>
        </nav>

        <a href="logout.php" class="boton">CERRAR SESION</a>

    </header>

    <div class="franja-secundaria"></div>

    <main class="contenedor">

        <h2>Consultas recibidas</h2>

        <?php if ($error != "") { ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <?php if ($resultado && $resultado->num_rows > 0) { ?>

            <table>
                <tr>
                    <th>Fecha</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Asunto</th>
                    <th>Mensaje</th>
                    <th>Acciones</th>
                </tr>

                <?php while ($consulta = $resultado->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($consulta["fecha"]); ?></td>
                        <td><?php echo htmlspecialchars($consulta["nombre"]); ?></td>
                        <td><?php echo htmlspecialchars($consulta["email"]); ?></td>
                        <td><?php echo htmlspecialchars($consulta["asunto"]); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($consulta["mensaje"])); ?></td>
                        <td>
                            <a
                                href="consultas.php?eliminar=<?php echo $consulta["id"]; ?>"
                                onclick="return confirm('¿Seguro que querés eliminar esta consulta?')"
                            >
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } else { ?>

            <p>Todavía no hay consultas recibidas.</p>

        <?php } ?>

        <br>
        <a href="admin.php" class="boton">Volver al panel</a>

    </main>

    <footer>
        <p><strong>INSTITUTO CASA STARK</strong></p>
        <p>Administración de consultas</p>
    </footer>

</body>
</html>