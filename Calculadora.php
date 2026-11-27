<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
</head>
<body>
    <form method="post">  
        <label for="num1">Introduce la operación:</label>
        <input type="text" name="num1" id="num1" required>
        <button type="submit">Resultado</button>
        <br>
        <label for="num2">Resultado:</label>
        <input type="text" name="resultado" id="resultado">
        <br>
    </form>
</body>
</html>

<?php
session_start();



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $operacion = $_POST['num1'];
    setcookie("ultima",$operacion, time() + 1800);
    
    if(validarExpresion){

    }
}


function suma($a,$b){
    return $a + $b;
}

function resta($a,$b){
    return $a - $b;
}

function multiplicacion($a,$b){
    if($a == 0 || $b == 0){
        return 0;
    } else {
        return $a * $b;
    }
}

function division($a,$b){
    if($b == 0){
        return "Error: División por cero";
    } else {
        return $a / $b;
    }
}

function numeroDecimales($numero){
    if($numero == (int)$numero){
        return 0;
    } else {
        $numero = (float)$numero;
        $partes = explode('.', $numero);
        return strlen($partes[1]);
    }
}

function validarExpresion($expresion){
    if($expresion = ""){
        echo "La operacíon está vacía."; 
        return false;
    }else{
        for($i = 0; $i < strlen($expresion); $i++){
        if(strpos($operacion[$i] == '+')){
            $resultadoSuma = explode("",$operacion);
        }
    }
    }
    
}