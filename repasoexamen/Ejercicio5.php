<?php
$precioCompra = 120;
$precioFinal = 0;
if($precioCompra > 100){
    $precioFinal = $precioCompra - ($precioCompra * 0.1);
    echo "El precio final es: $precioFinal";
}else{
    echo "El precio final es: $precioCompra";
}