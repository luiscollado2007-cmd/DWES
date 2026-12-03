<?php
$temperatura=[34,40,37,36,32,38,37];

$temperaturaMedia=0;
foreach($temperatura as $temperaturas){
    $temperaturaMedia+=$temperaturas;
}

$temperaturaMedia = $temperaturaMedia/7;
echo "La temperatura media es: $temperaturaMedia";