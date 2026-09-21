(function () {
  'use strict';

  var chartEl = document.querySelector('#performanceReport');
  if (!chartEl || typeof ApexCharts === 'undefined') {
    return;
  }

  var chartData = window.__performanceChart || {};
  var periods = chartData.periods || {};
  var activePeriod = chartData.default || '1Y';
  var chartInstance = null;

  function periodPayload(key) {
    return periods[key] || periods['1Y'] || { categories: [], series: [] };
  }

  function buildOptions(payload) {
    return {
      series: payload.series || [],
      chart: {
        type: 'bar',
        height: 300,
        stacked: true,
        toolbar: {
          show: true
        },
        zoom: {
          enabled: true
        },
        dropShadow: {
          enabled: true,
          enabledOnSeries: undefined,
          top: 3,
          left: 0,
          blur: 4,
          color: '#000',
          opacity: 0.1
        }
      },
      grid: {
        borderColor: '#f1f1f1',
        strokeDashArray: 3
      },
      yaxis: {
        max: 100
      },
      responsive: [{
        breakpoint: 480,
        options: {
          legend: {
            position: 'bottom',
            offsetX: -10,
            offsetY: 0
          }
        }
      }],
      colors: [
        'var(--primary07)',
        'var(--primary02)',
        'var(--primary05)',
        'rgba(127, 103, 257, 1)',
        'rgba(253, 73, 99,0.8)'
      ],
      legend: {
        show: true,
        position: 'bottom',
        markers: {
          size: 5,
          shape: 'circle'
        }
      },
      markers: {
        size: [0, 0, 0, 4, 0],
        colors: ['rgba(var(--secondary-rgb), 1)'],
        strokeColors: '#ffffff',
        strokeWidth: 1,
        hover: {
          size: 5
        }
      },
      stroke: {
        curve: 'smooth',
        width: [0, 0, 0, 2, 2],
        dashArray: [0, 0, 0, 0, 4]
      },
      plotOptions: {
        bar: {
          columnWidth: '25%',
          borderRadius: 0
        }
      },
      dataLabels: {
        enabled: false
      },
      xaxis: {
        categories: payload.categories || []
      },
      fill: {
        opacity: 1
      }
    };
  }

  function renderChart(period) {
    var payload = periodPayload(period);
    activePeriod = period;
    chartEl.innerHTML = '';
    chartInstance = new ApexCharts(chartEl, buildOptions(payload));
    chartInstance.render();
  }

  function setActiveButton(period) {
    document.querySelectorAll('[data-performance-period]').forEach(function (btn) {
      var isActive = btn.getAttribute('data-performance-period') === period;
      btn.classList.toggle('btn-secondary', isActive);
      btn.classList.toggle('btn-secondary-light', !isActive);
    });
  }

  renderChart(activePeriod);
  setActiveButton(activePeriod);

  document.querySelectorAll('[data-performance-period]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var period = btn.getAttribute('data-performance-period');
      if (!period || period === activePeriod || !periods[period]) {
        return;
      }
      setActiveButton(period);
      renderChart(period);
    });
  });
})();
