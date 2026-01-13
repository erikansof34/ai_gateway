<?php
$pageTitle = 'AI Models';
$currentPage = 'models';
$pageScripts = (function () {
    ob_start();
?>
<script>
$(function() {
    const apiUrl = '<?php echo base_url('api/models'); ?>';
    let table;

    const statusBadge = (status) => status
        ? '<span class="badge badge-success">Activo</span>'
        : '<span class="badge badge-secondary">Suspendido</span>';

    function initTable() {
        table = $('#modelsTable').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 8,
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_',
                info: 'Mostrando _START_ a _END_ de _TOTAL_',
                paginate: { previous: 'Prev', next: 'Sig' }
            }
        });
    }

    function loadModels() {
        fetch(apiUrl)
            .then(r => r.json())
            .then(({ data }) => {
                if (!table) initTable();
                table.clear();
                data.forEach(row => {
                    table.row.add([
                        row.model_id,
                        row.provider,
                        `<span class="badge badge-soft text-uppercase">${row.type}</span>`,
                        row.cost_per_1k,
                        statusBadge(row.status),
                        `
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-primary btn-edit" data-id="${row.id}" data-model_id="${row.model_id}" data-provider="${row.provider}" data-type="${row.type}" data-cost="${row.cost_per_1k}" data-status="${row.status ? 'Activo' : 'Suspendido'}"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-outline-danger btn-delete" data-id="${row.id}"><i class="fas fa-trash"></i></button>
                        </div>
                        `
                    ]);
                });
                table.draw();
            })
            .catch(() => alert('No se pudo cargar el listado de modelos.'));
    }

    function resetForm(mode = 'create') {
        $('#modelForm')[0].reset();
        $('#modelForm input[name="id"]').val('');
        $('#modelForm').data('mode', mode);
        $('#modelModalLabel').text(mode === 'edit' ? 'Editar modelo' : 'Registrar modelo');
    }

    $('#newModelBtn').on('click', function() {
        resetForm('create');
    });

    $(document).on('click', '.btn-edit', function() {
        resetForm('edit');
        $('#modelForm input[name="id"]').val($(this).data('id'));
        $('#modelForm input[name="model_id"]').val($(this).data('model_id'));
        $('#modelForm select[name="provider"]').val($(this).data('provider'));
        $('#modelForm select[name="type"]').val($(this).data('type'));
        $('#modelForm input[name="cost_per_1k"]').val($(this).data('cost'));
        $('#modelForm select[name="status"]').val($(this).data('status'));
        $('#modelModal').modal('show');
    });

    $(document).on('click', '.btn-delete', function() {
        const id = $(this).data('id');
        if (!confirm('¿Eliminar modelo?')) return;
        fetch(`${apiUrl}/${id}`, { method: 'DELETE' })
            .then(r => {
                if (!r.ok) throw new Error('error');
                loadModels();
            })
            .catch(() => alert('No se pudo eliminar el modelo.'));
    });

    $('#modelForm').on('submit', function(e) {
        e.preventDefault();
        const mode = $(this).data('mode') || 'create';
        const id = $('#modelForm input[name="id"]').val();
        const payload = {
            model_id: $('#modelForm input[name="model_id"]').val(),
            provider: $('#modelForm select[name="provider"]').val(),
            type: $('#modelForm select[name="type"]').val(),
            cost_per_1k: $('#modelForm input[name="cost_per_1k"]').val(),
            status: $('#modelForm select[name="status"]').val(),
        };

        const options = {
            method: mode === 'edit' ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        };

        const url = mode === 'edit' ? `${apiUrl}/${id}` : apiUrl;

        fetch(url, options)
            .then(async (r) => {
                if (!r.ok) {
                    const msg = (await r.json().catch(() => ({}))).messages?.error || 'Error al guardar';
                    throw new Error(msg);
                }
                $('#modelModal').modal('hide');
                loadModels();
            })
            .catch((err) => alert(err.message));
    });

    loadModels();
});
</script>
<?php
    return ob_get_clean();
})();
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0">AI Models</h1>
                    <p class="text-muted mb-0">Inventario de modelos y costos por proveedor.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">AI Models</li>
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
                        <h3 class="card-title mb-0">Modelos registrados</h3>
                        <p class="text-muted mb-0">Control de proveedor, tipo y costo por 1K tokens.</p>
                    </div>
                    <button id="newModelBtn" class="btn btn-primary" data-toggle="modal" data-target="#modelModal" data-mode="create">
                        <i class="fas fa-plus mr-1"></i> Registrar modelo
                    </button>
                </div>
                <div class="card-body">
                    <table id="modelsTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Proveedor</th>
                                <th>Tipo</th>
                                <th>Costo 1K tokens</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="modelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modelModalLabel">Registrar modelo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="modelForm" data-mode="create">
                <div class="modal-body">
                    <input type="hidden" name="id">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Nombre del modelo</label>
                            <input type="text" name="model_id" class="form-control" placeholder="gpt-4o-mini">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Proveedor</label>
                            <select name="provider" class="form-control">
                                <option>OpenAI</option>
                                <option>Bedrock</option>
                                <option>Azure OpenAI</option>
                                <option>Vertex AI</option>
                                <option>Stability</option>
                                <option>AWS</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Tipo</label>
                            <select name="type" class="form-control">
                                <option value="text">Text</option>
                                <option value="image">Image</option>
                                <option value="audio">Audio</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Costo por 1K tokens</label>
                            <input type="number" step="0.0001" name="cost_per_1k" class="form-control" placeholder="0.1500">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Estado</label>
                            <select name="status" class="form-control">
                                <option value="Activo">Activo</option>
                                <option value="Suspendido">Suspendido</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
