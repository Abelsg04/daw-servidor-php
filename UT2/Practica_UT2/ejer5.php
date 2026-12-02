<?php
/*EJERCICIO 5 — Miniaplicación dinámica
-Ficha de un videojuego*/
$titulo = "Minecraft";
$anio_lanzamiento = 2009;
$precio= 29.99;
$multijugador=true;
$datos =[
    "desarrollador" => "Mojang",
    "plataformas" => "PC, PS5, Xbox",
    "generos" => "Mundo abierto"
];
$descuento=10;
$precioDescontado = $precio - $descuento;
$es_barato =($precio< 20);
$precio_redondo =(int)$precio+1;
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
<h3>Año de lanzamiento: <?= $anio_lanzamiento?></h3>
<h3>Datos Tecnicos</h3>
<ul>
    <li>Desarrollador: <?=$datos["desarrollador"] ?></li>
    <li>Plataformas: <?=$datos["plataformas"] ?></li>
    <li>Genero: <?=$datos["generos"] ?></li>
    <li>
        <?php
        if($multijugador){
            echo "El multijugador esta disponible";
        }else{
            echo "El multijugador no esta disponible";
        }
        ?>
    </li>
</ul>
<h3>Precio:</h3>
<p> <?=$precio?>€</p>
<h3>Precio con codigo de descuento: </h3>
<p> <?=$precioDescontado?>€</p>
<h3>Precio redondo: </h3>
<p> Sin descuento: <?=$precio_redondo?>€</p>
<p> Con descuento: <?=$precio_redondo-$descuento?>€</p>
<div>
    <h3>Datos del servidor:</h3>
    <p>Metodo de peticion: <?=$metodo_peticion ?></p>
    <p>Navegador del cliente: <?=$navegador_cliente?></p>
</div>
</body>
</html>
<?php
//1. ¿Qué estructura de datos has escogido y por qué?

//La estructura que he usado es el array asociativo que permite tener varias variabes
//dentro de una sola

//2. ¿Qué conversión de tipos has realizado?

//He realizado una conversion de float a int para redondear el numero y para que sea
//un redondeo para arriba le he sumado 1 ya que siempre redondea hacia abajo

//3. ¿Qué comparación has utilizado y qué devuelve?

//He comparado mi precio para ver si es menor que 20 para averiguar si el precio es barato

//4. ¿Qué parte del archivo se ejecuta en servidor?

//El codigo que se ejecuta en el servidor es el PHP el resto es la plantilla que se
//le pasa al navegador ya rellena

//5. ¿Qué termina recibiendo el navegador?

//El navegador recibe la plantilla del HTML ya completada con sus datos

//6. ¿Para qué serviría Composer si el proyecto creciese?

//Pues composer se usa para utilizar las librerias externas de una forma ordenada entonces
//seria una gran ayuda a la de que el servidor creciera

?>