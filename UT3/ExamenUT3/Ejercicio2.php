<?php
declare(strict_types=1);
function CalcularReputacionEfectiva(array $aventurero):int{
    $fracaso=120;
    return $aventurero["reputacion"]-$aventurero["fracaso"]-$fracaso;
}
function determinarRango(array $aventurero): string{
    if($aventurero["reputacion"]>=1800){
        return "Campeon Real";
    }elseif ($aventurero["reputacion"]>=1000){
        return "Oro";
    }elseif ($aventurero["reputacion"]>=500){
        return "Plata";
    }else{
        return "Aprendiz";
    }
}
function calcularRecompensa(array $aventurero):float{
    $recompensa=300;
    if (determinarRango($aventurero)==="Campeon Real"){
        return $recompensa += $recompensa*0.15;
    }elseif (determinarRango($aventurero)==="Oro"){
        return $recompensa += $recompensa*0.10;
    }elseif (determinarRango($aventurero)==="Plata"){
        return $recompensa += $recompensa*0.05;
    }else{
        return $recompensa;
    }
}
$aventureros	=	[
    ["nombre"	=>	"Ayla",			"reputacion"	=>	860,		"fracasos"	=>	1],
    ["nombre"	=>	"Brom",			"reputacion"	=>	1500,	"fracasos"	=>	0],
    ["nombre"	=>	"Eldrin",	"reputacion"	=>	620,		"fracasos"	=>	2],
    ["nombre"	=>	"Nara",			"reputacion"	=>	2100,	"fracasos"	=>	0]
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
<table>
    <tbody>
    <tr>
    <?php
    foreach ($aventureros as $aventurero) {
        echo "<tr>";
        echo "<td>".$aventurero["nombre"]."</td>";
        echo "<td>".$aventurero["reputacion"]."</td>";
        echo "<td>".CalcularReputacionEfectiva($aventurero)."</td>";
        echo "<td>".determinarRango($aventurero)."</td>";
        echo "<td>".calcularRecompensa($aventurero)."</td>";


    }
    ?>
    </tr>
    </tbody>
</table>
</body>
</html>
