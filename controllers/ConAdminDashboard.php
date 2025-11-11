<?php

session_start();

// Validación
if (!isset($_SESSION['idEmpleado']) || ($_SESSION['idRol'] ?? 0) != 1) {
    header("Location: ../views/login.php?error=" . urlencode("Acceso no autorizado"));
    exit();
}

// Cargamos la conexión y el modelo
require_once __DIR__ . '/../config/db.php';         
require_once __DIR__ . '/../models/Estadisticas.php';



// Instanciamos el modelo 
$model = new Estadisticas($conexion);

$pedidosActivos   = $model->contarPedidosActivos();
$mesasOcupadas    = $model->contarMesasOcupadas();
$mesasLibres      = $model->contarMesasLibres();
$ventasHoy        = $model->ventasHoy();
$empleadosActivos = $model->empleadosActivos();

$ventas7          = $model->ventasUltimos7Dias();   
$pedidosPorEstado = $model->pedidosPorEstado();    
$pedidosRecientes = $model->pedidosRecientes(10);   


require_once __DIR__ . '/../views/admin.php';
