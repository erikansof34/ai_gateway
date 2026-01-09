<?php
$pageTitle = 'Domains';
$currentPage = 'domains';
$mockDomains = [
    ['domain' => 'fintech.ai', 'monthly' => '500k', 'used' => '320k', 'status' => 'Activo'],
    ['domain' => 'acme.io', 'monthly' => '350k', 'used' => '210k', 'status' => 'Activo'],
    ['domain' => 'retailhub.com', 'monthly' => '420k', 'used' => '398k', 'status' => 'En revisión'],
    ['domain' => 'eduverse.net', 'monthly' => '150k', 'used' => '90k', 'status' => 'Suspendido'],
];
$pageScripts = <<<HTML
<script>
$(function() {
    $('[data-target="#domainModal"]').on('click', function() {
        const modal = $('#domainModal');
        const isEdit = $(this).data('mode') === 'edit';
        modal.find('.modal-title').text(isEdit ? 'Editar dominio' : 'Crear dominio');
        if (isEdit) {
            modal.find('input[name="domain"]').val($(this).data('domain'));
            modal.find('input[name="tokens"]').val($(this).data('monthly'));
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
                    <h1 class="m-0">Dominios</h1>
                    <p class="text-muted mb-0">Administra cupos y estado de cada dominio.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Domains</li>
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
                        <h3 class="card-title mb-0">Listado de dominios</h3>
                        <p class="text-muted mb-0">Cupos mensuales, uso y estado operativo.</p>
                    </div>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#domainModal" data-mode="create">
                        <i class="fas fa-plus mr-1"></i> Nuevo dominio
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered datatable">
                        <thead>
                            <tr>
                                <th>Dominio</th>
                                <th>Tokens mensuales</th>
                                <th>Tokens usados</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mockDomains as $row): ?>
                            <tr>
                                <td><?php echo $row['domain']; ?></td>
                                <td><?php echo $row['monthly']; ?></td>
                                <td><?php echo $row['used']; ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Activo'): ?>
                                        <span class="badge badge-success">Activo</span>
                                    <?php elseif ($row['status'] === 'En revisión'): ?>
                                        <span class="badge badge-warning">En revisión</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Suspendido</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#domainModal"
                                        data-mode="edit" data-domain="<?php echo $row['domain']; ?>" data-monthly="<?php echo $row['monthly']; ?>" data-status="<?php echo $row['status']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-outline-dark"><i class="fas fa-toggle-on"></i></button>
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

<div class="modal fade" id="domainModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear dominio</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Dominio</label>
                        <input type="text" name="domain" class="form-control" placeholder="midominio.com">
                    </div>
                    <div class="form-group">
                        <label>Tokens mensuales</label>
                        <input type="number" name="tokens" class="form-control" placeholder="500000">
                        <small class="text-muted">Cantidad de tokens asignados por ciclo.</small>
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="status" class="form-control">
                            <option value="Activo">Activo</option>
                            <option value="En revisión">En revisión</option>
                            <option value="Suspendido">Suspendido</option>
                        </select>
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
