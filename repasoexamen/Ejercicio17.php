<?php
$nota = 9;
if($nota <= 0 && $nota < 5){
    echo "suspenso";
}else if($nota >= 5 && $nota <=6){
    echo "aprobado";
}else if($nota >= 7 && $nota < 9){
    echo "notable";
}else if($nota >= 9 && $nota <=10){
    echo "sobresaliente";
}