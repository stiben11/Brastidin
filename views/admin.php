<?php
// views/admin.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario sea administrador
if (!isset($_SESSION['idEmpleado']) || ($_SESSION['idRol'] ?? 0) != 1) {
    header("Location: ../../controllers/ConLogin.php?error=" . urlencode("Acceso no autorizado"));
    exit();
}

// Función auxiliar para badges
function badgeClassForEstado($estado) {
    switch ($estado) {
        case 'PENDIENTE': return 'badge bg-warning text-dark';
        case 'EN_PREPARACION': return 'badge bg-info text-dark';
        case 'LISTO': return 'badge bg-primary';
        case 'ENTREGADO': return 'badge bg-success';
        case 'CERRADO': return 'badge bg-secondary';
        default: return 'badge bg-light text-dark';
    }
}

$title = "Dashboard - Admin | Restaurante";
$activePage = "dashboard";

require __DIR__ . "/partials/header.php";
?>

<!-- 🔹 Tarjetas -->
<div class="row g-3">
  <div class="col-md-3">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <i class="bi bi-reception-4 fs-1 text-primary"></i>
        <h6 class="mt-2">Pedidos en curso</h6>
        <h3 class="fw-bold"><?= (int)($pedidosActivos ?? 0) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <i class="bi bi-table fs-1 text-info"></i>
        <h6 class="mt-2">Mesas ocupadas</h6>
        <h3 class="fw-bold"><?= (int)($mesasOcupadas ?? 0) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <i class="bi bi-door-open fs-1 text-success"></i>
        <h6 class="mt-2">Mesas libres</h6>
        <h3 class="fw-bold"><?= (int)($mesasLibres ?? 0) ?></h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <i class="bi bi-currency-dollar fs-1 text-warning"></i>
        <h6 class="mt-2">Ventas hoy</h6>
        <h3 class="fw-bold">$<?= number_format((float)($ventasHoy ?? 0), 0, ',', '.') ?></h3>
      </div>
    </div>
  </div>
</div>

<!-- 🔹 Gráficos y tabla -->
<div class="row mt-4">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header">Ventas últimos 7 días</div>
      <div class="card-body"><canvas id="salesChart" height="120"></canvas></div>
    </div>

    <div class="card mb-3">
    <div class="card-header">Estado de pedidos</div>
    <div class="card-body text-center">
      <div style="max-width: 350px; margin: 0 auto;">
        <canvas id="ordersChart"></canvas>
      </div>
    </div>
  </div>

    <div class="card">
      <div class="card-header">Pedidos recientes</div>
      <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr><th>#</th><th>Mesa</th><th>Mesero</th><th>Items</th><th>Total</th><th>Estado</th><th>Hora</th></tr>
          </thead>
          <tbody>
            <?php if (!empty($pedidosRecientes)): foreach ($pedidosRecientes as $p): ?>
              <tr>
                <td><?= $p['idOrden'] ?></td>
                <td><?= $p['numeroMesa'] ?></td>
                <td><?= $p['mesero'] ?></td>
                <td><?= $p['items'] ?></td>
                <td>$<?= number_format($p['total'],0,',','.') ?></td>
                <td><span class="<?= badgeClassForEstado($p['estado']) ?>"><?= $p['estado'] ?></span></td>
                <td><?= date('H:i', strtotime($p['fecha'])) ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="7" class="text-center text-muted">No hay pedidos</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  
<div class="col-lg-4">
  <div class="card mb-3">
    <div class="card-header">Personal en línea</div>
    <div class="card-body">
      <ul class="list-unstyled mb-0">
        <?php if (!empty($empleadosActivos)): foreach ($empleadosActivos as $emp): ?>
          <li class="mb-2 d-flex align-items-center">
            <span class="badge rounded-circle bg-success me-2" style="width:12px; height:12px;"></span>
            <?= $emp['nombre'] ?> (<?= $emp['rol'] ?>)
          </li>
        <?php endforeach; else: ?>
          <li class="text-muted">Nadie en línea</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
