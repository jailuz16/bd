<?php
// test_connection.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydatabase"; // Asegúrate que esta base exista en phpMyAdmin


// Habilita excepciones para mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    echo "✅ Conexión exitosa a la base de datos '$dbname'.";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "❌ Error al conectar a la base de datos: " . $e->getMessage();
}
?>
