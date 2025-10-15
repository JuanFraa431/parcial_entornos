<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$conexion = mysqli_connect("localhost", "root", "", "mi_bd");
$resultado = mysqli_query($conexion, "SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="contenedor">
    <div class="encabezado">
        <h1>Lista de Productos</h1>
        <a class="btn-salir" href="logout.php">Cerrar sesión</a>
    </div>

    <table class="tabla-productos">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
        </tr>
        <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?php echo $fila["id"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["precio"]; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
