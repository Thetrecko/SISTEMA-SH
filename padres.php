<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$error = "";

// AGREGAR PADRE
if (isset($_POST["agregar"])) {

    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $dni = $_POST["dni"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];

    $sql = "INSERT INTO padres (nombre, apellido, dni, telefono, email)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $nombre, $apellido, $dni, $telefono, $email);

    if ($stmt->execute()) {
        header("Location: padres.php");
        exit();
    } else {
        $error = "No se pudo agregar el padre.";
    }
}

// ELIMINAR PADRE
if (isset($_GET["eliminar"])) {

    $id = intval($_GET["eliminar"]);

    $sql = "DELETE FROM padres WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: padres.php");
        exit();
    } else {
        $error = "No se pudo eliminar el padre. Puede tener alumnos asociados.";
    }
}

// MODIFICAR PADRE
if (isset($_POST["modificar"])) {

    $id = intval($_POST["id"]);
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $dni = $_POST["dni"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];

    $sql = "UPDATE padres
            SET nombre = ?, apellido = ?, dni = ?, telefono = ?, email = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $nombre, $apellido, $dni, $telefono, $email, $id);

    if ($stmt->execute()) {
        header("Location: padres.php");
        exit();
    } else {
        $error = "No se pudo modificar el padre.";
    }
}

// BUSCAR PADRE PARA EDITAR
$padreEditar = null;

if (isset($_GET["editar"])) {

    $id = intval($_GET["editar"]);

    $sql = "SELECT * FROM padres WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultadoEditar = $stmt->get_result();
    $padreEditar = $resultadoEditar->fetch_assoc();
}

// LISTAR PADRES
$sql = "SELECT * FROM padres ORDER BY id ASC";
$resultado = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Padres - Instituto Casa Stark</title>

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

<div class="franja"></div>

<div class="contenedor">

    <h2>Administración de Padres</h2>

    <?php if ($padreEditar != null) { ?>

        <h3>Modificar padre</h3>

        <form method="POST" action="padres.php" class="formulario">

            <input type="hidden" name="id" value="<?php echo $padreEditar["id"]; ?>">

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($padreEditar["nombre"]); ?>" required>

            <label>Apellido:</label>
            <input type="text" name="apellido" value="<?php echo htmlspecialchars($padreEditar["apellido"]); ?>" required>

            <label>DNI:</label>
            <input type="text" name="dni" value="<?php echo htmlspecialchars($padreEditar["dni"]); ?>" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?php echo htmlspecialchars($padreEditar["telefono"]); ?>">

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($padreEditar["email"]); ?>">

            <button type="submit" name="modificar">Guardar cambios</button>

            <a href="padres.php" class="boton">Cancelar</a>

        </form>

    <?php } else { ?>

        <h3>Agregar nuevo padre</h3>

        <form method="POST" action="padres.php" class="formulario">

            <label>Nombre:</label>
            <input type="text" name="nombre" required>

            <label>Apellido:</label>
            <input type="text" name="apellido" required>

            <label>DNI:</label>
            <input type="text" name="dni" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono">

            <label>Email:</label>
            <input type="email" name="email">

            <button type="submit" name="agregar">Agregar padre</button>

        </form>

    <?php } ?>

    <?php if ($error != "") { ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <h3>Lista de padres</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>DNI</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>

        <?php while ($padre = $resultado->fetch_assoc()) { ?>

        <tr>

            <td><?php echo $padre["id"]; ?></td>
            <td><?php echo htmlspecialchars($padre["nombre"]); ?></td>
            <td><?php echo htmlspecialchars($padre["apellido"]); ?></td>
            <td><?php echo htmlspecialchars($padre["dni"]); ?></td>
            <td><?php echo htmlspecialchars($padre["telefono"]); ?></td>
            <td><?php echo htmlspecialchars($padre["email"]); ?></td>

            <td>
                <a href="padres.php?editar=<?php echo $padre["id"]; ?>">Editar</a>

                |

                <a href="padres.php?eliminar=<?php echo $padre["id"]; ?>"
                   onclick="return confirm('¿Seguro que querés eliminar este padre?')">
                    Eliminar
                </a>
            </td>

        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="admin.php" class="boton">Volver al panel</a>

</div>

<footer>

    <p><strong>INSTITUTO CASA STARK</strong></p>
    <p>Administración de Padres</p>

</footer>

</body>
</html>