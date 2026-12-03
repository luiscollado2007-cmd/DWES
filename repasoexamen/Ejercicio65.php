<?php
$numeros=[3,4,5,2,7,8,6];

function calcularMedia($numero){
    $suma=0;
    foreach($numero as $numeros){
        $suma+=$numeros;
    }
    echo $suma/count($numero);
}

calcularMedia($numeros);