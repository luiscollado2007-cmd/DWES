<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>

    <h2>Datos personales</h2>

    <form action="Ejercicio85.php" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre"><br><br>

        <label for="edad">Edad:</label>
        <input type="number" id="edad" name="edad"><br><br>

        <input type="submit" value="Enviar">
    </form>

</body>
</html>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = $_POST["nombre"];
    $edad = $_POST["edad"];
    echo "Nombre: $nombre <br>";
    echo "Edad: $edad";
}