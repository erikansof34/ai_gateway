<?php
$pageTitle = 'AI Tasks';
$currentPage = 'tasks';
$tasks = [
    ['code' => 'TEXT_GENERAL', 'desc' => 'Generación y completions generales', 'sla' => '95% < 2s', 'status' => 'Activo'],
    ['code' => 'QA_RAG', 'desc' => 'Q&A con retrieval y grounding', 'sla' => '98% < 3s', 'status' => 'Activo'],
    ['code' => 'IMAGE_GENERATION', 'desc' => 'Imágenes prompt-to-image', 'sla' => '90% < 6s', 'status' => 'En revisión'],
    ['code' => 'AUDIO_TTS', 'desc' => 'Texto a voz neural', 'sla' => '92% < 4s', 'status' => 'Suspendido'],
];
$pageScripts = <<<HTML
<script>
$(function() {
    $('[data-target="#taskModal"]').on('click', function() {
        const modal = $('#taskModal');
        const isEdit = $(this).data('mode') === 'edit';
        modal.find('.modal-title').text(isEdit ? 'Editar tarea' : 'Crear tarea');
        modal.find('input, textarea').val('');
        modal.find('select').val('Activo');
        if (isEdit) {
            modal.find('input[name="code"]').val($(this).data('code'));
            modal.find('textarea[name="desc"]').val($(this).data('desc'));
            modal.find('select[name="status"]').val($(this).data('status'));
        }
    });
});
</script>
HTML;
?>
<?php include(APPPATH . 'views/partials/header.php'); ?>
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
                    <button class="btn btn-primary" data-toggle="modal" data-target="#taskModal" data-mode="create">
                        <i class="fas fa-plus mr-1"></i> Nueva tarea
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-hover table-bordered datatable">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Descripción</th>
                                <th>SLA objetivo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><strong><?php echo $task['code']; ?></strong></td>
                                <td><?php echo $task['desc']; ?></td>
                                <td><?php echo $task['sla']; ?></td>
                                <td>
                                    <?php if ($task['status'] === 'Activo'): ?>
                                        <span class="badge badge-success">Activo</span>
                                    <?php elseif ($task['status'] === 'En revisión'): ?>
                                        <span class="badge badge-warning">En revisión</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Suspendido</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#taskModal"
                                        data-mode="edit" data-code="<?php echo $task['code']; ?>" data-desc="<?php echo $task['desc']; ?>" data-status="<?php echo $task['status']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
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
                <h5 class="modal-title">Crear tarea</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Código</label>
                            <input type="text" name="code" class="form-control" placeholder="TEXT_GENERAL">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Estado</label>
                            <select name="status" class="form-control">
                                <option value="Activo">Activo</option>
                                <option value="En revisión">En revisión</option>
                                <option value="Suspendido">Suspendido</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea name="desc" class="form-control" rows="3" placeholder="Propósito de la tarea"></textarea>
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

<?php include(APPPATH . 'views/partials/footer.php'); ?>
