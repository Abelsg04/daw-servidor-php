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
$errores=[];
if($_SERVER["REQUEST_METHOD"]==="POST"){

    $nombre=trim($_POST["nombre"])??"";

    if($nombre=="" || $nombre==null || count_chars($nombre,1)<3){
        $errores[]="Campo nombre incorrecto";
    }

    $clase=trim($_POST["clase"]);

    if(!in_array($clase,$clasesPermitidas)){
        $errores[]="Campo clase incorrecto";
    }

    $nivel=trim($_POST["nivel"]);

    if( $nivel<0 || $nivel>20 || $nivel=== ""){
        $errores[]="Campo nivel incorrecto";
    }

    $nombreAcesorio=trim($_POST["nombreAcesorio"])??"";

    if( $nombreAcesorio=="" || $nombreAcesorio==null ||count_chars($nombreAcesorio,1)<3){
        $errores[]="Campo nombre acesorio incorrecto";
    }
if( trim($_POST["runa2"])==null ||trim($_POST["runa1"])==null ){
    $errores[]="Los campos de runas son incorrectos";
}else{
    foreach ($runas as $runa) {
        if(trim($_POST["runa1"])===trim($runa["id"])){
            $runa1=$runa;
            break;
        }

    }
    foreach ($runas as $runa) {
        if(trim($_POST["runa2"])===trim($runa["id"])){
            $runa2=$runa;
            break;
        }
    }
    if($runa2["id"]===$runa1["id"]){
        $errores[]="No se pueden poner 2 runas iguales";
    }
}

    $juramento=isset($_POST["juramento"])??"";

    if( $juramento=="" || $juramento==null ){
        $errores[]="No has aceptado el juramento";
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
if($_SERVER["REQUEST_METHOD"]==="POST" && empty($errores)){
    $capacidad=30 + ($nivel*3);
    $costeForja = $runa1["mana"]+$runa2["mana"];
    if($costeForja>$capacidad){
        echo "No tienes suficiente mana la forja a fracasado";
        echo "El coste de la forja es: ".$costeForja. " y tu mana disponible es: ".$capacidad;
    }else{
        if($runa1["afinidad"]=== "luz"&&$runa2["afinidad"]==="sombra"||$runa1["afinidad"]==="sombra"&&$runa2["afinidad"]==="luz"){
            echo "La forja ha sido rechazada";
            $rechazo=true;
            if(!$rechazo){
                echo "El artilugio: ". $nombreAcesorio. " a sido forjado";
                $poderBase= $runa1["poder"]+$runa2["poder"];
                if($runa1["afinidad"]=== $runa2["afinidad"]){
                    $poderBase+= $poderBase*0.20;
                }
                if($poderBase>74){
                    $calidad="Legendaria";
                }elseif($poderBase>54){
                    $calidad="Heroico";
                }else{
                    $calidad="Comun";
                }
            ?>
                <p><?= $nombre?></p>
                <br>
                <p><?= $nombreAcesorio?></p>
                <br>
                <p><?= $runa1?></p>
                <p>y <?= $runa1?></p>
                <br>
                <p><?= $costeForja?></p>
                <br>
                <p><?= $poderBase?></p>
                <br>
                <p><?= $calidad?></p>
                <?php
            }
        }
    }
}else{
    foreach ($errores as $error) {
        echo "<br>";
        echo $error;
    }
}

//1
//Por que el usuario lo puede manipular
//2
//Pues que no tiene suficiente mana ya que no dan los calculos
//3
//por que no lo pide por url
//4

?>
</body>
</html>
