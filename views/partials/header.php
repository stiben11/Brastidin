<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= $title ?? "Restaurante" ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3">
  <a class="navbar-brand fw-bold text-primary" href="">
    <img src="/restaurante/assets/logo.png" alt="logo" width="54" class="me-2">BraStinDin
  </a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="menuNav">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <?php if(in_array($_SESSION['idRol'] ?? 0, [1])): ?>
        <li class="nav-item"><a class="nav-link <?= ($activePage ?? '')==='dashboard'?'active':'' ?>" href="/restaurante/controllers/ConAdminDashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link <?= ($activePage ?? '')==='menu'?'active':'' ?>" href="/restaurante/controllers/ConMenu.php"><i class="bi bi-journal-bookmark"></i> Menú</a></li>
        <li class="nav-item"><a class="nav-link <?= ($activePage ?? '')==='mesas'?'active':'' ?>" href="/restaurante/controllers/ConMesas.php"><i class="bi bi-table"></i> Mesas</a></li>
        <li class="nav-item"><a class="nav-link <?= ($activePage ?? '')==='empleados'?'active':'' ?>" href="/restaurante/controllers/ConR_Empleado.php"><i class="bi bi-people"></i> Empleados</a></li>
      <?php endif; ?>

      <?php if(in_array($_SESSION['idRol'] ?? 0, [1,2])): ?>
        <li class="nav-item"><a class="nav-link <?= ($activePage ?? '')==='mesero'?'active':'' ?>" href="/restaurante/controllers/ConMesero.php"><i class="bi bi-list-check"></i> Mesero</a></li>
      <?php endif; ?>

      <?php if(in_array($_SESSION['idRol'] ?? 0, [1,3])): ?>
        <li class="nav-item"><a class="nav-link <?= ($activePage ?? '')==='chef'?'active':'' ?>" href="/restaurante/controllers/ConChef.php"><i class="bi bi-egg-fried"></i> Chef</a></li>
      <?php endif; ?>

      <?php if(in_array($_SESSION['idRol'] ?? 0, [1,4])): ?>
        <li class="nav-item"><a class="nav-link <?= ($activePage ?? '')==='caja'?'active':'' ?>" href="/restaurante/controllers/ConCaja.php"><i class="bi bi-cash"></i> Caja</a></li>
      <?php endif; ?>
    </ul>

    <div class="dropdown">
      <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" data-bs-toggle="dropdown">
        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width:35px;height:35px;">
          <?= strtoupper(substr($_SESSION['nombre'] ?? 'U',0,1)) ?>
        </div>
        <span><?= htmlspecialchars($_SESSION['nombre'] ?? 'Usuario') ?></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li class="px-3 py-2">
          <strong><?= htmlspecialchars($_SESSION['nombre'] ?? '') ?></strong><br>
          <small class="text-muted">
            <?php
              switch($_SESSION['idRol'] ?? 0){
                case 1: echo "Administrador"; break;
                case 2: echo "Mesero"; break;
                case 3: echo "Chef"; break;
                case 4: echo "Cajero"; break;
                default: echo "Usuario"; break;
              }
            ?>
          </small>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="/restaurante/controllers/ConLogout.php"><i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión</a></li>
    </div>
  </div>
</nav>

<div class="container-fluid my-4 flex-grow-1">
