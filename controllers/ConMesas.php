<?php

session_start();

require_once __DIR__ . '/../config/db.php';   
require_once __DIR__ . '/../models/Mesa.php'; 

$mesa = new Mesa($conexion); 


// CREAR mesa

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    $numeroMesa = (int) $_POST['numeroMesa'];

    // validacion 
    if (!$mesa->crear($numeroMesa)) {
        $_SESSION['error'] = " El número de mesa ya existe o es inválido.";
    } else {
        $_SESSION['success'] = " Mesa creada correctamente.";
    }

    header("Location: ConMesas.php");
    exit();
}


// ELIMINAR mesa

if (($_GET['accion'] ?? '') === 'eliminar' && isset($_GET['id'])) {
    $mesa->eliminar((int)$_GET['id']);
    $_SESSION['success'] = " Mesa eliminada correctamente.";
    header("Location: ConMesas.php");
    exit();
}


// LISTAR mesas 

$mesas = $mesa->listar();

require_once __DIR__ . '/../views/mesas.php';
