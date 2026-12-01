<?php
function filtrarVegetarianos(array $menu) : ?array {
    $menuVegetariano=[];
    foreach ($menu as $elemento) {
        if ($elemento["esVegetariano"]===true){
            $menuVegetariano[]=$elemento;
        }

    }
    return $menuVegetariano;

}
$menuDelDia = [
    [
        "nombre" => "Ensalada César",
        "precio" => 8.50,
        "esVegetariano" => false
    ],
    [
        "nombre" => "Crema de Calabaza",
        "precio" => 6.00,
        "esVegetariano" => true
    ],
    [
        "nombre" => "Entrecot a la parrilla",
        "precio" => 18.00,
        "esVegetariano" => false
    ],
    [
        "nombre" => "Risotto de Setas",
        "precio" => 12.50,
        "esVegetariano" => true
    ],
    [
        "nombre" => "Lasaña de Verduras",
        "precio" => 10.00,
        "esVegetariano" => true
    ],
    [
        "nombre" => "Salmón al horno",
        "precio" => 15.00,
        "esVegetariano" => false
    ]
];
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
<p>Platos vegetarianos:</p>
<?php
foreach (filtrarVegetarianos($menuDelDia) as $elemento) {
    echo "<p>". htmlspecialchars($elemento["nombre"]). "-" .$elemento["precio"]."$</p>";
}
?>
</body>
</html>
