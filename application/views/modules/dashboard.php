<?php
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
$pageScripts = <<<HTML
<script>
const palette = ['#1c7ed6', '#5c7cfa', '#4dabf7', '#51cf66', '#ffd43b', '#ff6b6b'];
function renderCharts() {
    const tokenCtx = document.getElementById('tokenUsageChart').getContext('2d');
    new Chart(tokenCtx, {
        type: 'line',
        data: {
            labels: ['01', '02', '03', '04', '05', '06', '07'],
            datasets: [{
                label: 'Tokens utilizados',
                data: [12000, 18000, 15000, 22000, 26000, 20000, 31000],
                borderColor: palette[0],
                backgroundColor: 'rgba(28, 126, 214, 0.15)',
                borderWidth: 3,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#fff'
            }]
        },
        options: {
            legend: { display: false },
            scales: {
                yAxes: [{ gridLines: { color: '#eef2f7' }, ticks: { beginAtZero: true } }],
                xAxes: [{ gridLines: { display: false } }]
            }
        }
    });

    const domainCtx = document.getElementById('domainUsageChart').getContext('2d');
    new Chart(domainCtx, {
        type: 'bar',
        data: {
            labels: ['fintech.ai', 'acme.io', 'retailhub.com', 'eduverse.net', 'healthgrid.org'],
            datasets: [{
                label: 'Tokens',
                data: [42000, 36000, 29000, 18000, 15000],
                backgroundColor: palette.slice(0, 5)
            }]
        },
        options: {
            legend: { display: false },
            scales: {
                yAxes: [{ gridLines: { color: '#eef2f7' }, ticks: { beginAtZero: true } }],
                xAxes: [{ gridLines: { display: false } }]
            }
        }
    });

    const taskCtx = document.getElementById('taskUsageChart').getContext('2d');
    new Chart(taskCtx, {
        type: 'doughnut',
        data: {
            labels: ['TEXT_GENERAL', 'QA_RAG', 'IMAGE_GENERATION', 'AUDIO_TTS'],
            datasets: [{
                data: [38, 32, 18, 12],
                backgroundColor: palette.slice(0, 4)
            }]
        },
        options: {
            cutoutPercentage: 65,
            legend: { position: 'bottom' }
        }
    });
}

document.addEventListener('DOMContentLoaded', renderCharts);
</script>
HTML;
?>
<?php include(APPPATH . 'views/partials/header.php'); ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0">Control Center</h1>
                    <p class="text-muted mb-0">Visibilidad en tiempo real del consumo de IA.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6 col-lg-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-primary"><i class="fas fa-globe"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Dominios</span>
                            <span class="info-box-number">24</span>
                            <small class="text-muted">+3 nuevos esta semana</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fas fa-coins"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Tokens disponibles</span>
                            <span class="info-box-number">8.4M</span>
                            <small class="text-muted">Ciclo actual</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="fas fa-chart-line"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Consumido este mes</span>
                            <span class="info-box-number">2.3M</span>
                            <small class="text-muted">+18% vs mes anterior</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="fas fa-exchange-alt"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Peticiones</span>
                            <span class="info-box-number">154k</span>
                            <small class="text-muted">Últimos 30 días</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-indigo"><i class="fas fa-robot"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Modelos activos</span>
                            <span class="info-box-number">17</span>
                            <small class="text-muted">Bedrock, OpenAI, Vertex</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-dark"><i class="fas fa-cubes"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Tareas configuradas</span>
                            <span class="info-box-number">38</span>
                            <small class="text-muted">Ruteadas a 62 slots</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Consumo de tokens por día</h3>
                            <span class="badge badge-soft">Rolling 7d</span>
                        </div>
                        <div class="card-body">
                            <canvas id="tokenUsageChart" height="140"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Uso por dominio</h3>
                            <a href="#" class="btn btn-sm btn-outline-primary">Ver detalle</a>
                        </div>
                        <div class="card-body">
                            <canvas id="domainUsageChart" height="140"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Uso por tarea</h3>
                            <span class="text-muted small">Top 4</span>
                        </div>
                        <div class="card-body">
                            <canvas id="taskUsageChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Alertas operativas</h3>
                            <button class="btn btn-sm btn-outline-primary">Configurar umbrales</button>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div><span class="status-dot bg-warning"></span> finnlabs.ai supera 75% de tokens asignados</div>
                                    <span class="badge badge-warning">Atención</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div><span class="status-dot bg-success"></span> Nuevas rutas activas para QA_RAG</div>
                                    <span class="badge badge-success">OK</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div><span class="status-dot bg-danger"></span> Model bedrock.gpt-classic con latencia alta</div>
                                    <span class="badge badge-danger">Crítico</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div><span class="status-dot bg-info"></span> Tarea TEXT_GENERAL redujo costo 12%</div>
                                    <span class="badge badge-info">Insight</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php include(APPPATH . 'views/partials/footer.php'); ?>
