<?php
$pageTitle = 'Domains';
$currentPage = 'domains';
$pageScripts = (function () {
    ob_start();
?>
    <script>
        $(function() {
            const apiUrl = '<?php echo base_url('api/domains'); ?>';
            let table;

            const statusBadge = (status) => {
                return status ?
                    '<span class="badge badge-success">Activo</span>' :
                    '<span class="badge badge-secondary">Suspendido</span>';
            };

            function initTable() {
                table = $('#domainsTable').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 8,
                    language: {
                        search: 'Buscar:',
                        lengthMenu: 'Mostrar _MENU_',
                        info: 'Mostrando _START_ a _END_ de _TOTAL_',
                        paginate: {
                            previous: 'Prev',
                            next: 'Sig'
                        }
                    }
                });
            }

            function loadDomains() {
                fetch(apiUrl)
                    .then(r => r.json())
                    .then(({
                        data
                    }) => {
                        if (!table) initTable();
                        table.clear();
                        data.forEach(row => {
                            table.row.add([
                                row.domain,
                                row.monthly_limit ?? '—',
                                row.tokens_used ?? 0,
                                statusBadge(row.status),
                                `
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-primary btn-edit" data-id="${row.id}" data-domain="${row.domain}" data-monthly="${row.monthly_limit ?? ''}" data-status="${row.status ? 'Activo' : 'Suspendido'}"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-outline-danger btn-delete" data-id="${row.id}"><i class="fas fa-trash"></i></button>
                        </div>
                        `
                            ]);
                        });
                        table.draw();
                    })
                    .catch(() => alert('No se pudo cargar el listado de dominios.'));
            }

            function resetForm(mode = 'create') {
                $('#domainForm')[0].reset();
                $('#domainForm input[name="id"]').val('');
                $('#domainModalLabel').text(mode === 'edit' ? 'Editar dominio' : 'Crear dominio');
                $('#domainForm').data('mode', mode);
            }

            $('#newDomainBtn').on('click', function() {
                resetForm('create');
            });

            $(document).on('click', '.btn-edit', function() {
                resetForm('edit');
                $('#domainForm input[name="id"]').val($(this).data('id'));
                $('#domainForm input[name="domain"]').val($(this).data('domain'));
                $('#domainForm input[name="monthly_limit"]').val($(this).data('monthly'));
                $('#domainForm select[name="status"]').val($(this).data('status'));
                $('#domainModal').modal('show');
            });

            $(document).on('click', '.btn-delete', function() {
                const id = $(this).data('id');
                if (!confirm('¿Eliminar dominio?')) return;
                fetch(`${apiUrl}/${id}`, {
                        method: 'DELETE'
                    })
                    .then(r => {
                        if (!r.ok) throw new Error('error');
                        loadDomains();
                    })
                    .catch(() => alert('No se pudo eliminar el dominio.'));
            });

            $('#domainForm').on('submit', function(e) {
                e.preventDefault();
                const mode = $(this).data('mode') || 'create';
                const id = $('#domainForm input[name="id"]').val();
                const payload = {
                    domain: $('#domainForm input[name="domain"]').val(),
                    monthly_limit: $('#domainForm input[name="monthly_limit"]').val(),
                    status: $('#domainForm select[name="status"]').val(),
                };

                const options = {
                    method: mode === 'edit' ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload),
                };

                const url = mode === 'edit' ? `${apiUrl}/${id}` : apiUrl;

                fetch(url, options)
                    .then(async (r) => {
                        if (!r.ok) {
                            const msg = (await r.json().catch(() => ({}))).messages?.error || 'Error al guardar';
                            throw new Error(msg);
                        }
                        $('#domainModal').modal('hide');
                        loadDomains();
                    })
                    .catch((err) => alert(err.message));
            });

            loadDomains();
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
                    <button id="newDomainBtn" class="btn btn-primary" data-toggle="modal" data-target="#domainModal" data-mode="create">
                        <i class="fas fa-plus mr-1"></i> Nuevo dominio
                    </button>
                </div>
                <div class="card-body">
                    <table id="domainsTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Dominio</th>
                                <th>Tokens mensuales</th>
                                <th>Tokens usados</th>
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

<div class="modal fade" id="domainModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="domainModalLabel">Crear dominio</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="domainForm" data-mode="create">
                <div class="modal-body">
                    <input type="hidden" name="id">
                    <div class="form-group">
                        <label>Dominio</label>
                        <input type="text" name="domain" class="form-control" placeholder="midominio.com">
                    </div>
                    <div class="form-group">
                        <label>Tokens mensuales</label>
                        <input type="number" name="monthly_limit" class="form-control" placeholder="500000">
                        <small class="text-muted">Cantidad de tokens asignados por ciclo.</small>
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="status" class="form-control">
                            <option value="Activo">Activo</option>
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

<?php include __DIR__ . '/../partials/footer.php'; ?>