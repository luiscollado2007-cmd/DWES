<?php
$cantidad = 5;
$precio = 4.50;
$descuento = 0.3;

$subtotal = $precio * $cantidad;

$subtotalDescuento = $subtotal - ($subtotal * $descuento);

$precioTotal = $subtotal + ($subtotal * 0.21) - $subtotalDescuento;

echo "El precio total es: $precioTotal";