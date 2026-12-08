<?php

$serverName = getenv("DB_HOST") ?: "localhost";
$userName = getenv("DB_USER") ?: "usuario";
$password = getenv("DB_PASS") ?: "cambia_esta_contraseña";
$dbName = getenv("DB_NAME") ?: "formulari";

// Creacion de la conexion

$conn = mysqli_connect($serverName, $userName, $password, $dbName);

if (mysqli_connect_errno()){
    echo "Failed to connect!";
    exit();

}