<?php
$title = "Mesas";
require __DIR__ . "/partials/header.php";
?>

<div class="container mt-4">
  <div class="row">

    <!--agregar mesa -->

    <div class="col-lg-4 mb-3">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Agregar mesa</div>
        <div class="card-body">

          <!-- validacion errores  -->
          <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
          <?php endif; ?>
          <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
          <?php endif; ?>

          <form method="POST" action="../controllers/ConMesas.php">
            <input type="hidden" name="accion" value="crear">

            <div class="mb-3">
              <label class="form-label">Número de mesa</label>
              <input type="number" name="numeroMesa" class="form-control" required min="1">
            </div>

            <button type="submit" class="btn btn-success w-100">Agregar</button>
          </form>
        </div>
      </div>
    </div>

    <!-- lista de mesas -->
 
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-header">Lista de mesas</div>
        <div class="card-body table-responsive">
          <table class="table table-hover">
            <thead>
              <tr><th>#</th><th>Número</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
              <?php foreach ($mesas as $m): ?>
                <tr>
                  <td><?= $m['idMesa'] ?></td>
                  <td><?= $m['numeroMesa'] ?></td>
                  <td><?= $m['estado'] ?></td>
                  <td>
                    <a href="../controllers/ConMesas.php?accion=eliminar&id=<?= $m['idMesa'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Eliminar mesa?')">Eliminar</a>
                  </td>
                </tr>
              <?php endforeach; ?>

            
              <?php if (empty($mesas)): ?>
                <tr><td colspan="4" class="text-center">No hay mesas registradas</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
