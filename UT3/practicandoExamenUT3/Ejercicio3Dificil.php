<?php
$destinosPermitidos = [
    "París",
    "Londres",
    "Nueva York",
    "Tokio"
];
$errores =[];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre = trim($_POST["Nombre"]);
    $email = filter_input(INPUT_POST,"Email", FILTER_VALIDATE_EMAIL);
    if(in_array($_POST["Destino"], $destinosPermitidos)){
        $destino = $_POST["Destino"];
    }else{
        $errores[] = "El Destino no es valido";
    }
    $maletaExtra = isset($_POST["MaletaExtra"]);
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
if($_SERVER["REQUEST_METHOD"] === "POST" && empty($errores)){
    ?>
<div>
    <h2>¡Billete comprado con éxito!</h2>
    <p><strong>Pasajero:</strong> <?= htmlspecialchars($nombre) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <p><strong>Destino:</strong> <?= htmlspecialchars($destino) ?></p>
    <p><strong>Maleta Extra:</strong> <?= $maletaExtra ? "Sí" : "No" ?></p>
</div>

<?php
}else{
    if(!empty($errores)){
        echo "<ul>";
        foreach ($errores as $erro){
            echo "<li>$erro</li>";
        }
        echo "</ul>";
    }
    ?>
<h1>Compra de billetes</h1>
<form action="" method="post">
    <label for="Nombre">Nombre:</label>
    <input type="text" id="Nombre" name="Nombre" value="<?= htmlspecialchars($_POST['Nombre'] ?? '') ?>" >
    <br>
    <label for="Email">E-Mail</label>
    <input type="Email" id="Email" name="Email" value="<?= htmlspecialchars($_POST['Email'] ?? '') ?>">
    <br>
    <label for="Destino">Destino</label>
    <select name="Destino" id="Destino">
        <option value="">--Elige un destino--</option>
        <?php foreach ($destinosPermitidos as $ciudad) { ?>
            <option value="<?= htmlspecialchars($ciudad) ?>">
                <?= htmlspecialchars($ciudad) ?>
            </option>
        <?php } ?>
    </select>
    <br>
    <label for="MaletaExtra">Llevar maleta extra</label>
    <input type="checkbox" id="MaletaExtra" name="MaletaExtra" value="<?= htmlspecialchars($_POST['MaletaExtra'] ?? '') ?>">
    <br>
    <button type="submit">Enviar</button>
</form>
</body>
</html>
<?php
}
?>


