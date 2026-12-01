<?php
//EJERCICIO 2 — Presupuesto de una reserva
//Una aplicación recibe estos datos procedentes de una fuente externa:
$precioNoche = "72.50"; //precioNoche y numeroNoches necesitan una conversion explicita
$numeroNoches = "4";
$descuento = 35;
$gastosGestion = 12.50;
$costeInicial = $precioNoche*$numeroNoches;
$costeConDescuento = $costeInicial-$descuento;
//echo var_dump($precioNoche); Esta variable es un string la cual mas tarde multiplicaremos por otro string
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
    <h1>Resumen reserva:</h1>
    <p>Coste inicial: <?= $costeInicial ?></p>
    <p>Descuento aplicado: <?=  $costeConDescuento ?></p>
    <p>Gastos de gestion: <?= $gastosGestion ?></p>
    <p>Importe final: <?=$costeConDescuento+$gastosGestion?></p>
    </body>
    </html>

<?php
//echo var_dump($costeInicial); Esta variable pasa a ser float aun que se construlla con un string por
//                              la preferencia de tipos

//echo ($numeroNoches==4); Esto responde con un 1 ya que es una comparacion flexible que solo comprueba valores
//echo ($numeroNoches===4); Esto responde con un 0 ya que es una comparacion estricta la cual compara
//                          los valores y el tipo
?>