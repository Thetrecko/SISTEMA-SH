<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$error = "";

// AGREGAR PROFESOR
if (isset($_POST["agregar"])) {

    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $dni = $_POST["dni"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];
    $especialidad = $_POST["especialidad"];

    $sql = "INSERT INTO profesores
            (nombre, apellido, dni, telefono, email, especialidad)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nombre, $apellido, $dni, $telefono, $email, $especialidad);

    if ($stmt->execute()) {
        header("Location: profesores.php");
        exit();
    } else {
        $error = "No se pudo agregar el profesor.";
    }
}

// ELIMINAR PROFESOR
if (isset($_GET["eliminar"])) {

    $id = intval($_GET["eliminar"]);

    $sql = "DELETE FROM profesores WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: profesores.php");
        exit();
    } else {
        $error = "No se pudo eliminar el profesor.";
    }
}

// MODIFICAR PROFESOR
if (isset($_POST["modificar"])) {

    $id = intval($_POST["id"]);
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $dni = $_POST["dni"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];
    $especialidad = $_POST["especialidad"];

    $sql = "UPDATE profesores
            SET nombre = ?, apellido = ?, dni = ?,
                telefono = ?, email = ?, especialidad = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $nombre, $apellido, $dni, $telefono, $email, $especialidad, $id);

    if ($stmt->execute()) {
        header("Location: profesores.php");
        exit();
    } else {
        $error = "No se pudo modificar el profesor.";
    }
}

// BUSCAR PROFESOR PARA EDITAR
$profesorEditar = null;

if (isset($_GET["editar"])) {

    $id = intval($_GET["editar"]);

    $sql = "SELECT * FROM profesores WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultadoEditar = $stmt->get_result();
    $profesorEditar = $resultadoEditar->fetch_assoc();
}

// LISTAR PROFESORES
$sql = "SELECT * FROM profesores ORDER BY id ASC";
$resultado = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profesores - Instituto Casa Stark</title>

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

    <h2>Administración de Profesores</h2>

    <?php if ($profesorEditar != null) { ?>

        <h3>Modificar profesor</h3>

        <form method="POST" action="profesores.php" class="formulario">

            <input type="hidden" name="id" value="<?php echo $profesorEditar["id"]; ?>">

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($profesorEditar["nombre"]); ?>" required>

            <label>Apellido:</label>
            <input type="text" name="apellido" value="<?php echo htmlspecialchars($profesorEditar["apellido"]); ?>" required>

            <label>DNI:</label>
            <input type="text" name="dni" value="<?php echo htmlspecialchars($profesorEditar["dni"]); ?>" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?php echo htmlspecialchars($profesorEditar["telefono"]); ?>">

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($profesorEditar["email"]); ?>">

            <label>Especialidad:</label>
            <input type="text" name="especialidad" value="<?php echo htmlspecialchars($profesorEditar["especialidad"]); ?>" required>

            <button type="submit" name="modificar">Guardar cambios</button>

            <a href="profesores.php" class="boton">Cancelar</a>

        </form>

    <?php } else { ?>

        <h3>Agregar nuevo profesor</h3>

        <form method="POST" action="profesores.php" class="formulario">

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

            <label>Especialidad:</label>
            <input type="text" name="especialidad" required>

            <button type="submit" name="agregar">Agregar profesor</button>

        </form>

    <?php } ?>

    <?php if ($error != "") { ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <h3>Lista de profesores</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>DNI</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Especialidad</th>
            <th>Acciones</th>
        </tr>

        <?php while ($profesor = $resultado->fetch_assoc()) { ?>

        <tr>

            <td><?php echo $profesor["id"]; ?></td>
            <td><?php echo htmlspecialchars($profesor["nombre"]); ?></td>
            <td><?php echo htmlspecialchars($profesor["apellido"]); ?></td>
            <td><?php echo htmlspecialchars($profesor["dni"]); ?></td>
            <td><?php echo htmlspecialchars($profesor["telefono"]); ?></td>
            <td><?php echo htmlspecialchars($profesor["email"]); ?></td>
            <td><?php echo htmlspecialchars($profesor["especialidad"]); ?></td>

            <td>

                <a href="profesores.php?editar=<?php echo $profesor["id"]; ?>">
                    Editar
                </a>

                |

                <a href="profesores.php?eliminar=<?php echo $profesor["id"]; ?>"
                   onclick="return confirm('¿Seguro que querés eliminar este profesor?')">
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
    <p>Administración de Profesores</p>

</footer>

</body>
</html>