<?php

$juegosPermitidos = [
    "Catan",
    "Carcassonne",
    "Dune: Imperium",
    "Terraforming Mars"
];
$nivelesPermitidos = [
    "principiante",
    "intermedio",
    "avanzado"
];
//Fuuncion para validar el campo obligatorio
function validarCampoObligatorio(string $dato, string $nombreCampo): ?string {
    if($dato===""){
        return "El campo $nombreCampo es obligatorio";
    }
    return null;
}
//Funcion validar en la lista
function validarLista(string $articulo, array $lista, string $nombreCampo):?string{
    if(!in_array($articulo, $lista,true)){
        return "El $nombreCampo no es valido";
    }
    return null;

}

//Variable para meter errores
$errores=[];
//Comprobacion de post
if($_SERVER["REQUEST_METHOD"] === "POST"){
//Comprobacion de nombre
    $nombreUsuario=trim($_POST['nombre']??"");      //Hacemos el trim
    $errorNombre = validarCampoObligatorio($nombreUsuario, "Nombre");   //Mandamos nombre usuario y suu campo a la funcion
    if ($errorNombre !== null) {        //Si no es null guardamos el error
        $errores[] = $errorNombre;
    }
    else{                               //Si si quue es null comprobamos si tiene al menos 3 caracteres
        if(mb_strlen($nombreUsuario)<3){
            $errores[]="El nombre debe tener al menos 3 caracteres";
        }

    }
//Comprobacion de email
    $emailUsuario=trim($_POST['email']??"");//Hacemos trim al email
    $errorEmail = validarCampoObligatorio($emailUsuario, "E-mail"); //Lo mandamos a validar a la funcion
    if ($errorEmail !== null) {     //Si devuelve null lo guaramos en errores
        $errores[] = $errorEmail;
    }else{
        $emailUsuario=filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL); //si no validamos quue sea un email con formato adecuuado
        if ($emailUsuario===false) { //Si no tiene el formato bien guardamos el error
            $errores[]="El email no es valido";
        }
    }
//Comprobacion de edad
    $edadUsuario = filter_input(INPUT_POST, "edad", FILTER_VALIDATE_INT); //validamos que no sea null y quue sea uun entero
    if ($edadUsuario === false||$edadUsuario===null) {//si es falso guardamos un error
        $errores[] = "La edad tiene que ser un entero";
    } elseif ($edadUsuario < 16) {  //si es menor quue 16 guaramos uun error
        $errores[] = "La edad tiene que ser mayor a 16";
    }
//Comprobamos el juego
    $juegosUsuario=trim($_POST['juegoPrincipal']??"");
    $errorJuego = validarLista($juegosUsuario, $juegosPermitidos,"Juego");
    if ($errorJuego !== null) {
        $errores[] = $errorJuego;
    }
//Comporobamos el nivel
    $nivelUsuario=trim($_POST['nivel']??"");
    $errorNivel=validarLista($nivelUsuario,$nivelesPermitidos,"Nivel");
    if ($errorNivel !== null) {
        $errores[] = $errorNivel;
    }
//Comprobamos las normas
    if (!isset($_POST['acepNormas'])) {
        $errores[] = "Debes aceptar las normas";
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
if ($_SERVER["REQUEST_METHOD"] === "POST") {
if (count($errores) > 0) {
    foreach ($errores as $error) {
        echo "<li>" . $error . "</li>";
    }
}else {
    ?>
        <h3>¡Inscripción completada con éxito!</h3>
        <p><strong>Nombre:</strong> <?= htmlspecialchars($nombreUsuario) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($emailUsuario) ?></p>
        <p><strong>Juego:</strong> <?= htmlspecialchars($juegosUsuario) ?></p>
        <p><strong>Nivel:</strong> <?= htmlspecialchars($nivelUsuario) ?></p>
    <?php
}
}
?>
<h1>Formulario Inscripcion</h1>
<form action="Ejercicio4.php" method="post">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre">
    <br>
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email">
    <br>
    <label for="edad">Edad</label>
    <input type="number" id="edad" name="edad">
    <br>
    <label for="juegoPrincipal">Juego Principal</label>
    <select name="juegoPrincipal" id="juegoPrincipal">
        <option value=""></option>
        <option value="Catan">Catan</option>
        <option value="Carcassonne">Carcassonne</option>
        <option value="Dune: Imperium">Dune: Imperium</option>
        <option value="Terraforming Mars">Terraforming Mars</option>
    </select>
    <br>
    <label for="nivel">Nivel</label>
    <select name="nivel" id="nivel">
        <option value=""></option>
        <option value="principiante">Principiante</option>
        <option value="intermedio">Intermedio</option>
        <option value="avanzado">Avanzado</option>
    </select>
    <br>
    <label for="acepNormas">Aceptacion de normas</label>
    <input type="checkbox" id="acepNormas" name="acepNormas" value="1">
    <br>
    <button type="submit">Enviar</button>
</form>

</body>
</html>