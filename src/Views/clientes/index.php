<?php
$title = 'Clientes';
$activeMenu = 'clientes';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-users text-primary me-2"></i>
                Gerenciar Clientes
            </h1>
            <a href="/clientes/create" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                Novo Cliente
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="card-title mb-0">Lista de Clientes</h5>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text"
                                id="searchInput"
                                class="form-control"
                                placeholder="Buscar por nome, email ou CPF...">
                            <button class="btn btn-outline-secondary" type="button" id="searchBtn">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div id="tableContainer">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>CPF</th>
                                    <th>Email</th>
                                    <th>Telefone</th>
                                    <th>Status</th>
                                    <th>Data Criação</th>
                                    <th width="120">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="clientesTableBody">
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Carregando...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <nav id="pagination" class="mt-4">
                    <ul class="pagination justify-content-center"></ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Exclusão</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir este cliente?</p>
                <p class="text-muted small">Esta ação não poderá ser desfeita.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Excluir</button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
    $(document).ready(function() {
        let currentPage = 1;
        let currentSearch = '';
        let deleteClienteId = null;

        loadClientes();

        $('#searchInput').on('keyup', function(e) {
            if (e.keyCode === 13) {
                performSearch();
            }
        });

        $('#searchBtn').on('click', performSearch);

        function performSearch() {
            currentSearch = $('#searchInput').val();
            currentPage = 1;
            loadClientes();
        }

        function loadClientes() {
            $.ajax({
                url: '/clientes',
                method: 'GET',
                data: {
                    ajax: true,
                    page: currentPage,
                    search: currentSearch
                },
                beforeSend: function() {
                    $('#clientesTableBody').html(`
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Carregando...</span>
                            </div>
                        </td>
                    </tr>
                `);
                },
                success: function(response) {
                    renderTable(response.data);
                    renderPagination(response);
                },
                error: function() {
                    $('#clientesTableBody').html(`
                    <tr>
                        <td colspan="8" class="text-center py-4 text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Erro ao carregar dados
                        </td>
                    </tr>
                `);
                }
            });
        }

        function renderTable(clientes) {
            let html = '';

            if (clientes.length === 0) {
                html = `
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="fas fa-users me-2"></i>
                        Nenhum cliente encontrado
                    </td>
                </tr>
            `;
            } else {
                clientes.forEach(function(cliente) {
                    const statusClass = cliente.status === 'ativo' ? 'success' : 'warning';
                    const dataFormatada = new Date(cliente.data_criacao).toLocaleDateString('pt-BR');

                    html += `
                    <tr>
                        <td>${cliente.id}</td>
                        <td>${cliente.nome}</td>
                        <td>${cliente.cpf}</td>
                        <td>${cliente.email}</td>
                        <td>${cliente.telefone || '-'}</td>
                        <td>
                            <span class="badge bg-${statusClass}">${cliente.status}</span>
                        </td>
                        <td>${dataFormatada}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="/clientes/edit?id=${cliente.id}" 
                                   class="btn btn-outline-primary" 
                                   title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-outline-danger delete-btn" 
                                        data-id="${cliente.id}" 
                                        data-nome="${cliente.nome}"
                                        title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                });
            }

            $('#clientesTableBody').html(html);

            $('.delete-btn').on('click', function() {
                deleteClienteId = $(this).data('id');
                const nome = $(this).data('nome');

                $('#deleteModal .modal-body p:first').html(
                    `Tem certeza que deseja excluir o cliente <strong>${nome}</strong>?`
                );

                $('#deleteModal').modal('show');
            });
        }

        function renderPagination(response) {
            let html = '';

            if (response.pages > 1) {
                // Botão anterior
                html += `
                <li class="page-item ${response.page <= 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${response.page - 1}">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            `;

                const startPage = Math.max(1, response.page - 2);
                const endPage = Math.min(response.pages, response.page + 2);

                for (let i = startPage; i <= endPage; i++) {
                    html += `
                    <li class="page-item ${i === response.page ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `;
                }

                html += `
                <li class="page-item ${response.page >= response.pages ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${response.page + 1}">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            `;
            }

            $('#pagination ul').html(html);

            $('#pagination a').on('click', function(e) {
                e.preventDefault();
                const page = $(this).data('page');
                if (page && page !== currentPage) {
                    currentPage = page;
                    loadClientes();
                }
            });
        }

        $('#confirmDelete').on('click', function() {
            if (!deleteClienteId) return;

            $.ajax({
                url: '/clientes/delete',
                method: 'POST',
                data: {
                    id: deleteClienteId
                },
                beforeSend: function() {
                    $('#confirmDelete').prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-1"></span>Excluindo...'
                    );
                },
                success: function(response) {
                    $('#deleteModal').modal('hide');

                    if (response.success) {
                        showAlert('success', response.message);
                        loadClientes();
                    } else {
                        showAlert('danger', response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Erro ao excluir cliente');
                },
                complete: function() {
                    $('#confirmDelete').prop('disabled', false).html('Excluir');
                    deleteClienteId = null;
                }
            });
        });

        function showAlert(type, message) {
            const alert = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

            $('.container-fluid').prepend(alert);

            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        }
    });
</script>
<?php
$scripts = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>