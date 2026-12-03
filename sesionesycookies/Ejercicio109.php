<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>

    <h2>Datos personales</h2>

    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre"><br><br>

        <input type="submit" value="Enviar">
    </form>

</body>
</html>

<?php
session_start();
if(isset($_POST["nombre"])){
    $_SESSION["nombre"] = $_POST["nombre"];
    header("Location: pagina2.php");
    exit;
}