<?php
$pageTitle = 'Routing';
$currentPage = 'routing';
ob_start();
?>
<script>
$(function() {
    const apiRouting = '<?php echo base_url('api/routing'); ?>';
    const apiTasks = '<?php echo base_url('api/tasks'); ?>';
    const apiModels = '<?php echo base_url('api/models'); ?>';

    let routingTable;
    let tasksList = [];
    let modelsList = [];

    const statusBadge = (status) => status
        ? '<span class="badge badge-success">Activo</span>'
        : '<span class="badge badge-secondary">Inactivo</span>';

    function initSelects() {
        $('#modelsSelect').select2({ width: '100%', placeholder: 'Selecciona modelos' });
        $('#taskSelect').select2({ width: '100%' });
    }

    function renderTable(data) {
        if (routingTable) {
            routingTable.destroy();
        }
        const $tbody = $('#routingTableBody');
        $tbody.empty();

        data.forEach(row => {
            const modelsHtml = (row.stack || [])
                .sort((a, b) => a.priority - b.priority)
                .map(m => `
                    <span class="badge badge-light border mr-1 mb-1 d-inline-flex align-items-center">
                        <span class="badge badge-info mr-1">${m.priority}</span>${m.model}
                        <small class="text-muted ml-1">${m.active ? 'Activo' : 'Inactivo'}</small>
                    </span>
                `)
                .join('');

            $tbody.append(`
                <tr>
                    <td>
                        <div class="font-weight-bold">${row.code}</div>
                        <small class="text-muted">${row.name || ''}</small>
                    </td>
                    <td>${modelsHtml}</td>
                    <td>${statusBadge(row.status)}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-primary btn-edit" data-task_id="${row.task_id}"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-outline-danger btn-delete" data-task_id="${row.task_id}"><i class="fas fa-trash"></i></button>
                        </div>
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

    function loadAll() {
        Promise.all([
            fetch(apiTasks).then(r => r.json()),
            fetch(apiModels).then(r => r.json()),
            fetch(apiRouting).then(r => r.json())
        ]).then(([tasksRes, modelsRes, routingRes]) => {
            tasksList = tasksRes.data || [];
            modelsList = modelsRes.data || [];

            // Rellenar selects
            const $taskSelect = $('#taskSelect');
            $taskSelect.empty();
            tasksList.forEach(t => {
                $taskSelect.append(new Option(`${t.code} - ${t.name || ''}`, t.id));
            });

            const $modelsSelect = $('#modelsSelect');
            $modelsSelect.empty();
            modelsList.forEach(m => {
                $modelsSelect.append(new Option(`${m.model_id} (${m.provider})`, m.id));
            });

            renderTable(routingRes.data || []);
        }).catch(() => alert('No se pudo cargar el ruteo.'));
    }

    function resetForm(mode = 'create') {
        $('#routingForm')[0].reset();
        $('#modelsSelect').val(null).trigger('change');
        $('#taskSelect').val(null).trigger('change');
        $('#routingForm').data('mode', mode);
        $('#routingModalLabel').text(mode === 'edit' ? 'Editar ruteo' : 'Nuevo ruteo');
    }

    $('#newRoutingBtn').on('click', function() {
        resetForm('create');
    });

    $(document).on('click', '.btn-edit', function() {
        resetForm('edit');
        const taskId = $(this).data('task_id');
        const routing = $('#routingTableBody tr').toArray();
        const current = (window._routingData || []).find(r => r.task_id === taskId);
        $('#taskSelect').val(taskId).trigger('change');
        if (current && current.stack) {
            const modelIds = current.stack.sort((a,b)=>a.priority-b.priority).map(m => m.model_id);
            $('#modelsSelect').val(modelIds).trigger('change');
        }
        $('#routingModal').modal('show');
    });

    $(document).on('click', '.btn-delete', function() {
        const taskId = $(this).data('task_id');
        if (!confirm('¿Eliminar ruteo de esta tarea?')) return;
        fetch(`${apiRouting}/${taskId}`, { method: 'DELETE' })
            .then(r => {
                if (!r.ok) throw new Error('error');
                loadAll();
            })
            .catch(() => alert('No se pudo eliminar el ruteo.'));
    });

    $('#routingForm').on('submit', function(e) {
        e.preventDefault();
        const taskId = $('#taskSelect').val();
        const models = $('#modelsSelect').val() || [];
        if (!taskId || models.length === 0) {
            alert('Selecciona tarea y al menos un modelo.');
            return;
        }
        const payload = {
            task_id: parseInt(taskId, 10),
            model_ids: models.map(id => parseInt(id, 10)),
        };

        fetch(apiRouting, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        }).then(async (r) => {
            if (!r.ok) {
                const msg = (await r.json().catch(() => ({}))).messages?.error || 'Error al guardar';
                throw new Error(msg);
            }
            $('#routingModal').modal('hide');
            loadAll();
        }).catch(err => alert(err.message));
    });

    initSelects();
    loadAll();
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
                    <button id="newRoutingBtn" class="btn btn-primary" data-toggle="modal" data-target="#routingModal">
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
                <h5 class="modal-title" id="routingModalLabel">Configurar ruta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="routingForm">
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Tarea</label>
                            <select id="taskSelect" class="form-control select2" style="width:100%"></select>
                        </div>
                        <div class="form-group col-md-5">
                            <label>Modelos</label>
                            <select id="modelsSelect" class="form-control select2" multiple></select>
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
