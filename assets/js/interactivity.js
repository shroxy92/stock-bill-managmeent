fetch('api/metrics.php')
  .then(res => res.json())
  .then(data => {
    const container = document.getElementById('metrics-container');
    container.innerHTML = '';
    data.forEach(metric => {
      container.innerHTML += `
        <div class="col-md-3">
          <div class="metric-card d-flex align-items-center gap-3">
            <div class="metric-icon"><i class="bi ${metric.icon}"></i></div>
            <div>
              <div class="metric-label">${metric.label}</div>
              <div class="metric-value">${metric.value} <span class="metric-change">${metric.change_percent}</span></div>
            </div>
          </div>
        </div>
      `;
    });
  });