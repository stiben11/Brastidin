<?php

// Datos de conexión
$host   = "localhost";   
$user   = "root";        
$pass   = "Root123!";            
$db     = "RestauranteDB"; 
$puerto = 3306;         

// Crear conexión
$conexion = new mysqli($host, $user, $pass, $db, $puerto);

if ($conexion->connect_errno) {
    die(" Error de conexión a MySQL: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

?>
