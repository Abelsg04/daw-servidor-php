# Ejercicio 1: Centro de Preferencias Persistentes

## Análisis: ¿Por qué cookies y no sesiones o localStorage?

En este caso, como estamos trabajando con datos que no son sensibles ni críticos (como el idioma, el tema visual y el número de elementos a mostrar en pantalla), lo más indicado es utilizar **cookies**, ya que están pensadas precisamente para este tipo de preferencias.

* **Sesiones:** No tiene sentido usarlas aquí porque no queremos saturar ni guardar en nuestro servidor todos estos datos de los usuarios cuando realmente no son relevantes a nivel de seguridad o negocio.
* **localStorage:** Tampoco tiene mucho sentido utilizarlo existiendo las cookies, que se envían automáticamente al servidor PHP en cada petición para generar la página directamente con las preferencias aplicadas.

---

## Configuración de seguridad y proyecto (`Secure`, `HttpOnly` y Composer)

* **`Secure`:** Al crear las cookies no he añadido el atributo `secure`, ya que por defecto se queda en `false`. Ponerlo en `true` en esta práctica sería un problema porque en desarrollo local no estoy usando HTTPS y las cookies dejarían de funcionar (en un entorno de producción con HTTPS sí habría que activarlo).
* **`HttpOnly`:** Sí lo he activado (`true`) porque estas cookies solo sirven para gestionar preferencias visuales desde PHP y no necesitan interactuar con JavaScript. De esta manera nos aseguramos de que ningún script malicioso pueda acceder a ellas.
* **`composer.json`:** Al iniciar el proyecto he ejecutado `composer init` para generar el archivo descriptor, rellenando las opciones básicas (como mi nombre y correo) y dejando el resto de la configuración por defecto.

---

## Proceso de aprendizaje y reflexión personal

La verdad es que al empezar este ejercicio me llegué a replantear si realmente sabía programar en PHP. Me tiré un buen rato mirando la pantalla sin saber por dónde empezar, hasta el punto de ponerme a repasar prácticas anteriores pensando que no sabía lo suficiente para afrontar esto.

Sin embargo, al final no hacía falta tanto: leyendo la presentación de clase y con un poco de ayuda de la IA en puntos concretos, conseguí sacarlo adelante. Fui haciéndolo poco a poco sin ayuda, imitando los ejemplos de los apuntes, hasta que me topé con una pared al intentar borrar las cookies para restablecer los valores iniciales. Ahí la IA me enseñó un truco muy práctico: guardar la configuración en una variable reutilizable (tanto para crear como para borrar cookies) en lugar de repetir tres veces el array entero dentro de `setcookie()`.

---

## Cómo he estructurado mi solución

El funcionamiento del archivo se divide en los siguientes pasos:

1. **Listas blancas:** En la primera parte del documento defino los arrays donde dejo claro qué elementos y valores se pueden seleccionar.
2. **Detección del formulario (`POST`):** Compruebo con el típico `if` si la petición llega por `POST`.
3. **Opción de Restablecer:** Aquí entraba la parte que no sabía cómo plantear y en la que me apoyé en la IA: `if (isset($_POST["accion"]) && $_POST["accion"] === "restablecer")`. Aunque en realidad es sencillo de pensar, no se me ocurría dónde encajarlo. Dentro de este bloque creo la variable con las opciones de borrado (restando tiempo de vida a la cookie) y llamo a `setcookie()` para eliminarlas.
4. **Opción de Aplicar:** En el `else` es donde ocurre la lógica principal:
   * Primero recojo los datos asignando valores por defecto si faltan.
   * Hago las comprobaciones contra los arrays iniciales para asegurarme de que, si el valor no es válido, se asigne el valor por defecto.
   * Creo la variable con las opciones de guardado (duración de 30 días, `path`, etc.) y lanzo los `setcookie()`.
5. **Redirección:** Al terminar el `if / else`, redirijo la página para que se recargue y se apliquen los cambios.
6. **Lectura y revalidación (`GET`):** Justo debajo recupero los valores desde `$_COOKIE` (como `$theme = $_COOKIE["theme"] ?? "light"`) y vuelvo a validarlos contra las listas blancas por si el usuario manipula las cookies manualmente desde las herramientas de desarrollador.

---

*Nota: El contenido y las reflexiones de este archivo han sido redactados íntegramente por mí; únicamente he utilizado la IA para corregir faltas y darle un formato `.md` más limpio y organizado.*