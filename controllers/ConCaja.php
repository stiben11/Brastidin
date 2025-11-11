<?php

session_start();

if (!isset($_SESSION['idEmpleado']) || !in_array($_SESSION['idRol'], [1, 4])) {
    header("Location: ../views/login.php?error=" . urlencode("Acceso no autorizado"));
    exit();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Caja.php';

$caja = new Caja($conexion);

//  Registrar pago 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idOrden'], $_POST['metodo'])) {
    $idOrden = (int)$_POST['idOrden'];
    $metodo = $_POST['metodo'];

    $ok = $caja->registrarPago($idOrden, $metodo);

    if ($ok) {
        $_SESSION['msg'] = "Pago registrado con éxito.";
    } else {
        $_SESSION['error'] = "Error: la orden ya fue pagada o no se pudo registrar.";
    }

    header("Location: ConCaja.php");
    exit();
}

//  Listar órdenes 
$ordenes = $caja->listarOrdenesPendientes();


require_once __DIR__ . '/../views/caja.php';
