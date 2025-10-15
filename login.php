<?php
session_start();

$ultimoUsuario = isset($_COOKIE['ultimo_usuario']) ? $_COOKIE['ultimo_usuario'] : '';
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "" || $password == "") {
        $mensaje = "Complete todos los campos.";
    } else {
        $conexion = mysqli_connect("localhost", "root", "", "mi_bd");

        $sql = "SELECT * FROM usuarios WHERE username='$username' AND password='$password'";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) == 1) {
            $usuario = mysqli_fetch_assoc($resultado);
            $_SESSION["user_id"] = $usuario["id"];

            setcookie("ultimo_usuario", $username, time() + (7 * 24 * 60 * 60));

            header("Location: productos.php");
            exit;
        } else {
            $mensaje = "Usuario o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="contenedor">
    <h1>Iniciar Sesión</h1>

    <?php if ($mensaje != "") echo "<p class='alerta-error'>$mensaje</p>"; ?>

    <form action="login.php" method="post" class="form-login">
        <label>Usuario:</label>
        <input type="text" name="username" value="<?php echo $ultimoUsuario; ?>">
        <label>Contraseña:</label>
        <input type="password" name="password">
        <button type="submit">Ingresar</button>
    </form>
</div>
</body>
</html>
