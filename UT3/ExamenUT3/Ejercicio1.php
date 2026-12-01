<?php
//Genera dinámicamente un Tablón Real de Misiones utilizando HTML y PHP. Solo deben mostrarse las misiones que
//todavía no hayan sido completadas.

$misiones	=	[
    [
        "id"	=>	1,
        "titulo"	=>	"El	puente	de	los	trolls",
        "region"	=>	"Norte",
        "dificultad"	=>	3,
        "recompensa"	=>	420,
        "plazas"	=>	2,
        "completada"	=>	false
    ],
    [
        "id"	=>	2,
        "titulo"	=>	"Sombras	sobre	Valdoren",
        "region"	=>	"Este",		"dificultad"	=>	5,
        "recompensa"	=>	950,
        "plazas"	=>	1,
        "completada"	=>	false
    ],
    [
        "id"	=>	3,
        "titulo"	=>	"Escolta	del	mercader	real",
        "region"	=>	"Centro",
        "dificultad"	=>	2,
        "recompensa"	=>	180,
        "plazas"	=>	0,
        "completada"	=>	true
    ],
    [
        "id"	=>	4,
        "titulo"	=>	"La	cripta	de	Ardan",
        "region"	=>	"Oeste",
        "dificultad"	=>	4,
        "recompensa"	=>	700,
        "plazas"	=>	3,
        "completada"	=>	false
    ],
    [
        "id"	=>	5,
        "titulo"	=>	"Ratas	bajo	la	muralla",
        "region"	=>	"Centro",
        "dificultad"	=>	1,
        "recompensa"	=>	90,
        "plazas"	=>	4,
        "completada"	=>	false
    ],
    [
        "id"	=>	6,
        "titulo"	=>	"El	wyvern	de	las	cumbres",
        "region"	=>	"Norte",
        "dificultad"	=>	5,
        "recompensa"	=>	1200,
        "plazas"	=>	2,
        "completada"	=>	false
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
<table >
<!--    <thead>-->
<!--    <tr>-->
<!--        --><?php
//        foreach($misiones as $clave => $valor){
//            echo "<td>".$clave."</td>"; //Cambiar esto para que salga bien
//        }
//        ?>
<!--        <td>Urgencia</td>-->
<!--    </tr>-->
<!--    </thead>-->
    <tbody>
    <?php
    $cont = 0;
    $totalRecompensas=0;
    $recompensaMedia=0;
    $recompensaMAsAlta="";
    foreach ($misiones as $mision) {
        echo "<tr>";
        if ($mision["completada"] ===false) {
            echo "<td>".$mision["titulo"]."</td>";
            echo "<td>".$mision["region"]."</td>";
            echo "<td>".$mision["dificultad"]."</td>";
            echo "<td>".$mision["recompensa"]."</td>";
            echo "<td>".$mision["plazas"]."</td>";
            if ($mision["dificultad"]>=5) {
                echo "<td>Critica</td>";
            }elseif ($mision["dificultad"]>2) {
                echo "<td>Peligrosa</td>";
            }else{
                echo "<td>Controlable</td>";
            }
            $cont++;
            $totalRecompensas+=$mision["recompensa"];
            $recompensaMedia+=$mision["recompensa"];
            if ($mision["recompensa"]>$recompensaMAsAlta) {
                $recompensaMAsAlta=$mision["recompensa"];
            }
            if ($mision["plazas"]<=2) {
                echo "<td>Urgente</td>";
            }
        }
        echo "</tr>";
    }
    ?>
    <tr>
        <td></td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
        <td>Numero misiones activas</td>
        <td>Total recompensas</td>
        <td>Media recompensas</td>
        <td>Recompensa mas alta</td>
    </tr>
    <tr>
        <td><?=$cont ?></td>
        <td><?=$totalRecompensas ?></td>
        <td><?=$recompensaMedia/$cont ?></td>
        <td><?=$recompensaMAsAlta ?></td>
    </tr>
    </tfoot>
</table>
</body>
</html>
