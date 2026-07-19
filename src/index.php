<?php

$host = "db";
$user = "root";
$password = "123456";
$database = "practica";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>Hola Mundo desde Docker</h1>";
echo "<p>Conectado correctamente a MySQL.</p>";

?>