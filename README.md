Taller PHP - Simulación de Base de Datos y Listado de Usuarios

Este taller está desarrollado en PHP y tiene como objetivo mostrar cómo estructurar una aplicación sencilla que liste usuarios en una tabla HTML, pero sin necesidad de una conexión real a MySQL. 
En su lugar, se utiliza una simulación mediante arreglos, lo que permite probar y comprender la lógica de un sistema sin depender de una base de datos externa.

Descripción General
El sistema está diseñado de manera modular, separando las responsabilidades en distintos archivos:
-db.php: contiene la simulación de la base de datos, donde se define un arreglo con usuarios de ejemplo.
-get_users.php: gestiona la obtención de los usuarios definidos en la simulación.
-simulate_query.php: representa el proceso de realizar una consulta SQL, pero sobre los datos simulados.
-test_connection.php: permite verificar que la conexión simulada funciona correctamente.
-index.php: es la vista principal que muestra en el navegador una tabla HTML con la lista de usuarios obtenidos.

Requisitos
-Tener instalado un servidor local como XAMPP o cualquier servidor con soporte para PHP versión 7.4 o superior.
-Colocar los archivos del proyecto en la carpeta correspondiente del servidor web (por ejemplo, en htdocs si se usa XAMPP).

Funcionamiento
-La base de datos no es real: está reemplazada por un arreglo definido en el archivo db.php.
-El archivo get_users.php actúa como intermediario para obtener los usuarios.
-El archivo simulate_query.php permite representar cómo funcionaría una consulta en una base de datos real.
-El archivo test_connection.php asegura que la “conexión” simulada está disponible.
-index.php muestra los resultados en una tabla HTML con columnas para ID, Nombre y Correo electrónico.



Validación: test_connection.php garantiza que la lectura es correcta.

Presentación: index.php organiza y muestra los datos en la interfaz del naveg
