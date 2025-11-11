<?php


session_start();


if (!isset($_SESSION['idEmpleado']) || $_SESSION['idRol'] != 1) {
    header("Location: ../views/login.php?error=" . urlencode("Acceso no autorizado"));
    exit();
}

// Conexión y modelos
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Categoria.php';


$menu = new Menu($conexion);
$categoria = new Categoria($conexion);



// Crear platillo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    $menu->crear($_POST['nombre'], $_POST['precio'], $_POST['idCategoria']);
    header("Location: ConMenu.php");
    exit();
}

// Actualizar platillo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'actualizar') {
    $menu->actualizar($_POST['idPlatillo'], $_POST['nombre'], $_POST['precio'], $_POST['idCategoria']);
    header("Location: ConMenu.php");
    exit();
}

// Editar 
if (($_GET['accion'] ?? '') === 'editar' && isset($_GET['id'])) {
    $platilloEditar = $menu->buscar((int)$_GET['id']);
}

// Eliminar
if (($_GET['accion'] ?? '') === 'eliminar' && isset($_GET['id'])) {
    $menu->eliminar((int)$_GET['id']);
    header("Location: ConMenu.php");
    exit();
}


// Crear categoría
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear_categoria') {
    $nombre = trim($_POST['nombre']);
    if (!empty($nombre)) {
        $categoria->crear($nombre);
    }
    header("Location: ConMenu.php");
    exit();
}

// Eliminar categoría
if (($_GET['accion'] ?? '') === 'eliminar_categoria' && isset($_GET['id'])) {
    $categoria->eliminar((int)$_GET['id']);
    header("Location: ConMenu.php");
    exit();
}


// LISTADOS
$platillos  = $menu->listar();
$categorias = $categoria->listar();


require_once __DIR__ . '/../views/menu.php';
