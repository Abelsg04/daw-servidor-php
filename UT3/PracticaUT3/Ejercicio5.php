<?php
//Parte final · explicación técnica
//1. ¿Por qué has utilizado GET para la búsqueda?

//Por quue permite actualizar la pagina sin peligro compartir la URL y es mas intuitivo al ver la URL

//2. ¿Por qué POST para la reserva?

//Se usa cuuando se va a modificar el estado del servidor o se envian datos personales

//3. ¿Qué datos recibidos del cliente has tenido que validar?

//Se validan todos por que los datos del cliente no son fiables

//4. ¿Qué diferencia existe entre validar y escapar?

//Validar es verificar que uun dato cumple las reglas que tu impones y escapar es cuando tu pasas a el navegador
//datos "Conflictivos" en string para que asi sean inofensibos segun he entendifo en clase es para que los atacantes no
//inserten codigo

//5. ¿Qué responsabilidades has separado en funciones?

//He sacado validaciones que puedan ser repetitivas

//6. ¿Dónde utilizas arrays multidimensionales?

//Pues como en el ejercicio 3 cuando tenias varias peliculas y esas peliculas tenian varios datos diferentes dentro

//7. ¿Qué ocurriría si alguien enviase manualmente un ID de juego inexistente?

//Pues en mi caso si no existe el juego no lo aceptaria y sacaria un error si no lo controlas pues se lo tragaria

//8. ¿Qué mejora arquitectónica introducirías si esta aplicación creciese mucho?

//La verdad que no lo se

?>