<?php
require_once __DIR__ . '/../app/bootstrap.php';

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $nuevoAlias = trim($_POST["alias"]) ?? "";
    if($nuevoAlias !== "") {
        $_SESSION['alias'] = $nuevoAlias;
    }
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}


$_SESSION["visitas"] = ($_SESSION["visitas"] ?? 0) + 1;
$_SESSION["ultima_seccion"] = "Inicio";
$_SESSION["ultima_actividad"] = date("H:i:s");

//Cuestiones de reflexión
//1. ¿Qué parte del estado está en el navegador y qué parte está realmente en el servidor?

//La informacion almacenada esta en el servidor y luego en el navegador esta la cookie del id

//2. ¿En qué se diferencia unset($_SESSION[...]) de destruir completamente la sesión?

//Cuando usas unset($_SESSION[...]) lo que realmente borras una clave pero los datos de sesion permanecesn intactos
//Al destruir la sesión ($_SESSION = [], borrar la cookie y session_destroy()) realmente se elmina todo el estado
// en el servidor y tambien en el navegador lo que hace que se tenga que crear otro ID

//3. ¿Por qué no utilizarías una sesión como almacenamiento permanente de información de negocio?

//Yo no usaria una sesion como forma de almacenamiento permanente ya que las sesiones son volatiles y se puede
//perder toda la informacion si se borra la cookie de id por ejemplo

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Inicio</title>
</head>
<body>
<nav>
    <a href="index.php">Inicio</a> |
    <a href="guia.php">Guía</a> |
    <a href="faq.php">FAQ</a>
</nav>
<h1>Hola <?=htmlspecialchars($alias)?> esto es el inicio</h1>
<p>Ultima Seccion visitada: <?=htmlspecialchars($ultimaSeccion)?></p>
<p>Ultima actualizacion: <?=$_SESSION["ultima_actividad"]?></p>
<p>Contador de visitas: <?=$_SESSION["visitas"]?></p>
<form method="post">
    <label for="alias">Introduce el alias:</label>
    <input name="alias" id="alias" type="text">
    <button type="submit">Aplicar</button>
</form>
</body>
</html>
