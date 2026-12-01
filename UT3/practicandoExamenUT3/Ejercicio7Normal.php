<?php
function calcularPrecio(string $plan): int{
    return match ($plan) {
        "basico" => 9,
        "Premium" => 15,
        "VIP" => 30,
        default => 0
    };
}
$errores=[];
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = trim($_POST["nombre"] ?? "");
    $plan = $_POST["plan"] ?? "";
    if($plan === ""){
        $errores[] = "Debes marcar un plan";
    }
    if($nombre === ""){
        $errores[] = "El nombre no puede estar vacio";
    }
    if(empty($errores)){
        $precio = calcularPrecio($plan);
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
<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
?>
    <p>Hola <?= $nombre?> tu plan <?= $plan?> cuesta <?= $precio?>$ al mes</p>
    <?php
}else{
    ?>
    <form action="" method="post">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre">
    <br>
    <label for="basico">Basico</label>
    <input type="radio" id="basico" name="plan" value="basico">
    <label for="Premium">Premium</label>
    <input type="radio" id="Premium" name="plan" value="Premium">
    <label for="VIP">VIP</label>
    <input type="radio" id="VIP" name="plan" value="VIP">
    <br>
    <button type="submit">Enviar</button>
</form>
<?php
}
?>

</body>
</html>
