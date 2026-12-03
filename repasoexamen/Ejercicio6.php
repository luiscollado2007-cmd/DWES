<?php
$segundos= 400;

$horas = floor($segundos / 3600);
$minutos = floor(($segundos % 3600) / 60);

echo "Horas: $horas, Minutos: $minutos";