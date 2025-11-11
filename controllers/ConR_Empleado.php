<?php
session_start();
if (!isset($_SESSION['idEmpleado']) || ($_SESSION['idRol'] ?? 0)!=1) {
    header("Location: /restaurante/views/login.php?error=" . urlencode("Acceso no autorizado"));
    exit();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/R_Empleado.php';

$model = new R_Empleado($conexion);
$empleados = $model->listar();
$empleadoEditar = null;

// Crear
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['accion']??'')==='crear'){
    $model->crear(trim($_POST['nombre']),trim($_POST['usuario']),$_POST['contrasena'],(int)$_POST['rol'],(int)$_POST['estado']);
    header("Location: /restaurante/controllers/ConR_Empleado.php?mensaje=".urlencode("Empleado creado"));
    exit();
}

// Editar
if (($_GET['accion']??'')==='editar' && isset($_GET['id'])){
    $empleadoEditar = $model->buscar((int)$_GET['id']);
}

// Actualizar
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['accion']??'')==='actualizar'){
    $model->actualizar((int)$_POST['idEmpleado'],trim($_POST['nombre']),trim($_POST['usuario']),(int)$_POST['rol'],(int)$_POST['estado']);
    header("Location: /restaurante/controllers/ConR_Empleado.php?mensaje=".urlencode("Empleado actualizado"));
    exit();
}

// Eliminar
if (($_GET['accion']??'')==='eliminar' && isset($_GET['id'])){
    $model->eliminar((int)$_GET['id']);
    header("Location: /restaurante/controllers/ConR_Empleado.php?mensaje=".urlencode("Empleado eliminado"));
    exit();
}

require_once __DIR__ . '/../views/empleados.php';
