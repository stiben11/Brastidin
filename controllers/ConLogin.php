<?php

session_start();

require_once __DIR__ . '/../config/db.php';      
require_once __DIR__ . '/../models/Empleado.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/login.php");
    exit();
}

// Obtenemos datos del formulario
$usuario  = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

// Validación 
if ($usuario === '' || $password === '') {
    header("Location: ../views/login.php?error=" . urlencode("Complete usuario y contraseña"));
    exit();
}

$model = new Empleado($conexion);
$empleado = $model->verificarCredenciales($usuario, $password);

if ($empleado === false) {
    header("Location: ../views/login.php?error=" . urlencode("Usuario o contraseña incorrectos"));
    exit();
}

//  regenerar id de sesión
session_regenerate_id(true);

// Guardamos datos
$_SESSION['idEmpleado'] = (int)$empleado['idEmpleado'];
$_SESSION['nombre']     = $empleado['nombre'];
$_SESSION['idRol']      = (int)$empleado['idRol'];

// Guardamos la sesión en la BD
$idSesion = $model->crearSesionActiva($_SESSION['idEmpleado']);
if ($idSesion !== false) {
    $_SESSION['idSesion'] = $idSesion;
}

// Redirigimos según rol 
switch ($_SESSION['idRol']) {
    case 1: 
        header("Location: ../controllers/ConAdminDashboard.php");
        break;
    case 2: 
        header("Location: ../controllers/ConMesero.php");
        break;
    case 3: 
        header("Location: ../controllers/ConChef.php");
        break;
    case 4: 
        header("Location: ../controllers/ConCaja.php");
        break;
    default:
        header("Location: ../views/login.php?error=" . urlencode("Rol no válido"));
}
exit();
?>
