### 1. ¿Qué estado se almacena en cliente y cuál en servidor? ¿Por qué?
En el cliente (en cookies) guardamos las preferencias de la página, que son el tema (claro u oscuro) y el tamaño (normal o compacto). Se guardan ahí porque no son datos privados ni importantes, y así si cierras sesión o cierras el navegador se siguen acordando de cómo lo tenías puesto.
En el servidor (en `$_SESSION`) guardamos los datos del usuario que ha iniciado sesión (id, username, email y role) y la hora de su última actividad. Esto va en el servidor para que el usuario no pueda abrir las DevTools y cambiarse el rol a `organizer` por la cara.

### 2. ¿Qué diferencia existe entre la cookie de preferencias y la cookie de sesión?
La cookie de preferencias guarda directamente los valores (`claro`, `oscuro`, etc.) durante 30 días y no se borra cuando haces logout.
La cookie de sesión (`PHPSESSID`) no guarda tus datos, solo guarda un identificador para que el servidor sepa qué sesión de `$_SESSION` es la tuya. Además lleva `HttpOnly` para que no se pueda leer desde JavaScript y se borra al cerrar sesión.

### 3. ¿Qué medidas has aplicado al autenticar al usuario?
El formulario de login se envía por POST para que no salga la contraseña en la URL. Las contraseñas no están en texto plano, están encriptadas con `password_hash()` en `data/users.php` y se comprueban con `password_verify()`. Si el login está bien, se regenera el ID de sesión con `session_regenerate_id(true)` y si falla siempre sale un error genérico ("Credenciales incorrectas") para no dar pistas de si el correo existe o no.

### 4. ¿Dónde y cómo se realiza la autorización?
La autorización se hace siempre en el servidor antes de cargar la vista, usando las funciones de `app/auth.php`. En `dashboard.php` llamamos a `requireAuth()` para que solo entren usuarios logueados, y en `organizer.php` llamamos a `requireRole('organizer')`. Así, aunque un `attendee` escriba `organizer.php` directamente en la barra de direcciones, el servidor le corta el paso y le devuelve un error 403.

### 5. ¿Qué protege el token CSRF y qué no protege?
El token CSRF protege el formulario de logout para asegurarnos de que la petición POST viene de nuestra propia página y no de otra web externa que intente cerrarte la sesión sin querer.
Lo que no protege son las peticiones GET ni tampoco evita que alguien entre a tu cuenta si ya sabe tu correo y tu contraseña.

### 6. ¿Cómo se controla la expiración de la sesión?
En `app/session.php` guardamos la hora de la última actividad en `$_SESSION['last_activity']` usando `time()`. Cada vez que el usuario carga una página, se resta la hora actual menos esa hora guardada. Si pasan más de 1200 segundos (20 minutos), se destruye la sesión y se le redirige a `login.php?expired=1` para que le salga el aviso de que la sesión ha caducado.

### 7. ¿Qué herramientas has utilizado para comprobar que el flujo funciona?
He usado sobre todo las DevTools del navegador: la pestaña **Application** para ver las cookies (`theme`, `size` y `PHPSESSID`) y manipularlas a mano en las pruebas, y la pestaña **Network** para comprobar que cargaba el CSS, las redirecciones y el código 403. También he usado el servidor integrado de PHP desde PhpStorm y algún `var_dump()` puntual mientras probaba por qué no iba algo (ya quitados).

### 8. ¿Qué cambiarías al introducir una base de datos real en una unidad posterior?
Quitaría el archivo `data/users.php` y guardaría los usuarios en una base de datos (como MySQL usando PDO) para buscarlos por email con una consulta en el login. También se podría añadir una página de registro para crear cuentas nuevas, y guardaría las preferencias de tema y tamaño en la base de datos para no depender de las cookies del navegador.