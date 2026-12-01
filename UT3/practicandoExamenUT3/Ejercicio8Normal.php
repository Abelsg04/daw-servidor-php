<?php

$productos = [
    101 => ["nombre" => "Ratón", "precio" => 20],
    102 => ["nombre" => "Teclado", "precio" => 45],
    103 => ["nombre" => "Monitor", "precio" => 150]
];

$idSeleccionado=$_GET["id"]?? null;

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
<h2>Elige un producto:</h2>
<a href="?id=101">Ver Ratón</a>
<br>
<a href="?id=102">Ver Teclado</a>
<br>
<a href="?id=103">Ver Monitor</a>
<?php
if ($idSeleccionado!==null){
    if(array_key_exists($idSeleccionado, $productos)){
        $producto = $productos[$idSeleccionado];
        echo "<p>  ".$producto["nombre"]." ".$producto["precio"]."$</p>";
    }else{
        echo "<p style='color: red;'>Error: Producto no encontrado en nuestro catálogo.</p>";
    }
}

?>
</body>
</html>