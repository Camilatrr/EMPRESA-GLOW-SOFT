document.addEventListener('DOMContentLoaded', () => {
  const search = document.getElementById('tableSearch');
  if (search) {
    search.addEventListener('input', function() {
      const val = this.value.toLowerCase();
      document.querySelectorAll('#usersTable tbody tr').forEach(tr => {
        tr.style.display = tr.innerText.toLowerCase().includes(val) ? '' : 'none';
      });
    });
  }

  if (window.dashboardCharts && document.getElementById('ventasChart')) {
    new Chart(document.getElementById('ventasChart'), {
      type: 'bar',
      data: {
        labels: ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'],
        datasets: [{ label: 'Ventas', data: window.dashboardCharts.ventas }]
      }
    });
    new Chart(document.getElementById('pielChart'), {
      type: 'pie',
      data: {
        labels: window.dashboardCharts.piel.labels,
        datasets: [{ data: window.dashboardCharts.piel.values }]
      }
    });
  }

  if (window.diagData && document.getElementById('diagChart')) {
    new Chart(document.getElementById('diagChart'), {
      type: 'bar',
      data: {
        labels: ['Acné','Manchas','Resequedad','Sensibilidad','Poros dilatados','Enrojecimiento'],
        datasets: [{ label: 'Casos', data: window.diagData }]
      }
    });
  }

  if (window.ventasPage && document.getElementById('ventasPageChart')) {
    new Chart(document.getElementById('ventasPageChart'), {
      type: 'line',
      data: {
        labels: ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'],
        datasets: [{ label: 'Ventas', data: window.ventasPage }]
      }
    });
  }
});
