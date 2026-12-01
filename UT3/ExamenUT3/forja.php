<?php
$runas=[
    ["id"	=>	1,	"nombre"	=>	"Brasa Carmesí","afinidad"	=>	"fuego","mana"	=>	18,	"poder"	=>	26],
    ["id"	=>	2,	"nombre"	=>	"Corazón de	Salamandra","afinidad"	=>	"fuego","mana"	=>	24,	"poder"	=>	34],
    ["id"	=>	3,	"nombre"	=>	"Fragmento	Glacial","afinidad"	=>"hielo","mana"=>	20,	"poder"	=>	28],
    ["id"	=>	4,	"nombre"	=>	"Sello del	Bosque","afinidad"=>"naturaleza","mana"	=>	15,	"poder"	=>	22],
    ["id"	=>	5,	"nombre"	=>	"Luz de Aster","afinidad"=>"luz","mana"=>	28,	"poder"	=>	38],
    ["id"	=>	6,	"nombre"	=>	"Ojo del Vacío","afinidad"=>"sombra","mana"	=>	32,	"poder"	=>	42]
];
$clasesPermitidas	=	[
    "guerrero",
    "mago",
    "explorador",
    "clerigo"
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
    <form action="procesar_forja.php" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre">
        <br>
        <label for="clase">Clase:</label>
        <select name="clase" id="clase">
            <option value=""></option>
            <?php
            foreach($clasesPermitidas as $clasePermitida){
                ?>
                <option value="<?=$clasePermitida ?>"><?=$clasePermitida ?> </option>
            <?php
            }
            ?>
        </select>
        <br>
        <label for="nivel">Nivel:</label>
        <input type="number" id="nivel" name="nivel">
        <br>
        <label for="nuevoNombreArtefacto">Nuevo nombre del artefacto:</label>
        <input type="text" id="nuevoNombreArtefacto" name="nuevoNombreArtefacto">
        <br>
        <label for="runa1">Primera Runa:</label>
        <select name="runa1" id="runa1">
            <option value=""></option>
            <?php
            foreach($runas as $runa){
            ?>
            <option value="<?=$runa["id"] ?>"><?=$runa["nombre"] ?> </option>
                <?php
            }
            ?>
        </select>
        <br>
        <label for="runa2">Segunda Runa:</label>
        <select name="runa2" id="runa2">
            <option value=""></option>
            <?php
            foreach($runas as $runa){
                ?>
                <option value="<?=$runa["id"] ?>"><?=$runa["nombre"] ?> </option>
                <?php
            }
            ?>
        </select>
        <br>
        <label for="aceptacion">Aceptación del Juramento de la Forja</label>
        <input type="checkbox" id="aceptacion" name="aceptacion">
        <br>
        <button type="submit">Enviar</button>

    </form>
</body>
</html>
