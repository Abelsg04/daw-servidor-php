<?php
    $nombre = "Abel";
    echo "Hello World! " . $nombre ;
//    echo $_SERVER['PHP_SELF'];
    function saludo($nombre)
    {
        echo " Hola $nombre";
    }
    var_dump(saludo($nombre));