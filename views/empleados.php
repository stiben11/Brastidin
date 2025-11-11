<?php



if (session_status() === PHP_SESSION_NONE) session_start();


$empleadoEditar = $empleadoEditar ?? null; 
$empleados      = $empleados ?? [];        


$title = "Empleados";          
$activePage = "empleados";     
require __DIR__."/partials/header.php";
?>

<div class="row">

      <!--FORMULARIO DE EMPLEADO-->

  <div class="col-lg-4 mb-3">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <?= $empleadoEditar ? "Editar empleado" : "Registrar nuevo empleado"; ?>
      </div>
      <div class="card-body">
        <form method="POST" action="/restaurante/controllers/ConR_Empleado.php">

          <!-- Acciones ocultas -->
          <?php if($empleadoEditar): ?>
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="idEmpleado" value="<?= $empleadoEditar['idEmpleado'] ?>">
          <?php else: ?>
            <input type="hidden" name="accion" value="crear">
          <?php endif; ?>

          <!-- Nombre -->
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" 
                  value="<?= $empleadoEditar['nombre'] ?? '' ?>" required>
          </div>

          <!-- Usuario -->
          <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" name="usuario" class="form-control" 
                  value="<?= $empleadoEditar['usuario'] ?? '' ?>" required>
          </div>

          <!-- Contraseña -->
          <?php if(!$empleadoEditar): ?>
          <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="contrasena" class="form-control" required>
          </div>
          <?php endif; ?>

          <!-- Rol -->
          <div class="mb-3">
            <label class="form-label">Rol</label>
            <select name="rol" class="form-select" required>
              <option value="1" <?= ($empleadoEditar['idRol'] ?? '') == 1 ? 'selected' : '' ?>>Administrador</option>
              <option value="2" <?= ($empleadoEditar['idRol'] ?? '') == 2 ? 'selected' : '' ?>>Mesero</option>
              <option value="3" <?= ($empleadoEditar['idRol'] ?? '') == 3 ? 'selected' : '' ?>>Chef</option>
              <option value="4" <?= ($empleadoEditar['idRol'] ?? '') == 4 ? 'selected' : '' ?>>Cajero</option>
            </select>
          </div>

          <!-- Estado -->
          <div class="mb-3">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
              <option value="1" <?= ($empleadoEditar['estado'] ?? 1) == 1 ? 'selected' : '' ?>>Activo</option>
              <option value="0" <?= ($empleadoEditar['estado'] ?? 0) == 0 ? 'selected' : '' ?>>Inactivo</option>
            </select>
          </div>

          <!-- Botón enviar -->
          <button type="submit" class="btn btn-success w-100">
            <?= $empleadoEditar ? "Actualizar" : "Registrar" ?>
          </button>

        </form>
      </div>
    </div>
  </div>


      <!--  5 LISTA DE EMPLEADOS-->

  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header">Lista de empleados</div>
      <div class="card-body table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre</th>
              <th>Usuario</th>
              <th>Rol</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($empleados)): ?>
              <?php foreach($empleados as $emp): ?>
              <tr>
                <td><?= $emp['idEmpleado'] ?></td>
                <td><?= htmlspecialchars($emp['nombre']) ?></td>
                <td><?= htmlspecialchars($emp['usuario']) ?></td>
                <td><?= htmlspecialchars($emp['rol']) ?></td>
                <td>

                <?= $emp['estado']==1 ? 'Activo' : 'Inactivo' ?>

                </td>
                <td>
                  <a href="/restaurante/controllers/ConR_Empleado.php?accion=editar&id=<?= $emp['idEmpleado'] ?>" 
                    class="btn btn-warning btn-sm">Editar</a>
                  <a href="/restaurante/controllers/ConR_Empleado.php?accion=eliminar&id=<?= $emp['idEmpleado'] ?>" 
                    class="btn btn-danger btn-sm" 
                    onclick="return confirm('¿Eliminar empleado?')">Eliminar</a>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center text-muted">No hay empleados registrados</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<?php
require __DIR__."/partials/footer.php"; // Footer y scripts JS
?>
