<?php
$empleados = [
    ["nombre" => "Ana", "departamento" => "IT", "sueldo" => 2500],
    ["nombre" => "Juan", "departamento" => "Ventas", "sueldo" => 1800],
    ["nombre" => "Lucía", "departamento" => "IT", "sueldo" => 2700],
];
$formularioEnviado = isset($_GET["dpto"]);
$dptoSeleccionado = $_GET["dpto"] ?? "";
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
if($_SERVER["REQUEST_METHOD"] === "GET"){
?>
    <table>
        <?php
        foreach ($empleados as $empleado) {
            if($empleado["departamento"] === $dptoSeleccionado){
                ?>
                <tbody>
                <tr>
                    <th><?= $empleado["nombre"] ?></th>
                    <th><?= $empleado["departamento"] ?></th>
                    <th><?= $empleado["sueldo"] ?></th>

                </tbody>
                <?php
            }


        }
        ?>
    </table>
    <?php
}else{
    ?>
    <form action="" method="get">
        <label for="dpto">Departamento:</label>
        <select name="dpto" id="dpto">
            <option value="">Seleccione una opcion</option>
            <?php foreach ($empleados as $empleado){ ?>
                <option value="<?=htmlspecialchars($empleado["departamento"])?>">
                    <?=$empleado["departamento"]?></option>]"
            <?php } ?>
        </select>
        <button type="submit">Enviar</button>
        <?php }?>

    </form>



</body>
</html>
