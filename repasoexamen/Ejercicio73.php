<?php
$alumnos=[
    "luis" =>[
        "Nombre" => "Luis",
        "Curso" => "2ºDAW A",
        "Nota" => "8"
    ],
    "Radu" =>[
        "Nombre" => "Radu",
        "Curso" => "2 ING",
        "Nota" => "6"
    ],
];

foreach($alumnos as $clave => $valor){
    echo $clave."<br>";
    echo $valor["Nombre"]."<br>";
    echo $valor["Curso"]."<br>";
    echo $valor["Nota"]."<br>";
}