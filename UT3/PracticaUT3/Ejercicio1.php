<?php
$juegos = [
    [
        "titulo" => "Hades",
        "genero" => "Roguelike",
        "precio" => 24.99,
        "pegi" => 12,
        "stock" => 7
    ],
    [
        "titulo" => "Baldur's Gate 3",
        "genero" => "RPG",
        "precio" => 59.99,
        "pegi" => 18,
        "stock" => 4
    ],
    [
        "titulo" => "Stardew Valley",
        "genero" => "Simulación",
        "precio" => 13.99,
        "pegi" => 7,
        "stock" => 0
    ],
    [
        "titulo" => "Celeste",
        "genero" => "Plataformas",
        "precio" => 19.99,
        "pegi" => 7,
        "stock" => 3
    ],
    [
        "titulo" => "Cyberpunk 2077",
        "genero" => "RPG",
        "precio" => 49.99,
        "pegi" => 18,
        "stock" => 0
    ]
];
$cont =0;
$precioTotal=0;
//Cuestiones de reflexión
//1. ¿Por qué foreach es una buena elección para este problema?

//Por que va muy bien con los arrays asociativos. Podemos recorrer todos los elementos con 4 palabras

//2. ¿Qué ocurriría si todos los juegos tuviesen stock 0?

//Que no saldria nunguno por pantalla solo saldria Juegos disponibles: 0 y precio medio 0

//3. ¿Qué variables has necesitado para calcular la media?

//$precioTotal/$cont para hacer la division entre el precio total y los juegos que estan disponibles

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<?php
foreach ($juegos as $juego) {
    if ($juego["stock"] != 0) {
        $cont++;

        echo "<h2>" . $juego["titulo"] . "</h2>";
        echo "<p>Genero: " . $juego["genero"] . "</p>";
        echo "<p>Precio: " . $juego["precio"] . "</p>";
        echo "<p>PEGI: " . $juego["pegi"] . "</p>";
        echo "<p>Stock: " . $juego["stock"] . "</p>";
        $precioTotal += $juego["precio"];
        if ($juego["precio"] >40) {
            echo "<p>"."Categoria: Premium" ."</p>";
        }else{
            echo "<p>"."Categoria: Estandar" ."</p>";
        }
    }


}
echo "<h2>Juegos disponibles: " . $cont . "</h2>";
echo "<p>Precio medio: " . $precioTotal/$cont . "</p>";
?>
</body>
</html>
