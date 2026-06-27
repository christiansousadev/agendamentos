<div class="content-wrapper">

  <!-- Content Header (Page header) -->
  <?php $this->load->view('admin/include/breadcrumb'); ?>

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="row">

          <!-- Gráfico de Renda Líquida -->
          <div class="col-md-6">
            <div class="card" data-aos="fade-up" data-aos-delay="100">
              <div class="card-header">
                <h5 class="mb-0"><?php echo trans('net-income') ?></h5>
              </div>
              <div class="card-body">
                <canvas id="netIncomeChart" height="300"></canvas>
              </div>
            </div>
          </div>

          <!-- Clientes mais agendados -->
          <div class="col-md-6">
            <div class="card" data-aos="fade-up" data-aos-delay="250">
              <div class="card-header">
                <h5 class="m-0"><?php echo trans('most-booked-customers') ?></h5>
              </div>
              <div class="card-body">
                <canvas id="customersPie" height="300"></canvas>
              </div>
            </div>
          </div>

          <!-- Equipe mais atendida -->
          <div class="col-md-6">
            <div class="card" data-aos="fade-up" data-aos-delay="500">
              <div class="card-header">
                <h5 class="m-0"><?php echo trans('most-serviced-staffs') ?></h5>
              </div>
              <div class="card-body">
                <?php
                  // Proteção contra dados malformados
                  $staffLabels = array_map(function ($s) {
                    $name  = isset($s['name']) ? $s['name'] : 'Desconhecido';
                    $total = isset($s['total']) ? $s['total'] : 0;
                    return "{$name} ({$total})";
                  }, $staffs ?? []);

                  $staffValues = array_map(function ($s) {
                    return isset($s['total']) ? $s['total'] : 0;
                  }, $staffs ?? []);
                ?>

                <canvas id="staffPie"
                  data-labels="<?= htmlspecialchars(json_encode($staffLabels, JSON_UNESCAPED_UNICODE)) ?>"
                  data-values="<?= htmlspecialchars(json_encode($staffValues)) ?>">
                </canvas>
              </div>
            </div>
          </div>


          <!-- Serviços mais agendados -->
          <div class="col-md-6">
            <div class="card" data-aos="fade-up" data-aos-delay="600">
              <div class="card-header">
                <h5 class="m-0"><?php echo trans('most-booked-services') ?></h5>
              </div>
              <div class="card-body">
                <canvas id="serviceChart"></canvas>
              </div>
            </div>
          </div>

      </div>
    </div>
  </div>
</div>

<!-- CDN do Chart.js + datalabels plugin -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2" onload="
  if (typeof ChartDataLabels !== 'undefined') {
    Chart.register(ChartDataLabels);
  } else {
    console.error('ChartDataLabels não foi carregado.');
  }
"></script>

<?php
  $safeServiceAxis = isset($service_axis) && is_array($service_axis)
      ? json_encode($service_axis, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
      : '[]';

  $safeServiceData = isset($service_data) && is_array($service_data)
      ? json_encode($service_data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
      : '[]';
?>

<!-- Gráficos -->
<script>
document.addEventListener("DOMContentLoaded", function () {

  // Debug ChartDataLabels
  if (typeof ChartDataLabels === 'undefined') {
    console.error('[ERRO] ChartDataLabels NÃO carregado');
  }

  // --- Gráfico Renda Líquida ---
  const ctxNet = document.getElementById("netIncomeChart");
  if (!ctxNet) {
    console.error('[ERRO] Canvas netIncomeChart NÃO encontrado');
    return;
  }

  const netLabels = <?php echo isset($net_axis) && is_array($net_axis) ? json_encode(array_map('strval', $net_axis)) : '[]'; ?>;
  const netData   = <?php echo isset($net_data) && is_array($net_data) ? json_encode($net_data) : '[]'; ?>;

  new Chart(ctxNet.getContext("2d"), {
    type: "bar",
    data: {
      labels: netLabels,
      datasets: [{
        label: "Renda Líquida",
        data: netData,
        backgroundColor: "#007bff",
        borderRadius: 6,
        barThickness: 40
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      layout: {
        padding: { top: 20 }
      },
      plugins: {
        legend: {
          display: true,
          position: "bottom",
          labels: { boxWidth: 12 }
        },
        tooltip: {
          callbacks: {
            label: ctx => 'R$ ' + Number(ctx.raw).toLocaleString('pt-BR', {
              minimumFractionDigits: 2
            })
          }
        },
        datalabels: {
          anchor: 'end',
          align: 'start',
          offset: -6,
          font: { weight: 'bold', size: 13 },
          color: '#000',
          formatter: value => 'R$' + Number(value).toLocaleString('pt-BR', {
            minimumFractionDigits: 0
          })
        }
      },
      scales: {
        x: {
          ticks: { font: { size: 13 }, color: "#333" },
          grid: { display: false }
        },
        y: {
          beginAtZero: true,
          ticks: {
            callback: value => 'R$' + Number(value).toLocaleString('pt-BR', {
              minimumFractionDigits: 0
            }),
            font: { size: 12 },
            color: "#333"
          },
          grid: { color: "#eaeaea" }
        }
      }
    },
    plugins: [ChartDataLabels]
  });

  // --- Clientes mais agendados ---
  const custCanvas = document.getElementById("customersPie");
  if (!custCanvas) {
    console.error('[ERRO] Canvas customersPie NÃO encontrado');
  } else {

    const rawCustomers = <?php echo isset($customers) && is_array($customers) ? json_encode($customers) : '[]'; ?>;

    if (!Array.isArray(rawCustomers) || rawCustomers.length === 0) {
      console.warn('[AVISO] Nenhum cliente retornado para o gráfico.');
      return;
    }

    // Ordena por total decrescente
    const sorted = rawCustomers.sort((a, b) => b.total - a.total);

    const top10 = sorted.slice(0, 10);
    const outros = sorted.slice(10);

    const custLabels = [...top10.map(c => `${c.name}`)];
    const custData   = [...top10.map(c => c.total)];

    // Agrupa "Outros"
    if (outros.length > 0) {
      const totalOutros = outros.reduce((sum, c) => sum + c.total, 0);
      custLabels.push('Outros');
      custData.push(totalOutros);
    }

    const dynamicColors = custLabels.map((_, i) => {
      const colors = [
        '#007bff', '#dc3545', '#ffc107', '#28a745', '#6f42c1',
        '#20c997', '#fd7e14', '#e83e8c', '#6610f2', '#17a2b8',
        '#6c757d', '#f012be', '#01ff70', '#ff851b', '#3d9970'
      ];
      return colors[i % colors.length];
    });

    new Chart(custCanvas, {
      type: 'pie',
      data: {
        labels: custLabels,
        datasets: [{
          label: "Clientes",
          data: custData,
          backgroundColor: dynamicColors
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: true,
            position: 'right',
            labels: {
              font: { size: 12 }
            }
          },
          tooltip: {
            callbacks: {
              label: function (ctx) {
                return `${ctx.label}: ${ctx.parsed} agendamentos`;
              }
            }
          }
        }
      }
    });
  }

  // --- Equipe mais atendida ---
  const staffCanvas = document.getElementById("staffPie");

  if (!staffCanvas) {
    console.error('[ERRO] Canvas staffPie NÃO encontrado');
  } else {

    // Lê os dados do HTML (safe contra erros de parsing PHP)
    const staffLabels = JSON.parse(staffCanvas.dataset.labels || '[]');
    const staffData = JSON.parse(staffCanvas.dataset.values || '[]');

    new Chart(staffCanvas, {
      type: 'pie',
      data: {
        labels: staffLabels,
        datasets: [{
          label: "Agendamentos",
          data: staffData,
          backgroundColor: [
            '#007bff', '#dc3545', '#ffc107', '#28a745', '#6f42c1',
            '#20c997', '#fd7e14', '#e83e8c', '#6610f2', '#17a2b8'
          ],
          borderColor: '#fff',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: true,
            position: 'bottom',
            labels: {
              font: { size: 13 },
              color: '#333'
            }
          },
          tooltip: {
            callbacks: {
              label: function (context) {
                return context.label;
              }
            }
          }
        }
      }
    });
  }

  // --- Serviços mais agendados ---
  let serviceLabels = [];
  let serviceData = [];

  const serviceCanvas = document.getElementById("serviceChart");

  if (!serviceCanvas) {
    console.error('[ERRO] Canvas serviceChart NÃO encontrado');
  } else {

    // Preenche os dados
    serviceLabels = JSON.parse(`<?= $safeServiceAxis ?>`);
    serviceData   = JSON.parse(`<?= $safeServiceData ?>`);

    new Chart(serviceCanvas, {
      type: "bar",
      data: {
        labels: serviceLabels,
        datasets: [{
          label: "Agendamentos",
          data: serviceData,
          backgroundColor: "rgba(40, 167, 69, 0.5)",
          borderColor: "rgba(40, 167, 69, 1)",
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: "bottom" },
          tooltip: {
            callbacks: {
              label: function(ctx) {
                return ctx.parsed.y + " Agendamentos";
              }
            }
          }
        },
        scales: {
          x: {
            ticks: {
              callback: function(context) {
                const label = context.label || '';
                return label.length > 10 ? label.substr(0, 10) + '...' : label;
              },
              autoSkip: false
            }
          },
          y: {
            beginAtZero: true
          }
        }
      }
    });
  }

});
</script>
