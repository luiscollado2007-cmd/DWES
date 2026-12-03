<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fecha legible</title>
</head>
<body>

<form method="get">
    <label for="fecha">Fecha:</label>
    <input type="date" name="fecha" id="fecha">
    <input type="submit" value="Enviar">
</form>

<?php

function devolverFecha($fecha){

    $partes = explode("-", $fecha);

    $anio = $partes[0];
    $mes = $partes[1];
    $dia = $partes[2];

    $meses = [
        "01" => "enero",
        "02" => "febrero",
        "03" => "marzo",
        "04" => "abril",
        "05" => "mayo",
        "06" => "junio",
        "07" => "julio",
        "08" => "agosto",
        "09" => "septiembre",
        "10" => "octubre",
        "11" => "noviembre",
        "12" => "diciembre"
    ];

    return $dia . " de " . $meses[$mes] . " de " . $anio;
}

if(isset($_GET["fecha"]) && $_GET["fecha"] != ""){

    $fecha = $_GET["fecha"];

    echo "<br>";
    echo devolverFecha($fecha);
}

?>

</body>
</html>