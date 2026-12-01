<?php
declare(strict_types=1);
$componentes = [
    "procesador" => 249.90,
    "placaBase" => 149.50,
    "ram" => 89.90,
    "grafica" => 499.99,
    "ssd" => 79.95,
    "fuente" => 99.90
];
$montaje = 49.99;
function calcularSubtotal(array $componentes): float{
    $subtotal = 0.00;
    foreach ($componentes as $componente => $valor) {
        $subtotal +=$valor;
    }
    return $subtotal;
}
function calcularCosteMontaje(float $subtotal,float $montaje): float{
    if ($subtotal > 1000){
        $montaje=0.00;
    }
    return $montaje;
}
function calcularDescuento(float $subtotal): float{
    if ($subtotal > 1200){
        $subtotal-=$subtotal*0.05;
    }
    return $subtotal;
}
function calcularTotal(float $subtotal,float $montaje): float{
    return(calcularCosteMontaje($subtotal,$montaje) + calcularDescuento($subtotal))*1.21;
}


//1. ¿Qué ventaja aporta que las funciones devuelvan valores en vez de realizar echo?

//Es importante que las funciones devuelvan valores para que los datos no se suelten por pantalla y ya y se puedan
//almacenar en variables o usarse en otras variables

//2. ¿Qué responsabilidades has separado?

//A la hora de separar el contenido de las funciones yo he separado el subtotal de los componentes
//una vez con el precio de los componentes hago ota funcion para comprobar si el subtotal supera 1000
//para ver si sale gratis, luego en otra funcion compruebo si supera los 1200 para aplicar el descuento
//y por ultimo el total con todo aplicado

//3. Si mañana cambia el precio del montaje, ¿qué parte del programa tendrías que modificar?

//Solamentre tendria que modificar la variable de montaje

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
<p><?php
    foreach ($componentes as $componente => $valor) {
        echo "$componente → $valor$";
        echo "<br>";
    }
    ?>
</p>
<p>El subtotal de los Componentes es: <?= calcularSubtotal($componentes)?>$</p>
<p>El montaje cuesta: <?= calcularCosteMontaje(calcularSubtotal($componentes),$montaje)?></p>
<p><?php
    if (calcularSubtotal($componentes)!= calcularDescuento(calcularSubtotal($componentes))){
        echo "El subtotal con descuento es: ",calcularDescuento(calcularSubtotal($componentes));
    }
    ?>
</p>
<p>El IVA aplicado seria de un 21%</p>
<p>Total: <?=calcularTotal(calcularDescuento(calcularSubtotal($componentes)),calcularCosteMontaje(calcularSubtotal($componentes),$montaje)) ?></p>
</body>
</html>
