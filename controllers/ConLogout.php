<?php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Empleado.php';

$model = new Empleado($conexion);

//  cerramos la sesión en BD
if (isset($_SESSION['idEmpleado'])) {
    $model->cerrarSesionActiva((int)$_SESSION['idEmpleado']);
}

// destruir la sesión PHP
$_SESSION = [];
session_destroy();

header("Location: ../views/login.php?mensaje=" . urlencode("Sesión cerrada correctamente"));
exit();
?>
