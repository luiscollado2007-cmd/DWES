<?php
$precioBase= 100;
$iva= 0.21;
$precioFinal= $precioBase + ($precioBase * $iva);
echo "El precio final con IVA es: $precioFinal";