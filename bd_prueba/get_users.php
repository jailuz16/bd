<?php
// get_users.php

/*
require_once 'db.php';

$sql = "SELECT id, name, email FROM users";
$result = $conn->query($sql);

// Cargar resultados en un array asociativo
$users = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

$conn->close();
*/
require_once 'simulate_query.php';
$users = simulate_database_query();

?>
