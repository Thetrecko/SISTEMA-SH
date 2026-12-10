<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

include("conexion.php");

$error = "";

// AGREGAR ALUMNO
if (isset($_POST["agregar"])) {

    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $dni = $_POST["dni"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];
    $carrera = $_POST["carrera"];
    $id_padre = intval($_POST["id_padre"]);

    $sql = "INSERT INTO alumnos
            (nombre, apellido, dni, telefono, email, carrera, id_padre)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssi",
        $nombre,
        $apellido,
        $dni,
        $telefono,
        $email,
        $carrera,
        $id_padre
    );

    if ($stmt->execute()) {
        header("Location: alumnos.php");
        exit();
    } else {
        $error = "No se pudo agregar el alumno.";
    }
}

// ELIMINAR ALUMNO
if (isset($_GET["eliminar"])) {

    $id = intval($_GET["eliminar"]);

    $sql = "DELETE FROM alumnos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: alumnos.php");
        exit();
    } else {
        $error = "No se pudo eliminar el alumno.";
    }
}

// MODIFICAR ALUMNO
if (isset($_POST["modificar"])) {

    $id = intval($_POST["id"]);
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $dni = $_POST["dni"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];
    $carrera = $_POST["carrera"];
    $id_padre = intval($_POST["id_padre"]);

    $sql = "UPDATE alumnos
            SET nombre = ?, apellido = ?, dni = ?,
                telefono = ?, email = ?, carrera = ?, id_padre = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssii",
        $nombre,
        $apellido,
        $dni,
        $telefono,
        $email,
        $carrera,
        $id_padre,
        $id
    );

    if ($stmt->execute()) {
        header("Location: alumnos.php");
        exit();
    } else {
        $error = "No se pudo modificar el alumno.";
    }
}

// BUSCAR ALUMNO PARA EDITAR
$alumnoEditar = null;

if (isset($_GET["editar"])) {

    $id = intval($_GET["editar"]);

    $sql = "SELECT * FROM alumnos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultadoEditar = $stmt->get_result();
    $alumnoEditar = $resultadoEditar->fetch_assoc();
}

// LISTAR ALUMNOS
$sql = "SELECT alumnos.*,
        padres.nombre AS nombre_padre,
        padres.apellido AS apellido_padre
        FROM alumnos
        LEFT JOIN padres ON alumnos.id_padre = padres.id
        ORDER BY alumnos.id ASC";

$resultado = $conn->query($sql);

// LISTAR PADRES
$padres = $conn->query("SELECT * FROM padres ORDER BY apellido ASC");

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alumnos - Instituto Casa Stark</title>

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

    <h2>Administración de Alumnos</h2>

    <?php if ($alumnoEditar != null) { ?>

        <h3>Modificar alumno</h3>

        <form method="POST" action="alumnos.php" class="formulario">

            <input type="hidden" name="id" value="<?php echo $alumnoEditar["id"]; ?>">

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($alumnoEditar["nombre"]); ?>" required>

            <label>Apellido:</label>
            <input type="text" name="apellido" value="<?php echo htmlspecialchars($alumnoEditar["apellido"]); ?>" required>

            <label>DNI:</label>
            <input type="text" name="dni" value="<?php echo htmlspecialchars($alumnoEditar["dni"]); ?>" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?php echo htmlspecialchars($alumnoEditar["telefono"]); ?>">

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($alumnoEditar["email"]); ?>">

            <label>Carrera:</label>

            <select name="carrera" required>
                <option value="Desarrollo de Software" <?php if ($alumnoEditar["carrera"] == "Desarrollo de Software") echo "selected"; ?>>Desarrollo de Software</option>
                <option value="Administración" <?php if ($alumnoEditar["carrera"] == "Administración") echo "selected"; ?>>Administración</option>
                <option value="Diseño Gráfico" <?php if ($alumnoEditar["carrera"] == "Diseño Gráfico") echo "selected"; ?>>Diseño Gráfico</option>
            </select>

            <label>Padre:</label>

            <select name="id_padre" required>

                <?php while ($padre = $padres->fetch_assoc()) { ?>

                    <option value="<?php echo $padre["id"]; ?>"
                    <?php if ($alumnoEditar["id_padre"] == $padre["id"]) echo "selected"; ?>>

                        <?php echo htmlspecialchars($padre["nombre"] . " " . $padre["apellido"]); ?>

                    </option>

                <?php } ?>

            </select>

            <button type="submit" name="modificar">Guardar cambios</button>

            <a href="alumnos.php" class="boton">Cancelar</a>

        </form>

    <?php } else { ?>

        <h3>Agregar nuevo alumno</h3>

        <form method="POST" action="alumnos.php" class="formulario">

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

            <label>Carrera:</label>

            <select name="carrera" required>
                <option value="">Seleccionar carrera</option>
                <option value="Desarrollo de Software">Desarrollo de Software</option>
                <option value="Administración">Administración</option>
                <option value="Diseño Gráfico">Diseño Gráfico</option>
            </select>

            <label>Padre:</label>

            <select name="id_padre" required>

                <option value="">Seleccionar padre</option>

                <?php while ($padre = $padres->fetch_assoc()) { ?>

                    <option value="<?php echo $padre["id"]; ?>">
                        <?php echo htmlspecialchars($padre["nombre"] . " " . $padre["apellido"]); ?>
                    </option>

                <?php } ?>

            </select>

            <button type="submit" name="agregar">Agregar alumno</button>

        </form>

    <?php } ?>

    <?php if ($error != "") { ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <h3>Lista de alumnos</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>DNI</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Carrera</th>
            <th>Padre</th>
            <th>Acciones</th>
        </tr>

        <?php while ($alumno = $resultado->fetch_assoc()) { ?>

        <tr>

            <td><?php echo $alumno["id"]; ?></td>
            <td><?php echo htmlspecialchars($alumno["nombre"]); ?></td>
            <td><?php echo htmlspecialchars($alumno["apellido"]); ?></td>
            <td><?php echo htmlspecialchars($alumno["dni"]); ?></td>
            <td><?php echo htmlspecialchars($alumno["telefono"]); ?></td>
            <td><?php echo htmlspecialchars($alumno["email"]); ?></td>
            <td><?php echo htmlspecialchars($alumno["carrera"]); ?></td>

            <td>
                <?php
                if ($alumno["nombre_padre"] != NULL) {
                    echo htmlspecialchars($alumno["nombre_padre"] . " " . $alumno["apellido_padre"]);
                } else {
                    echo "Sin padre asignado";
                }
                ?>
            </td>

            <td>

                <a href="alumnos.php?editar=<?php echo $alumno["id"]; ?>">
                    Editar
                </a>

                |

                <a href="alumnos.php?eliminar=<?php echo $alumno["id"]; ?>"
                   onclick="return confirm('¿Seguro que querés eliminar este alumno?')">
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
    <p>Administración de Alumnos</p>

</footer>

</body>
</html>