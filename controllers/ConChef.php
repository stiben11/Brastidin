<?php
session_start();


if (!isset($_SESSION['idEmpleado']) || !in_array($_SESSION['idRol'], [1, 3])) {
    header("Location: ../views/login.php?error=" . urlencode("Acceso no autorizado"));
    exit();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Chef.php';

$chef = new Chef($conexion);

// Cambiar estado det de orden
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idDetalle'], $_POST['nuevoEstado'])) {
    $idDetalle = (int)$_POST['idDetalle'];
    $nuevoEstado = $_POST['nuevoEstado'];

    $chef->actualizarEstadocDetalle($idDetalle, $nuevoEstado);
    header("Location: ConChef.php");
    exit();
}

//  Listar órdenes 
$ordenes = $chef->listarOrdenesCocina();

require_once __DIR__ . '/../views/chef.php';
