<?php
$pageTitle = 'Routing';
$currentPage = 'routing';
$mappings = [
    [
        'task' => 'TEXT_GENERAL',
        'status' => 'Activo',
        'rules' => ['latency' => 'p95 < 2s', 'cost' => '$0.18 / 1K'],
        'models' => [
            ['name' => 'gpt-4o-mini', 'priority' => 1, 'status' => 'Activo'],
            ['name' => 'claude-haiku', 'priority' => 2, 'status' => 'Activo'],
        ],
    ],
    [
        'task' => 'QA_RAG',
        'status' => 'Activo',
        'rules' => ['latency' => 'p95 < 3s', 'cost' => '$0.22 / 1K'],
        'models' => [
            ['name' => 'claude-haiku', 'priority' => 1, 'status' => 'Activo'],
            ['name' => 'gpt-4o-mini', 'priority' => 2, 'status' => 'Activo'],
            ['name' => 'vertex-gemini-pro', 'priority' => 3, 'status' => 'En revisión'],
        ],
    ],
    [
        'task' => 'IMAGE_GENERATION',
        'status' => 'En revisión',
        'rules' => ['latency' => 'p95 < 6s', 'cost' => '$1.10 / imagen'],
        'models' => [
            ['name' => 'stable-diffusion-xl', 'priority' => 1, 'status' => 'En revisión'],
        ],
    ],
    [
        'task' => 'AUDIO_TTS',
        'status' => 'Activo',
        'rules' => ['latency' => 'p95 < 4s', 'cost' => '$0.30 / 1K'],
        'models' => [
            ['name' => 'polly-neural', 'priority' => 1, 'status' => 'Activo'],
        ],
    ],
];
ob_start();
?>
<script>
$(function() {
    const seedMappings = <?php echo json_encode($mappings); ?>;
    let routingData = JSON.parse(JSON.stringify(seedMappings));
    let routingTable;

    const statusBadge = (status) => {
        if (status === 'Activo') return '<span class="badge badge-success">Activo</span>';
        if (status === 'En revisión') return '<span class="badge badge-warning">En revisión</span>';
        return '<span class="badge badge-secondary">Inactivo</span>';
    };

    function renderRoutingTable() {
        const $tbody = $('#routingTableBody');
        if (routingTable) {
            routingTable.destroy();
        }
        $tbody.empty();

        routingData.forEach((row) => {
            const modelsHtml = row.models
                .sort((a, b) => a.priority - b.priority)
                .map(m => `
                    <span class="badge badge-light border mr-1 mb-1 d-inline-flex align-items-center">
                        <span class="badge badge-info mr-1">${m.priority}</span>${m.name}
                        <small class="text-muted ml-1">${m.status}</small>
                    </span>
                `)
                .join('');

            const rulesText = row.rules ? `${row.rules.latency || ''} · ${row.rules.cost || ''}` : '—';

            $tbody.append(`
                <tr>
                    <td>
                        <div class="font-weight-bold">${row.task}</div>
                        <small class="text-muted">Reglas: ${rulesText}</small>
                    </td>
                    <td>${modelsHtml}</td>
                    <td>${statusBadge(row.status)}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" disabled title="Demo: acción backend pendiente"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" disabled title="Demo: acción backend pendiente"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `);
        });

        routingTable = $('#routingTable').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 6,
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_',
                info: 'Mostrando _START_ a _END_ de _TOTAL_',
                paginate: { previous: 'Prev', next: 'Sig' }
            }
        });
    }

    $('#modelsSelect').select2({ width: '100%', placeholder: 'Selecciona modelos' });
    $('#taskSelect').select2({ width: '100%' });

    $('#routingModal').on('show.bs.modal', function() {
        $('#routingForm')[0].reset();
        $('#modelsSelect').val(null).trigger('change');
        $('#taskSelect').val('TEXT_GENERAL').trigger('change');
    });

    $('#routingForm').on('submit', function(e) {
        e.preventDefault();
        const task = $('#taskSelect').val();
        const models = $('#modelsSelect').val() || [];
        const status = $('#statusSelect').val();
        const latency = $('#latencyInput').val() || 'p95 < 3s';
        const cost = $('#costInput').val() || 'costo no definido';

        if (!task || !models.length) {
            alert('Selecciona una tarea y al menos un modelo.');
            return;
        }

        const mappedModels = models.map((name, idx) => ({
            name,
            priority: idx + 1,
            status: 'Activo'
        }));

        routingData.push({
            task,
            status,
            rules: { latency, cost },
            models: mappedModels
        });

        $('#routingModal').modal('hide');
        renderRoutingTable();
    });

    renderRoutingTable();
});
</script>
<?php
$pageScripts = ob_get_clean();
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0">Task → Model Routing</h1>
                    <p class="text-muted mb-0">Define la prioridad y fallback entre modelos por tarea.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Routing</li>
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
                        <h3 class="card-title mb-0">Tabla de ruteo</h3>
                        <p class="text-muted mb-0">Prioridades descendentes para balance y failover.</p>
                    </div>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#routingModal">
                        <i class="fas fa-random mr-1"></i> Nueva ruta
                    </button>
                </div>
                <div class="card-body">
                    <table id="routingTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Model stack (prioridad)</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="routingTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="routingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Configurar ruta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="routingForm">
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Tarea</label>
                            <select id="taskSelect" class="form-control select2" style="width:100%">
                                <option>TEXT_GENERAL</option>
                                <option>QA_RAG</option>
                                <option>IMAGE_GENERATION</option>
                                <option>AUDIO_TTS</option>
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <label>Modelos</label>
                            <select id="modelsSelect" class="form-control select2" multiple>
                                <option>gpt-4o-mini</option>
                                <option>claude-haiku</option>
                                <option>stable-diffusion-xl</option>
                                <option>polly-neural</option>
                                <option>vertex-gemini-pro</option>
                            </select>
                            <small class="text-muted">Se priorizan de izquierda a derecha.</small>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Estado</label>
                            <select id="statusSelect" class="form-control">
                                <option value="Activo">Activo</option>
                                <option value="En revisión">En revisión</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Reglas</label>
                        <div class="form-row">
                            <div class="col">
                                <input id="latencyInput" type="text" class="form-control" placeholder="p95 < 3s">
                            </div>
                            <div class="col">
                                <input id="costInput" type="text" class="form-control" placeholder="$0.20 / 1K tokens">
                            </div>
                        </div>
                        <small class="text-muted">Los modelos seleccionados se ordenan por prioridad (izquierda a derecha) y definen el stack de failover.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar ruta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
