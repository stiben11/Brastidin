<?php

if (session_status() === PHP_SESSION_NONE) session_start();

// Variables 
$platilloEditar = $platilloEditar ?? null;
$platillos      = $platillos ?? [];
$categorias     = $categorias ?? [];

$title = "Menú";
$activePage = "menu";
require __DIR__ . "/partials/header.php";
?>

<div class="row">

    <!--  FORMULARIO PLATILLO-->
      

  <div class="col-lg-4 mb-3">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <?= $platilloEditar ? "Editar platillo" : "Agregar nuevo platillo"; ?>
      </div>
      <div class="card-body">
        <form method="POST" action="../controllers/ConMenu.php">
          <?php if ($platilloEditar): ?>

            <!-- Editar -->
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="idPlatillo" value="<?= $platilloEditar['idPlato'] ?>">
          <?php else: ?>

            <!-- Crear -->
            <input type="hidden" name="accion" value="crear">
          <?php endif; ?>

          <!-- Nombre -->
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" 
                   value="<?= $platilloEditar['nombre'] ?? '' ?>" required>
          </div>

          <!-- Precio -->
          <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" name="precio" step="0.01" class="form-control" 
                   value="<?= $platilloEditar['precio'] ?? '' ?>" required>
          </div>

          <!-- Categoría -->
          <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select name="idCategoria" class="form-select" required>
              <option value="">-- Seleccione categoría --</option>
              <?php foreach($categorias as $cat): ?>
                <option value="<?= $cat['idCategoria'] ?>" 
                  <?= ($platilloEditar['idCategoria'] ?? '') == $cat['idCategoria'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['nombre']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Botón -->
          <button type="submit" class="btn btn-success w-100">
            <?= $platilloEditar ? "Actualizar" : "Agregar" ?>
          </button>
        </form>
      </div>
    </div>

    
        <!-- FORMULARIO CATEGORÍAS-->

    <div class="card shadow-sm mt-3">
      <div class="card-header bg-secondary text-white">
        Categorías
      </div>
      <div class="card-body">
        <!-- Crear categoría -->
        <form method="POST" action="../controllers/ConMenu.php" class="mb-3">
          <input type="hidden" name="accion" value="crear_categoria">
          <div class="input-group">
            <input type="text" name="nombre" class="form-control" placeholder="Nueva categoría" required>
            <button class="btn btn-primary" type="submit">Agregar</button>
          </div>
        </form>

        <!-- Lista categorías -->
        <ul class="list-group">
          <?php foreach($categorias as $cat): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <?= htmlspecialchars($cat['nombre']) ?>
              <a href="../controllers/ConMenu.php?accion=eliminar_categoria&id=<?= $cat['idCategoria'] ?>" 
                class="btn btn-danger btn-sm" 
                onclick="return confirm('¿Eliminar categoría?')">Eliminar</a>
            </li>
          <?php endforeach; ?>
          <?php if(empty($categorias)): ?>
            <li class="list-group-item text-center text-muted">No hay categorías</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>

  <!-- TABLA PLATILLOS -->
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header">Lista de platillos</div>
      <div class="card-body table-responsive">
        <table class="table table-hover">
          <thead>
            <tr><th>#</th><th>Nombre</th><th>Precio</th><th>Categoría</th><th>Acciones</th></tr>
          </thead>
          <tbody>
            <?php foreach ($platillos as $p): ?>
              <tr>
                <td><?= $p['idPlato'] ?></td>
                <td><?= htmlspecialchars($p['nombre']) ?></td>
                <td>$<?= number_format($p['precio'],2,',','.') ?></td>
                <td><?= htmlspecialchars($p['categoria']) ?></td>
                <td>
                  <a href="../controllers/ConMenu.php?accion=editar&id=<?= $p['idPlato'] ?>" class="btn btn-warning btn-sm">Editar</a>
                  <a href="../controllers/ConMenu.php?accion=eliminar&id=<?= $p['idPlato'] ?>" 
                    class="btn btn-danger btn-sm" 
                    onclick="return confirm('¿Eliminar platillo?')">Eliminar</a>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($platillos)): ?>
              <tr><td colspan="5" class="text-center">No hay platillos registrados</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
