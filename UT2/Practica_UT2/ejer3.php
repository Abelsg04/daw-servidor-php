<?php
//EJERCICIO 3 — Rescate de código heredado
//Te incorporas a un proyecto y encuentras este código:
$nombreProducto = "Auriculares";
$precio = 80;
$descuento = 15;
$stock = 5;
$precioFinal = $precio - $descuento;
echo "Producto: $nombreProducto";
echo "<br>";
echo "Precio final: " . $precioFinal . " €";
var_dump($stock == 5);
var_dump($stock === 5);
function mostrarProducto($nombreProducto)
{
    echo $nombreProducto;
}
mostrarProducto($nombreProducto);

//-Asi como primeros errores que veo segun veo el codigo son que algunas variables no se cierran
//-Tampoco se cierra un echo
//-Los nombres de las variables son keySensitive entonces la variable $NombreProducto que inicializas con
//mayuscula y luego usas con minuscula no la reconoze (Para corregirla yo la pongo con minuscula ya que creo
//que es una buena practica)
//-Dentro de la funcion mostrarProducto() haces un echo de el nombre de producto con su variable pero claro
//tu en la funcion no estas dando nada entonces en el echo al decirle $nombreProducto no sabe lo que es
//entonces para solucionarlo le ponemos donde se declara la funcion la variable que le vayamos a pasar
//-Cuando llamas a la funcion ahora tenemos que meter la variable
//-En la concatenacion en el echo de la linea 9 en vez de usar el + metemos el codigo entero dentro de comillas
//dobles y ya funcionaria bien
//-Cambiamos $stock y $precio para que en vez de texto sean numeros para ahorrarnos errores mas a delante

//¿Cambiarías el tipo inicial de $precio y $stock, o preferirías convertirlos
//posteriormente?

//Pues como te he comentado antes yo si que se los cambiaria para que en el futuro no dieran problemas ya que
//el codigo es simple pero si en un futuro dicen de cambiar el precio o cualquier cosa va a ser mejor y mas
//facil de controlar is es un numero a secas o un float que un string
?>