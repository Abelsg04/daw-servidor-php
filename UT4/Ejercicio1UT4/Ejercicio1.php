<?php
$temasDisponibles = ["light","dark"];
$idiomasDisponibles = ["es","en"];
$elementosDisponibles = ["10","20","50"];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST["accion"])&&$_POST["accion"] === "restablecer"){
        $opcionesBorrado = [
                "expires" => time() - 3600,
                "path" => "/",
                "samesite" => "Lax",
                "httponly" => true
        ];
        setcookie("idioma","",$opcionesBorrado);
        setcookie("theme","",$opcionesBorrado);
        setcookie("elemento","",$opcionesBorrado);
    }else{
        $theme=$_POST["theme"] ?? "light";
        $idioma=$_POST["idioma"] ?? "es";
        $elemento=$_POST["numElementos"] ?? "20";

        if(!in_array($theme, $temasDisponibles,true)){
            $theme = "light";
        }
        if(!in_array($idioma, $idiomasDisponibles,true)){
            $idioma = "es";
        }
        if(!in_array($elemento, $elementosDisponibles,true)){
            $elemento = "20";
        }
        $aplicarCookies =
            [
                "expires" => time() + 30 * 24 * 60 * 60,
                "path" => "/",
                "samesite" => "Lax",
                "httponly" => true
            ];
        setcookie("theme",$theme,$aplicarCookies);
        setcookie("idioma",$idioma,$aplicarCookies);
        setcookie("elemento",$elemento,$aplicarCookies);
    }
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
    }
$theme = $_COOKIE["theme"] ?? "light";
$idioma = $_COOKIE["idioma"] ?? "es";
$elemento = $_COOKIE["elemento"] ?? "20";
if(!in_array($theme, $temasDisponibles,true)){
    $theme = "light";
}
if(!in_array($elemento, $elementosDisponibles,true)){
    $elemento = "20";
}
if(!in_array($idioma, $idiomasDisponibles,true)){
    $idioma = "es";
}
//Cuestiones de reflexión
//1. ¿Por qué no deberías confiar en un valor de cookie aunque lo haya creado originalmente tu aplicación?

//No debes confiar ya que los valores de las cookies se pueden manipular desde el DevTools

//2. ¿Por qué setcookie() debe ejecutarse antes de enviar contenido?

//Se ejecuta antes de enviar el contenido ya que las cookies se ejecutan en la cabecera y si lo pones despues las
//cabeceras ya estarian cerradasy saltaria un error

//3. ¿Qué diferencia práctica existe entre una cookie de preferencia y una cookie que identifica una sesión autenticada?

// Pues la cookie de preferencia sirve pues para almacenar eso preferencias como el tema y cosas asi. Estas cookies se quedan en el
//navegador del cliente y puede ser leida y modificada mientras que la otra los datos residen en ek servidor y el navegador solo almacenan
//un iddentificador

?>
<!doctype html>
<html lang=<?=htmlspecialchars($idioma)?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body class="<?=htmlspecialchars($theme)?>">
    <form method="post">
        <label for="theme">Selecciona un tema:</label>
        <select id="theme" name="theme">
            <option value="light" <?= $theme === "light"? "selected": ""?>>Claro</option>
            <option value="dark" <?= $theme === "dark"? "selected": ""?>>Oscuro</option>
        </select>
        <br>
        <label for="idioma">Selecciona un idioma:</label>
        <select id="idioma" name="idioma">
            <option value="es" <?= $idioma === "es"? "selected": ""?>>Español</option>
            <option value="en" <?= $idioma === "en"? "selected": ""?>>Ingles</option>
        </select>
        <br>
        <label for="numElementos">Selecciona un numero de elementos:</label>
        <select id="numElementos" name="numElementos">
            <option value="10" <?= $elemento === "10"? "selected": ""?>>10</option>
            <option value="20" <?= $elemento === "20"? "selected": ""?>>20</option>
            <option value="50" <?= $elemento === "50"? "selected": ""?>>50</option>
        </select>
        <br>
        <p>La pagina esta en <?= $idioma ==="es" ?"español" : "ingles" ?></p>
        <p>Elementos seleccionados:<?=htmlspecialchars($elemento)?></p>
        <button type="submit" name="accion" value="aplicar">Aplicar</button>
        <br>
        <button type="submit" name="accion" value="restablecer">Restablecer</button>
    </form>

</body>
</html>
