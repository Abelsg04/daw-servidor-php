<?php
$errores=[];
if($_SERVER["REQUEST_METHOD"] === "POST"){
   $nombre = trim($_POST["nombre"]?? "");
   $email = trim($_POST["email"]??"");
   $edad = filter_input(INPUT_POST, "edad", FILTER_VALIDATE_INT);
    if(trim($_POST["email"]) !== ""){
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errores[] = "El campo email es incorrecto";
        }
    }

   if($nombre === ""){
        $errores[] = "El campo nombre es obligatorio";
   }
   if($edad === false || $edad === null){
       $errores[] = "El campo edad es obligatorio";
   }elseif($edad < 18){
       $errores[] = "La edad debe ser mayor de 18";
   }
   if($email !== ""){
       if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
           $errores[] = "El campo email es incorrecto";
       }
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
if($_SERVER["REQUEST_METHOD"] === "POST" && !empty($errores)){
    foreach ($errores as $error){
        echo "<p>$error</p>";
    }
}
?>
<form action="Ejercicio5Facil.php" method="post">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre">
    <br>
    <label for="edad">Edad:</label>
    <input type="number" name="edad" id="edad">
    <br>
    <label for="email">E-mail</label>
    <input type="text" name="email" id="email">
    <br>
    <button type="submit">Enviar</button>
</form>
</body>
</html>