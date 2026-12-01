<?php
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $edad = (int)$_POST["edad"];
    $nombre = trim($_POST["nombre"]);
    if($edad >=18 ){
        echo "<p>Bienvenido, ".htmlspecialchars($nombre)."</p><br>";
    }else{
        echo "<p>Debes ser mayor de edad</p>";
    }
}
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
<form action="Ejercicio1Facil.php" method="post">
    <label for="Nombre">Nombre:</label>
    <input type="text" id="Nombre" name="nombre">
    <br>
    <label for="Edad">Edad:</label>
    <input type="number" id="Edad" name="edad">
    <br>
    <br>
    <button type="submit">Enviar</button>
</form>
</body>
</html>