<?php
$pageTitle = 'Usage Logs';
$currentPage = 'usage';
$logs = [
    ['domain' => 'fintech.ai', 'task' => 'QA_RAG', 'model' => 'claude-haiku', 'tokens' => '12,400', 'date' => '2026-01-08 10:24', 'cost' => '$1.36'],
    ['domain' => 'acme.io', 'task' => 'TEXT_GENERAL', 'model' => 'gpt-4o-mini', 'tokens' => '9,200', 'date' => '2026-01-08 10:12', 'cost' => '$0.98'],
    ['domain' => 'eduverse.net', 'task' => 'AUDIO_TTS', 'model' => 'polly-neural', 'tokens' => '2,150', 'date' => '2026-01-08 09:57', 'cost' => '$0.24'],
    ['domain' => 'retailhub.com', 'task' => 'IMAGE_GENERATION', 'model' => 'stable-diffusion-xl', 'tokens' => '15,000', 'date' => '2026-01-08 09:41', 'cost' => '$1.80'],
];
?>
<?php include(APPPATH . 'views/partials/header.php'); ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0">Usage Logs</h1>
                    <p class="text-muted mb-0">Trazabilidad completa de peticiones.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Usage Logs</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">Registros</h3>
                        <p class="text-muted mb-0">Vista de solo lectura con costos estimados.</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <input type="text" class="form-control form-control-sm mr-2" placeholder="Filtrar dominio">
                        <button class="btn btn-sm btn-outline-primary">Exportar CSV</button>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-hover table-bordered datatable">
                        <thead>
                            <tr>
                                <th>Dominio</th>
                                <th>Tarea</th>
                                <th>Modelo</th>
                                <th>Tokens</th>
                                <th>Fecha</th>
                                <th>Costo estimado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?php echo $log['domain']; ?></td>
                                <td><?php echo $log['task']; ?></td>
                                <td><?php echo $log['model']; ?></td>
                                <td><?php echo $log['tokens']; ?></td>
                                <td><?php echo $log['date']; ?></td>
                                <td><?php echo $log['cost']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include(APPPATH . 'views/partials/footer.php'); ?>
