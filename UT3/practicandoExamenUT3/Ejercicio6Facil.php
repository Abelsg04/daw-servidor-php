<?php
$colorFondo ="white";
$colorTexto ="black";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $tema = $_POST["modo"];
    if($tema == "Oscuro"){
        $colorFondo = "black";
        $colorTexto = "white";
    }else{
        $colorFondo ="white";
        $colorTexto ="black";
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
<body style="background-color: <?= $colorFondo ?>; color: <?= $colorTexto ?>;">
<form action="" method="post">
    <label for="modo">Tema</label>
    <select name="modo" id="modo">
        <option value="Claro" <?= $tema === "Claro" ? "selected" : "" ?>>Claro</option>
        <option value="Oscuro" <?= $tema === "Oscuro" ? "selected" : "" ?>>Oscuro</option>
    </select>
    <br>
    <button type="submit">Cambiar</button>
</form>
</body>
</html>
