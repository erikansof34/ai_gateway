<?php
$pageTitle = 'AI Models';
$currentPage = 'models';
$models = [
    ['name' => 'gpt-4o-mini', 'provider' => 'OpenAI', 'type' => 'text', 'cost' => '$0.15', 'status' => 'Activo'],
    ['name' => 'claude-haiku', 'provider' => 'Bedrock', 'type' => 'text', 'cost' => '$0.11', 'status' => 'Activo'],
    ['name' => 'stable-diffusion-xl', 'provider' => 'Stability', 'type' => 'image', 'cost' => '$0.90', 'status' => 'En revisión'],
    ['name' => 'polly-neural', 'provider' => 'AWS', 'type' => 'audio', 'cost' => '$0.25', 'status' => 'Suspendido'],
];
$pageScripts = <<<HTML
<script>
$(function() {
    $('[data-target="#modelModal"]').on('click', function() {
        const modal = $('#modelModal');
        const isEdit = $(this).data('mode') === 'edit';
        modal.find('.modal-title').text(isEdit ? 'Editar modelo' : 'Registrar modelo');
        modal.find('input, select').val('');
        modal.find('select[name="status"]').val('Activo');
        if (isEdit) {
            modal.find('input[name="name"]').val($(this).data('name'));
            modal.find('input[name="cost"]').val($(this).data('cost'));
            modal.find('select[name="provider"]').val($(this).data('provider'));
            modal.find('select[name="type"]').val($(this).data('type'));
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
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modelModal" data-mode="create">
                        <i class="fas fa-plus mr-1"></i> Registrar modelo
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered datatable">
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
                        <tbody>
                            <?php foreach ($models as $model): ?>
                            <tr>
                                <td><?php echo $model['name']; ?></td>
                                <td><?php echo $model['provider']; ?></td>
                                <td><span class="badge badge-soft text-uppercase"><?php echo $model['type']; ?></span></td>
                                <td><?php echo $model['cost']; ?></td>
                                <td>
                                    <?php if ($model['status'] === 'Activo'): ?>
                                        <span class="badge badge-success">Activo</span>
                                    <?php elseif ($model['status'] === 'En revisión'): ?>
                                        <span class="badge badge-warning">En revisión</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Suspendido</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#modelModal"
                                        data-mode="edit" data-name="<?php echo $model['name']; ?>" data-provider="<?php echo $model['provider']; ?>"
                                        data-type="<?php echo $model['type']; ?>" data-cost="<?php echo $model['cost']; ?>" data-status="<?php echo $model['status']; ?>">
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

<div class="modal fade" id="modelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar modelo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Nombre del modelo</label>
                            <input type="text" name="name" class="form-control" placeholder="gpt-4o-mini">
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
                            <input type="text" name="cost" class="form-control" placeholder="$0.15">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Estado</label>
                            <select name="status" class="form-control">
                                <option value="Activo">Activo</option>
                                <option value="En revisión">En revisión</option>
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

<?php include(APPPATH . 'views/partials/footer.php'); ?>
