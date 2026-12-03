<?php
$numPrimo = 121;
$esPrimo=true;
if ($numPrimo < 2) {
    $esPrimo = false;
} else {

    for ($i = 2; $i < $numPrimo; $i++) {

        if ($numPrimo % $i == 0) {
            $esPrimo = false;
            break;
        }

    }

}
if($esPrimo){
    echo "Es primo";
}else{
    echo "No es primo";
}