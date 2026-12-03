<?php
session_start();
if(isset($_SESSION["visitas"])){
    $_SESSION["visitas"]++;
}else{
    $_SESSION["visitas"] = 1;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contador de visitas</title>
</head>
<body>
    <h1>Contador de visitas</h1>

    <p>Has visitado esta página <?php echo $_SESSION["visitas"]; ?> veces durante esta sesión.</p>
</body>
</html>