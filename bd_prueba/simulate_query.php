<?php
// simulate_db.php

function simulate_database_query() {
    echo "<!-- [Simulación] Conectando a la base de datos... -->\n";
    usleep(500000);
    echo "<!-- [Simulación] Conexión establecida con 'mydatabase'. -->\n";
    echo "<!-- [Simulación] Ejecutando consulta: SELECT id, name, email FROM users -->\n";
    usleep(500000);

    $simulatedData = [
        ['id' => 101, 'name' => 'Simón Virtual', 'email' => 'simon.virtual@example.com'],
        ['id' => 102, 'name' => 'Lucía Fantasma', 'email' => 'lucia.fantasma@example.com'],
        ['id' => 103, 'name' => 'Pedro Prueba', 'email' => 'pedro.prueba@example.com'],
    ];

    echo "<!-- [Simulación] Consulta completada. Se encontraron " . count($simulatedData) . " resultados. -->\n";
    echo "<!-- [Simulación] Cerrando conexión... -->\n";

    return $simulatedData;
}
?>
