<?php
/*EJERCICIO 4 — Diagnóstico de un entorno PHP*/
error_reporting(E_ALL);
ini_set('display_errors', 1);
$phpverion = phpversion();
$configuracionErrores = ini_get('display_errors');
// echo $variablerandom     //Esta linea se descomenta para el error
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
<H1>Diagnostico </H1>
<p>Mi version de PHP es: <?=$phpverion?></p>
<p>Configuracion de la visualizacion de errores: <?=$configuracionErrores?></p>
<p>Metodo de HTTP utilizado es: <?= $_SERVER['REQUEST_METHOD'] ?></p>   <!-- Al ser variables no definidas o algo asi me sale un error al ejecutarlo -->
<p>La URI solicitada es: <?= $_SERVER['REQUEST_URI'] ?></p>             <!-- pero me va he probado a meterlas en variables antes de ponerlas en el HTML pero da error igual-->
</body>
</html>
<!--1. ¿Qué función cumple php.ini?-->
<!--Es un archivo de la configuracion de PHP. Puedes ver como se ven los errores y tambien la los limites de la memoria entre mas cosas-->

<!--2. ¿Qué diferencia existe entre ini_get() e ini_set()?-->
<!--ini_set() sirve por que lo normal es tener configurado que no muestre errores y es para decirle que los muestre(No se explicarlo mejor)-->
<!--ini_get() sirve para consultar el valor quue se le ha asignado-->

<!--3. ¿Qué hace error_reporting(E_ALL)?-->
<!--Es como que pilla todos los errores da igual los quue sean para que luego los muestre el ini_set()-->

<!--4. ¿Por qué la configuración utilizada durante desarrollo puede ser-->
<!--inadecuada para producción?-->
<!--Por uqe no queremos ver los errores que pueda tener nuestro codigo los queremos ver ahora que estammos practicando y tal pero cuando sea una web real o cualquier cosa no queremos que yo quue se un hacker sepa los errores-->

<!--5. ¿Qué información proporciona $_SERVER que esté relacionada con lo-->
<!--aprendido sobre HTTP en la UT1?-->
<!--Pues nos muestra el metodo de HTTP y tambien nos puede mostrar el URI-->
