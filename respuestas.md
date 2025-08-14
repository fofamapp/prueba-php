# Respuestas

*1. ¿Cuál es la diferencia entre == y === en JavaScript?*

- El operador == compara dos valores y los convierte al mismo tipo si es necesario antes de compararlos (comparación no estricta). El operador === compara tanto el valor como el tipo de dato, es decir, solo devuelve true si ambos son exactamente iguales y del mismo tipo (comparación estricta).

*2. ¿Qué es prepared statement en PHP y por qué se usa?*

- Un prepared statement en PHP es una forma de preparar una consulta SQL antes de ejecutarla. Se usa para evitar inyecciones SQL y para que la base de datos pueda optimizar la consulta. Primero se prepara la consulta con marcadores (?), luego se pasan los valores aparte.

*3. Explica brevemente cómo manejarías errores en una API que recibe datos desde JavaScript.*

- Yo validaría los datos que llegan y si hay un error, devolvería una respuesta con un mensaje de error y un código de estado HTTP adecuado (por ejemplo, 400 para datos incorrectos). En el frontend, mostraría ese mensaje al usuario.

*4. ¿Qué hace json_encode() y json_decode() en PHP?*

- json_encode() convierte un array o un objeto de PHP en un string JSON. json_decode() hace lo contrario: convierte un string JSON en un array o un objeto de PHP.