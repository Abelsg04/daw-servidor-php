# Vertexia Consulting · Proyecto inicial de DWES UT4

Este proyecto es el punto de partida del examen práctico. Vas a completar un portal interno donde el personal consulta sus proyectos y, si tiene perfil manager, revisa partes de horas.

El portal no usa base de datos. Los datos de prueba están en arrays PHP. Una aprobación correcta solo muestra una confirmación: no cambia los arrays ni guarda el resultado.

## Recorrido esperado

1. Una persona entra con su email y contraseña.
2. Después del acceso, ve solo los proyectos que tiene asignados.
3. Elige un proyecto activo. La selección se mantiene durante la sesión.
4. La preferencia de visualización del dashboard puede ser comfortable o compact y debe mantenerse durante 30 días, incluso después de cerrar sesión.
5. Una persona manager puede revisar los partes del proyecto activo. Solo puede simular la aprobación de un parte pendiente de ese proyecto.
6. Al cerrar sesión, termina la sesión autenticada y se conserva la preferencia visual.

La preferencia cambia la densidad del dashboard: **comfortable** deja más espacio entre tarjetas y filas para facilitar la lectura; **compact** reduce esos espacios para mostrar más información a la vez. No cambia los permisos ni los datos. La hoja de estilos ya contiene ambos modos.

## Perfiles y ejemplos

| Persona | Perfil | Proyectos asignados |
| --- | --- | --- |
| Marta Sánchez | Manager | 101, 102 y 103 |
| Laura Martín | Consultant | 101 y 103 |
| Diego Ruiz | Consultant | 102 |

| Proyecto | Cliente | Estado |
| --- | --- | --- |
| 101 · Atlas ERP | Northwind Retail | Desarrollo |
| 102 · Helios CRM | Contoso Services | Análisis |
| 103 · Orion Portal | Fabrikam Logistics | Mantenimiento |

Casos importantes para las comprobaciones:

- El parte 501 pertenece al proyecto 101, está pendiente y corresponde a Laura.
- El parte 502 también pertenece al proyecto 101, pero ya está aprobado.
- El parte 503 pertenece al proyecto 102. No debe aceptarse si el proyecto activo es el 101.
- El parte 504 pertenece al proyecto 103 y está pendiente.

## Credenciales de prueba

- Marta (manager): marta.manager@vertexia.local · Manager123!
- Laura (consultant): laura.consultant@vertexia.local · Consultant123!
- Diego (consultant): diego.consultant@vertexia.local · Consultant2!

Los arrays completos de usuarios, proyectos y partes están en la carpeta data. No los reescribas para resolver las validaciones.

## Arranque

Requiere PHP 8.4 o superior. Desde la carpeta raíz del proyecto, ejecuta:

    php -v
    php -S localhost:8000 -t public

Abre http://localhost:8000. No hace falta instalar dependencias ni ejecutar Composer. La hoja de estilos es local y el proyecto funciona sin conexión a Internet.

## Mapa del proyecto

| Ruta | Contenido |
| --- | --- |
| public/index.php | Página de entrada al portal. |
| public/login.php | Formulario de acceso y lógica de autenticación pendiente. |
| public/preferences.php | Selector de preferencia visual y cookie pendiente. |
| public/dashboard.php | Proyectos asignados, proyecto activo y lógica de sesión pendiente. |
| public/approve.php | Partes del proyecto activo y simulación de aprobación pendiente. |
| public/logout.php | Finalización de sesión pendiente. |
| public/partials/ | Marco visual común, navegación y cabecera. |
| public/assets/styles.css | Diseño responsive del portal. |
| app/bootstrap.php | Configuración e inicio de sesión; carga los arrays. |
| app/auth.php | Funciones auxiliares de autenticación; completa los bloques indicados. |
| app/security.php | Escape de salida HTML. |
| data/ | Datos de prueba completos e inmutables para el ejercicio. |

## Cómo trabajar

- Completa únicamente la lógica señalada con TODO EXAMEN. El HTML y el CSS del portal ya están preparados.
- Usa POST para las operaciones que cambian estado.
- Valida en el servidor los datos recibidos del navegador y comprueba identidad, rol y pertenencia al proyecto.
- Escapa cualquier dato dinámico al incluirlo en HTML.
- No añadas base de datos, framework ni librerías de autenticación.
- El diseño visual está proporcionado como soporte y no forma parte de la calificación.
- La rúbrica y el enunciado indican los puntos de cada tarea.

## Respuestas y pruebas que debes entregar en este README

### Parte 1 · Decisiones sobre estado

Completa la tabla y justifica cada decisión por su duración, sensibilidad, manipulación posible y necesidad de compartir el estado entre peticiones.

| Dato | Dónde lo guardarías | Justificación |
| --- | --- | --- |
| Preferencia visual | En una cookie | Ya que no es un dato sensible y no me importa con que usuario entres |
| Usuario autenticado | Sesion | El usuario autenticado es algo ams personal que hay que verificar y no se puede hacer con una cookie es preferible con una sesion para que no cambie roles ni nada |
| Proyecto activo | Sesion | Cada persona tiene un proyecto activo diferente entonces se guarda con la sesion |
| Rol del usuario | sesion | Tambien el rol tiene que estar en la sesion para que el usuario no se pueda cambiar a admin |
| Contraseña del formulario | Servidor | La contraseña realmente se cifra con hash lo cual es un proceso irreversible y cuando el usuario pone la contraseña se compara con el hash y se acepta |

Compara en 4–6 líneas el login tradicional con sesión de servidor y una solución basada en Bearer Token. Explica qué transporta cada petición y por qué un token no es automáticamente más seguro.
### Parte 4
- En ninguna de las dos se necesita iniciar una session yo lo quitaria
- En el siguiente fragmento no hace falta poner  $id = $_GET["id"]; te sirve con: echo "Parte aprobado: " . $_GET["id"];
- En el segundo fragmento haces un echo pero no es en la pagina web 
- El rol esta super prohibido en una cookie deberia meterlo dentro de una sesion
- 
### Parte 5.2 · Resultado de pruebas

Anota cinco pruebas distintas, con el resultado observado. Incluye al menos dos resultados correctos y tres rechazos o redirecciones.

| Caso probado | Resultado observado | ¿Correcto? |
| --- | --- | --- |
| 1 login valido| El login se valida y entras como usuario comprobando si el correo tiene un formato adecuado y la contraseña es correcta | Si |
| 2 contraseña incorrecta| No se inicia la sesion ya que se a comprobado al contraseña con el hash y te da un mensaje generico de credenciales incorrectos |  |
| 3 acceso anonimo a dashboard| Gracias a la funcion requireAuth() te redirige directamente a la pagina 8000/auth/login.php |  |
| 4 |  |  |
| 5 |  |  |
