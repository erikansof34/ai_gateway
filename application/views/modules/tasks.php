<?php
$pageTitle = 'AI Tasks';
$currentPage = 'tasks';
$pageScripts = (function () {
    ob_start();
?>
<script>
$(function() {
    const apiUrl = '<?php echo base_url('api/tasks'); ?>';
    let table;

    const statusBadge = (status) => status
        ? '<span class="badge badge-success">Activo</span>'
        : '<span class="badge badge-secondary">Suspendido</span>';

    function initTable() {
        table = $('#tasksTable').DataTable({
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

    function loadTasks() {
        fetch(apiUrl)
            .then(r => r.json())
            .then(({ data }) => {
                if (!table) initTable();
                table.clear();
                data.forEach(row => {
                    table.row.add([
                        `<strong>${row.code}</strong>`,
                        row.name || '—',
                        row.sla || '—',
                        statusBadge(row.status),
                        `
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-primary btn-edit" data-id="${row.id}" data-code="${row.code}" data-name="${row.name || ''}" data-sla="${row.sla || ''}" data-status="${row.status ? 'Activo' : 'Suspendido'}"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-outline-danger btn-delete" data-id="${row.id}"><i class="fas fa-trash"></i></button>
                        </div>
                        `
                    ]);
                });
                table.draw();
            })
            .catch(() => alert('No se pudo cargar el listado de tareas.'));
    }

    function resetForm(mode = 'create') {
        $('#taskForm')[0].reset();
        $('#taskForm input[name="id"]').val('');
        $('#taskForm').data('mode', mode);
        $('#taskModalLabel').text(mode === 'edit' ? 'Editar tarea' : 'Crear tarea');
    }

    $('#newTaskBtn').on('click', function() {
        resetForm('create');
    });

    $(document).on('click', '.btn-edit', function() {
        resetForm('edit');
        $('#taskForm input[name="id"]').val($(this).data('id'));
        $('#taskForm input[name="code"]').val($(this).data('code'));
        $('#taskForm input[name="name"]').val($(this).data('name'));
        $('#taskForm input[name="sla"]').val($(this).data('sla'));
        $('#taskForm select[name="status"]').val($(this).data('status'));
        $('#taskModal').modal('show');
    });

    $(document).on('click', '.btn-delete', function() {
        const id = $(this).data('id');
        if (!confirm('¿Eliminar tarea?')) return;
        fetch(`${apiUrl}/${id}`, { method: 'DELETE' })
            .then(r => {
                if (!r.ok) throw new Error('error');
                loadTasks();
            })
            .catch(() => alert('No se pudo eliminar la tarea.'));
    });

    $('#taskForm').on('submit', function(e) {
        e.preventDefault();
        const mode = $(this).data('mode') || 'create';
        const id = $('#taskForm input[name="id"]').val();
        const payload = {
            code: $('#taskForm input[name="code"]').val(),
            name: $('#taskForm input[name="name"]').val(),
            sla: $('#taskForm input[name="sla"]').val(),
            status: $('#taskForm select[name="status"]').val(),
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
                $('#taskModal').modal('hide');
                loadTasks();
            })
            .catch((err) => alert(err.message));
    });

    loadTasks();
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
                    <h1 class="m-0">AI Tasks</h1>
                    <p class="text-muted mb-0">Definición de tareas y flujos funcionales.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">AI Tasks</li>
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
                        <h3 class="card-title mb-0">Listado de tareas</h3>
                        <p class="text-muted mb-0">Cada tarea se rutea a modelos y proveedores.</p>
                    </div>
                    <button id="newTaskBtn" class="btn btn-primary" data-toggle="modal" data-target="#taskModal" data-mode="create">
                        <i class="fas fa-plus mr-1"></i> Nueva tarea
                    </button>
                </div>
                <div class="card-body">
                    <table id="tasksTable" class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nombre/Descripción</th>
                                <th>SLA objetivo</th>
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

<div class="modal fade" id="taskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskModalLabel">Crear tarea</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="taskForm" data-mode="create">
                <div class="modal-body">
                    <input type="hidden" name="id">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Código</label>
                            <input type="text" name="code" class="form-control" placeholder="TEXT_GENERAL">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Estado</label>
                            <select name="status" class="form-control">
                                <option value="Activo">Activo</option>
                                <option value="Suspendido">Suspendido</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nombre / Descripción</label>
                        <input name="name" class="form-control" placeholder="Propósito de la tarea">
                    </div>
                    <div class="form-group">
                        <label>SLA objetivo</label>
                        <input type="text" name="sla" class="form-control" placeholder="95% < 2s">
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
