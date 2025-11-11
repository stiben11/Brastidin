<?php

if (session_status() === PHP_SESSION_NONE) session_start();

$ordenes = $ordenes ?? []; 


$title = "Caja";
$activePage = "caja";

require __DIR__ . "/partials/header.php";
?>

<!-- Contenedor principal-->
<div class="row">
  <div class="col-lg-12">

    <!--  tabla de órdenes -->
    <div class="card shadow-sm">

      <!-- Cabecera de la tarjeta -->
      <div class="card-header bg-primary text-white">
        Caja - Pagos de órdenes
      </div>

      <!-- Cuerpo de la tarjeta -->
      <div class="card-body table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>#</th> 
              <th>Mesa</th> 
              <th>Mesero</th> 
              <th>Fecha</th> 
              <th>Total</th>
              <th>Estado</th> 
              <th>Acciones</th> 
          </thead>

          <!-- Cuerpo de la tabla -->
          <tbody>
            <?php if (!empty($ordenes)): ?>
              <?php foreach ($ordenes as $orden): ?> 
                <tr>
                  <!-- Mostramos los datos de la orden -->
                  <td><?= $orden['idOrden'] ?></td>
                  <td><?= $orden['numeroMesa'] ?></td>
                  <td><?= htmlspecialchars($orden['mesero']) ?></td> 
                  <td><?= $orden['fecha'] ?></td>
                  <td>$<?= number_format($orden['total'], 2, ',', '.') ?></td> 
                  <td><?= $orden['estado'] ?></td>

                  <!-- Acciones -->
                  <td>
                    <?php if ($orden['estado'] === 'ENTREGADO'): ?>
                      <!-- registrar el pago  -->
                      <form method="POST" action="../controllers/ConCaja.php" class="d-flex">
                        <input type="hidden" name="idOrden" value="<?= $orden['idOrden'] ?>">
                        
                        <!--  método de pago -->
                        <select name="metodo" class="form-select form-select-sm me-1" required>
                          <option value="">Método</option>
                          <option value="EFECTIVO">EFECTIVO</option>
                          <option value="TARJETA">TARJETA</option>
                          <option value="TRANSFERENCIA">TRANSFERENCIA</option>
                        </select>

                        <!-- Botón  pago -->
                        <button type="submit" class="btn btn-success btn-sm">Registrar Pago</button>
                      </form>
                    <?php else: ?>
                      <!-- validacion  -->
                      <span class="text-muted">No disponible</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?> 
              <tr>
                <td colspan="7" class="text-center text-muted">No hay órdenes para cobrar</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
