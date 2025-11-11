</div> 

<!-- 🔹 FOOTER -->
<footer class="bg-white shadow-sm text-center py-3 mt-auto">
  <small class="text-muted">© <?= date('Y') ?> Restaurante BraStinDin</small>
</footer>

<!-- Pasamos datos de PHP a JS -->
<?php if (isset($ventas7) || isset($pedidosPorEstado)): ?>
<script>
window._dashboardData = {
  ventasLabels: <?= json_encode($ventas7['labels'] ?? []); ?>,
  ventasValues: <?= json_encode($ventas7['values'] ?? []); ?>,
  pedidosEstadoLabels: <?= json_encode(array_keys($pedidosPorEstado ?? [])); ?>,
  pedidosEstadoValues: <?= json_encode(array_values($pedidosPorEstado ?? [])); ?>
};
</script>
<?php endif; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/restaurante/assets/admin.js"></script>
</body>
</html>
