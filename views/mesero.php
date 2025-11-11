<?php require __DIR__.'/partials/header.php'; ?>

<div class="container mt-4">
    <!-- Selección de mesa -->
    <h4>Seleccionar Mesa</h4>
    <form method="POST" action="../controllers/ConMesero.php">
        <input type="hidden" name="accion" value="crear_orden">
        <select name="idMesa" class="form-select w-25" required>
            <option value="">-- Seleccione mesa --</option>
            <?php foreach($mesas as $m): ?>
                <option value="<?= $m['idMesa'] ?>">Mesa <?= $m['numeroMesa'] ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary mt-2">Crear Orden</button>
    </form>

    <?php if($idOrden): ?>
    <h4 class="mt-4">Orden #<?= $idOrden ?></h4>

    <!--  Cancelar Orden si está vacía -->
    <?php if ($mesero->esOrdenVacia($idOrden)): ?>
        <form method="POST" action="../controllers/ConMesero.php" class="mb-3">
            <input type="hidden" name="accion" value="cancelar_orden">
            <input type="hidden" name="idOrden" value="<?= $idOrden ?>">
            <button class="btn btn-danger">Cancelar Orden</button>
        </form>
    <?php endif; ?>

    <!-- Agregar platos -->
    <form method="POST" action="../controllers/ConMesero.php">
        <input type="hidden" name="accion" value="agregar_detalle">
        <input type="hidden" name="idOrden" value="<?= $idOrden ?>">

        <!-- Filtro por categoría -->
        <label>Filtrar por categoría:</label>
        <select id="filtroCategoria" class="form-select w-25 mb-2">
            <option value="">-- Todas --</option>
            <?php
            $categorias = array_unique(array_column($mesero->listarPlatos(), 'categoria'));
            foreach ($categorias as $c) {
                echo "<option value='$c'>$c</option>";
            }
            ?>
        </select>

        <!-- Lista de platos -->
        <div class="row mb-2">
            <div class="col-md-6">
                <label>Plato</label>
                <select name="idPlato" id="listaPlatos" class="form-select" required>
                    <option value="">-- Seleccione un plato --</option>
                    <?php foreach($mesero->listarPlatos() as $p): ?>
                        <option value="<?= $p['idPlato'] ?>" data-cat="<?= $p['categoria'] ?>">
                            <?= $p['nombre'] ?> ($<?= $p['precio'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Cantidad</label>
                <input type="number" name="cantidad" value="1" min="1" class="form-control" required>
            </div>
            <div class="col-md-3 align-self-end">
                <button class="btn btn-success w-100">Agregar</button>
            </div>
        </div>
    </form>

        <!-- Detalles de orden -->
        <div class="card mt-3">
        <div class="card-header">Detalles de la Orden</div>
        <div class="card-body table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Plato</th>
                    <th>Cantidad</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($detalles as $d): 
                ?>
                    <tr>
                        <td><?= $d['idDetalle'] ?></td>
                        <td><?= $d['plato'] ?></td>
                        <td><?= $d['cantidad'] ?></td>
                        <td>$<?= number_format($d['precio'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($detalles)): ?>
                    <tr>
                        <td colspan="4" class="text-center">No hay platos agregados</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


    <!-- Botón entregar -->
<?php if ($ordenActual && $ordenActual['estado'] === 'LISTO'): ?>
    <a href="../controllers/ConMesero.php?accion=entregar&idOrden=<?= $idOrden ?>" class="btn btn-primary mt-2">
        Entregar Orden
    </a>
<?php elseif ($ordenActual && $ordenActual['estado'] !== 'CERRADO'): ?>
    <button class="btn btn-secondary mt-2" disabled>EN COSINA </button>
<?php endif; ?>


    <!-- Botón Cerrar  -->
    <a href="../controllers/ConMesero.php" class="btn btn-danger mt-2">Cerrar</a>
    <?php endif; ?>

    <!-- Mis órdenes -->
    <h4 class="mt-4">Mis Órdenes</h4>
    <table class="table table-hover">
        <thead><tr><th>#Orden</th><th>Mesa</th><th>Estado</th><th>Fecha</th></tr></thead>
        <tbody>
            <?php foreach($ordenes as $o): ?>
            <tr>
                <td><a href="../controllers/ConMesero.php?idOrden=<?= $o['idOrden'] ?>">#<?= $o['idOrden'] ?></a></td>
                <td><?= $o['numeroMesa'] ?></td>
                <td><?= $o['estado'] ?></td>
                <td><?= $o['fecha'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>



<script>
// Filtrar platos por categoría
document.getElementById('filtroCategoria').addEventListener('change', function() {
    let cat = this.value;
    let lista = document.getElementById('listaPlatos');
    lista.value = "";
    document.querySelectorAll('#listaPlatos option').forEach(opt => {
        if (!opt.value) return;
        opt.hidden = (cat && opt.dataset.cat !== cat);
    });
});
</script>

<?php require __DIR__.'/partials/footer.php'; ?>
