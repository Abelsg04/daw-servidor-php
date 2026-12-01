<?php
$productos = [
    101 => ["nombre" => "Ratón", "precio" => 20],
    102 => ["nombre" => "Teclado", "precio" => 45],
    103 => ["nombre" => "Monitor", "precio" => 150]
];
$errores =[];
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = trim($_POST["nombre"]) ??"";
    $email = trim($_POST["email"]) ??"";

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
<form action="" method="post">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre">
    <br>
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email">
    <br>
    <label for="producto">Producto:</label>
    <select name="producto" id="producto">
        <option value="">Selecciona un producto</option>
        <option value="101">Raton</option>
        <option value="102">Teclado</option>
        <option value="103">Monitor</option>
    </select>
    <br>
    <label for="cantidad">Cantidad:</label>
    <input type="number" id="cantidad" name="cantidad">

    <button type="submit">Enviar</button>

</form>
</body>
</html>
