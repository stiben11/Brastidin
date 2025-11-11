<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Variables 
$ordenes = $ordenes ?? [];


$title = "Chef";           
$activePage = "chef";      


require __DIR__ . "/partials/header.php";
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card shadow-sm">

      <!-- tarjeta -->
      <div class="card-header bg-danger text-white">
        Órdenes en cocina
      </div>
      <div class="card-body table-responsive">

        <!-- Verificar si hay órdenes -->
        <?php if (!empty($ordenes)): ?>

          <!-- Recorrer cada orden -->
          <?php foreach ($ordenes as $orden): ?>
            <div class="card mb-3 border">

              <!-- Cabecera de la orden -->
              <div class="card-header">
                <strong>Orden #<?= $orden['idOrden'] ?></strong> - 
                Mesa <?= $orden['numeroMesa'] ?> - 
                Mesero: <?= htmlspecialchars($orden['mesero']) ?>

                <!-- Estado general de la orden -->
                <span class="badge bg-secondary float-end"><?= $orden['estado'] ?></span>
              </div>

              <!-- Tabla de detalles de la orden -->
              <div class="card-body">
                <table class="table table-sm">
                  <thead>
                    <tr>
                      <th>Plato</th>
                      <th>Cantidad</th>
                      <th>Estado</th>
                      <th>Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Recorrer cada plato  -->
                    <?php foreach ($orden['detalles'] as $detalle): ?>
                      <tr>
                        <td><?= htmlspecialchars($detalle['plato']) ?></td>
                        <td><?= $detalle['cantidad'] ?></td>
                        <td><?= $detalle['estado'] ?></td>
                        <td>
                          <!--  actualizar el estado  -->
                          <form method="POST" action="../controllers/ConChef.php" class="d-flex">
                          
                            <input type="hidden" name="idDetalle" value="<?= $detalle['idDetalle'] ?>">

                            <!-- Selección de nuevo estado -->
                            <select name="nuevoEstado" class="form-select form-select-sm me-1" required>
                              <option value="">Cambiar a...</option>
                              <?php if ($detalle['estado'] === 'PENDIENTE'): ?>
                                <option value="EN_PREPARACION">EN PREPARACION</option>
                              <?php elseif ($detalle['estado'] === 'EN_PREPARACION'): ?>
                                <option value="LISTO">LISTO</option>
                              <?php endif; ?>
                            </select>

                            <!-- Botón de actualización -->
                            <button type="submit" class="btn btn-sm btn-primary">Actualizar</button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div> 
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Mensaje si no hay órdenes -->
          <p class="text-muted text-center">No hay órdenes pendientes en cocina.</p>
        <?php endif; ?>
      </div> 
    </div> 
  </div> 
</div>

<?php

require __DIR__ . "/partials/footer.php";
?>
