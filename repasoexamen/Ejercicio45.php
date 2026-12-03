<?php
$productos=[
    "zapatillas" =>[
        "Codigo qr" => "qr1",
        "Talla" => "46"
    ],
    "camiseta" =>[
        "Codigo qr" => "qr2",
        "Talla" => "L"   
    ],
    "pantalones" => [
        "Codigo qr" => "qr3",
        "Talla" => "34"
    ]
];
$codigoBuscado = "qr2";
foreach($productos as $clave => $valor){
    if($valor["Codigo qr"] == $codigoBuscado){
        echo $clave . "<br>";
        echo $valor["Codigo qr"] . "<br>";
        echo $valor["Talla"] . "<br>";
    }
}