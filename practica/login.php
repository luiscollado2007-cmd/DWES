<?php
session_start();

$usuarios = [
    "ana" => ["nombre" => "Ana", "password" => "1234"],
    "luis" => ["nombre" => "Luis", "password" => "abcd"],
];

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST["username"];
    $contraseña = $_POST["password"];

    if (isset($usuarios[$usuario]) && $usuarios[$usuario]["password"] === $contraseña) {

        $_SESSION["usuario"] = $usuarios[$usuario]["nombre"];
        if(isset($_POST["opcion"])) {
            setcookie("usuario", $usuario, time() + (30*24*60*60));
        } else {
            setcookie("usuario", "", time() - 3600);
        }
        header("Location: index.php");
        exit();

    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
    if(isset($_COOKIE["usuario"])) {
        $usuario = $_COOKIE["usuario"];
    } else {
        $usuario = "";
    }
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula de reservas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
    <p>Aula de Reservas</p>
    </header>
    <div class="login-contenedor">
        <h1>Acceso a la gestión de salas</h1>
        <?php if (!empty($error)) {
            echo "<p style='color:red;'>$error</p>";
        } ?>
        <form action="" method="post">
            <div class="grupo-formulario">
            <label for="username">Usuario:</label>
            <input type="text" id="username" name="username" required>
            <br>
            </div>

            <div class="grupo-formulario">
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
            </div>

            <div class="grupo-formulario recordar">
            <input type="checkbox" id="miCasilla" name="opcion" value="valor">
            <label for="miCasilla">Recordar mi usuario</label>
            </div>

            <div class="acciones-formulario">
            <button type="submit">Entrar</button>
            </div>
            </form>
    </div>
</body>
</html>

