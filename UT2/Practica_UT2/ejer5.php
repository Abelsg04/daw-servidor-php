<?php
/*EJERCICIO 5 — Miniaplicación dinámica
-Ficha de un videojuego*/
$titulo = "Minecraft";
$anio_lanzamiento = 2009;
$precio= 29.99;
$multijugador=false;
$datos =[
    "desarrollador" => "Mojang",
    "plataformas" => "PC, PS5, Xbox",
    "generos" => "Mundo abierto"
];
$descuento=10;
$precio -= $descuento;
$es_barato =($precio< 20);
$precio_redondo =(int)$precio;
$metodo_peticion = $_SERVER['REQUEST_METHOD'];
$navegador_cliente = $_SERVER['HTTP_USER_AGENT'];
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
<h1><?=$titulo?></h1>
<h3>Datos Tecnicos</h3>
<ul>
    <li><?=$datos["desarrollador"] ?></li>
    <li><?=$datos["plataformas"] ?></li>
    <li><?=$datos["generos"] ?></li>
</ul>
</body>
</html>
