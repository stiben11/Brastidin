const D = window._dashboardData || {};

const ventasLabels = (D.ventasLabels && D.ventasLabels.length) ? D.ventasLabels : [];
const ventasValues = (D.ventasValues && D.ventasValues.length) ? D.ventasValues : [];
const pedidosEstadoLabels = (D.pedidosEstadoLabels && D.pedidosEstadoLabels.length) ? D.pedidosEstadoLabels : [];
const pedidosEstadoValues = (D.pedidosEstadoValues && D.pedidosEstadoValues.length) ? D.pedidosEstadoValues : [];

// Ventas últimos 7 días
if (ventasLabels.length) {
  new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: { labels: ventasLabels, datasets: [{ label: 'Ventas', data: ventasValues, backgroundColor: 'rgba(168,208,230,0.9)' }] },
    options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
  });
}

// Estado de pedidos
if (pedidosEstadoLabels.length) {
  new Chart(document.getElementById('ordersChart'), {
    type: 'doughnut',
    data: { labels: pedidosEstadoLabels, datasets: [{ data: pedidosEstadoValues, backgroundColor: ['#f6d186','#bfe3ff','#c6f6d5','#b9d3ff','#e0e0e0'] }] },
    options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
  });
}


