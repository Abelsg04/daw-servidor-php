<?php
$peliculas = [
        ["titulo" => "Dune", "genero" => "Ciencia ficción", "anio" => 2021, "duracion" => 155],
        ["titulo" => "Interstellar", "genero" => "Ciencia ficción", "anio" => 2014, "duracion" => 169],
        ["titulo" => "Parasite", "genero" => "Drama", "anio" => 2019, "duracion" => 132],
        ["titulo" => "The Batman", "genero" => "Acción", "anio" => 2022, "duracion" => 176],
        ["titulo" => "Whiplash", "genero" => "Drama", "anio" => 2014, "duracion" => 106]
];
$generoBuscado=trim($_GET["genero"] ?? "");
$duracionBuscado=trim($_GET["duracion"] ?? "");
$resultados=[];
if ($generoBuscado!==""&&$duracionBuscado!==""){

    foreach ($peliculas as $pelicula) {
        if ($generoBuscado===$pelicula["genero"]&&$duracionBuscado>=$pelicula["duracion"]){
            $resultados[] = $pelicula;
        }
    }
}
//1. ¿Por qué GET es más apropiado que POST para este caso?

//GET es mas adecuado a mi parecer por que al tratarse de una busqueda de elementos ya quue aparece en el URL y puede copiarse y es mas comodo
//que un POST que va todo por otro lado


//2. ¿Qué ventaja tiene que la consulta aparezca en la URL?

//Al aparecer la consulta en la URL se puede copiar y compartir y es mas intuitivo

//3. ¿Qué información procedente del cliente estás validando?

//Se validan lo quue el usuuario pone en los formularios el genero y la duracion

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
<form action="Ejercicio3.php" method="get">
    <label for="genero">Genero</label>
    <input type="text"
           id="genero"
           name="genero">
    <label for="duracion">Duracion Maxima</label>
    <input type="number"
           id="duracion"
           name="duracion">
    <button type="submit">Enviar</button>
</form>
<?php
if (count($resultados) > 0){
    echo "<h2>Películas encontradas:</h2>";
    foreach ($resultados as $peli){
        ?>
        <h1> <?=$peli["titulo"]?> </h1>
        <p>Genero: <?=$peli["genero"]?> </p>
        <p>Duracion: <?=$peli["duracion"]?> </p>
        <?php
    }
}elseif($generoBuscado!==""&&$duracionBuscado!==""){
    echo "<h2>No se han encontrado resultados </h2>";
}
?>
</body>
</html>