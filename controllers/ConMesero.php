<?php


session_start();

if (!isset($_SESSION['idEmpleado']) || !in_array($_SESSION['idRol'], [1, 2])) {
    header("Location: ../views/login.php");
    exit();
}

require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../models/Mesero.php';

$mesero = new Mesero($conexion);
$idMesero = $_SESSION['idEmpleado'];

//  Crear orden
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['accion'] ?? '') === 'crear_orden') {
    $idMesa = $_POST['idMesa'];
    $idOrden = $mesero->crearOrden($idMesa, $idMesero);
    header("Location: ConMesero.php?idOrden=$idOrden");
    exit();
}

//  Agregar detalle a orden
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['accion'] ?? '') === 'agregar_detalle') {
    $mesero->agregarDetalle($_POST['idOrden'], $_POST['idPlato'], $_POST['cantidad']);
    header("Location: ConMesero.php?idOrden=".$_POST['idOrden']);
    exit();
}

// AEntregar orden 
if (isset($_GET['accion']) && $_GET['accion'] === 'entregar' && isset($_GET['idOrden'])) {
    $mesero->entregarOrden($_GET['idOrden']);
    header("Location: ConMesero.php");
    exit();
}

// ✅  Cancelar orden vacía
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['accion'] ?? '') === 'cancelar_orden') {
    $idOrden = $_POST['idOrden'];
    if ($mesero->esOrdenVacia($idOrden)) {
        $mesero->cancelarOrden($idOrden);
    }
    header("Location: ConMesero.php");
    exit();
}

// Listar mesas libres
$mesas = $mesero->listarMesasLibres();

// Listar órdenes del mesero actual
$ordenes = $mesero->listarOrdenesMesero($idMesero);

// Si hay una orden seleccionada en la URL
$idOrden = $_GET['idOrden'] ?? null;
$detalles = $idOrden ? $mesero->listarDetalles($idOrden) : [];
$ordenActual = $idOrden ? $mesero->buscarOrden($idOrden) : null;

require_once __DIR__.'/../views/mesero.php';
