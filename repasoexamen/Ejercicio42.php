<?php
$notas=[4,5,6,3,4,7,8,9];

$aprobados=0;
$suspensos=0;

foreach($notas as $nota){
    if($nota >=5){
        $aprobados++;
    }else{
        $suspensos++;
    }
}

echo "Hay $aprobados que han aprobado<br>";

echo "Hay $suspensos que han suspendido";