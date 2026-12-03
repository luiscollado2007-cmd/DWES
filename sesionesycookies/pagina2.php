<?php
session_start();
if(!isset($_SESSION["nombre"])){
    header("Location: Ejercicio109.php");
    exit;
}

$nombre = $_SESSION["nombre"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>

    <p><?php echo "Hola $nombre";?></p>

</body>
</html>