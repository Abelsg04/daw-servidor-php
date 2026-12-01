<?php
//EJERCICIO 1 — Panel de un evento tecnológico
//Una asociación organiza una jornada de desarrollo web y quiere publicar una
//pequeña página dinámica.
//Dispones de los siguientes datos:

$evento ="DevDay Madrid";
$lugar = "Aula Magna";
$precio_Inscripcion = 25;
$aforo_Max = 120;
$inscripciones_Anuales = 87;
$evento_Abierto = true;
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
<h1>
    <?= $evento ?>
</h1>
<p> Ubicacion: <?= $lugar ?> </p>
<p> Precio: <?= $precio_Inscripcion ?> </p>
<p> Aforo maximo: <?= $aforo_Max ?> </p>
<p> Numero de inscripciones: <?= $inscripciones_Anuales ?> </p>
<p> Plazas restantes: <?= $aforo_Max - $inscripciones_Anuales ?> </p>
</body>
</html>
<!--
• ¿Qué función tiene Composer en el proyecto?

A ver yo creo que no tiene mucha utilidad el composer en este proyecto ya que es un proyecto sencillito con
6 variables y no necesita ni librerias ni autoloading ni framework.

•¿Sería posible ejecutar esta página sin Composer?

Si.

• ¿Qué parte se ejecuta en servidor y qué parte recibe el navegador.?

El servidor se ocupa de crear el HTML montado con las variables y el cliente solamente recibe el HTML montado
con las variables en su lugar.
-->
