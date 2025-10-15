<?php
$title = 'Pedidos';
$activeMenu = 'pedidos';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-shopping-bag text-primary me-2"></i>
                Gerenciar Pedidos
            </h1>
            <a href="/pedidos/create" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                Novo Pedido
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-4">
                        <h5 class="card-title mb-0">Lista de Pedidos</h5>
                    </div>
                    <div class="col-md-4">
                        <select id="statusFilter" class="form-select form-select-sm">
                            <option value="">Todos os status</option>
                            <option value="pendente">Pendente</option>
                            <option value="processando">Processando</option>
                            <option value="enviado">Enviado</option>
                            <option value="entregue">Entregue</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text"
                                id="searchInput"
                                class="form-control form-control-sm"
                                placeholder="Buscar por cliente...">
                            <button class="btn btn-outline-secondary btn-sm" type="button" id="searchBtn">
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
                                    <th>Cliente</th>
                                    <th>Valor Total</th>
                                    <th>Status</th>
                                    <th>Data Pedido</th>
                                    <th width="150">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="pedidosTableBody">
                                <tr>
                                    <td colspan="6" class="text-center py-4">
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
                    <ul class="pagination justify-content-center">
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalhes do Pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsContent"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alterar Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="statusForm">
                    <input type="hidden" id="statusPedidoId">
                    <div class="mb-3">
                        <label for="novoStatus" class="form-label">Novo Status</label>
                        <select class="form-select" id="novoStatus" required>
                            <option value="">Selecione...</option>
                            <option value="pendente">Pendente</option>
                            <option value="processando">Processando</option>
                            <option value="enviado">Enviado</option>
                            <option value="entregue">Entregue</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmStatusChange">Alterar</button>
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
                <p>Tem certeza que deseja excluir este pedido?</p>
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
        let currentStatus = '';
        let deletePedidoId = null;

        loadPedidos();

        $('#searchInput').on('keyup', function(e) {
            if (e.keyCode === 13) {
                performSearch();
            }
        });

        $('#searchBtn').on('click', performSearch);

        $('#statusFilter').on('change', function() {
            currentStatus = $(this).val();
            currentPage = 1;
            loadPedidos();
        });

        function performSearch() {
            currentSearch = $('#searchInput').val();
            currentPage = 1;
            loadPedidos();
        }

        function loadPedidos() {
            $.ajax({
                url: '/pedidos',
                method: 'GET',
                data: {
                    ajax: true,
                    page: currentPage,
                    search: currentSearch,
                    status: currentStatus
                },
                beforeSend: function() {
                    $('#pedidosTableBody').html(`
                    <tr>
                        <td colspan="6" class="text-center py-4">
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
                    $('#pedidosTableBody').html(`
                    <tr>
                        <td colspan="6" class="text-center py-4 text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Erro ao carregar dados
                        </td>
                    </tr>
                `);
                }
            });
        }

        function renderTable(pedidos) {
            let html = '';

            if (pedidos.length === 0) {
                html = `
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="fas fa-shopping-bag me-2"></i>
                        Nenhum pedido encontrado
                    </td>
                </tr>
            `;
            } else {
                pedidos.forEach(function(pedido) {
                    const statusConfig = getStatusConfig(pedido.status);
                    const dataFormatada = new Date(pedido.data_pedido).toLocaleDateString('pt-BR');
                    const valorFormatado = new Intl.NumberFormat('pt-BR', {
                        style: 'currency',
                        currency: 'BRL'
                    }).format(pedido.valor_total);

                    html += `
                    <tr>
                        <td>#${pedido.id}</td>
                        <td>${pedido.cliente_nome}</td>
                        <td>${valorFormatado}</td>
                        <td>
                            <span class="badge bg-${statusConfig.class}">${statusConfig.label}</span>
                        </td>
                        <td>${dataFormatada}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button type="button" 
                                        class="btn btn-outline-info details-btn" 
                                        data-id="${pedido.id}"
                                        title="Ver Detalhes">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-outline-warning status-btn" 
                                        data-id="${pedido.id}"
                                        title="Alterar Status">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="/pedidos/edit?id=${pedido.id}" 
                                   class="btn btn-outline-primary" 
                                   title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-outline-danger delete-btn" 
                                        data-id="${pedido.id}"
                                        title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                });
            }

            $('#pedidosTableBody').html(html);

            $('.details-btn').on('click', function() {
                showPedidoDetails($(this).data('id'));
            });

            $('.status-btn').on('click', function() {
                showStatusModal($(this).data('id'));
            });

            $('.delete-btn').on('click', function() {
                deletePedidoId = $(this).data('id');
                $('#deleteModal').modal('show');
            });
        }

        function getStatusConfig(status) {
            const configs = {
                'pendente': {
                    class: 'warning',
                    label: 'Pendente'
                },
                'processando': {
                    class: 'info',
                    label: 'Processando'
                },
                'enviado': {
                    class: 'primary',
                    label: 'Enviado'
                },
                'entregue': {
                    class: 'success',
                    label: 'Entregue'
                },
                'cancelado': {
                    class: 'danger',
                    label: 'Cancelado'
                }
            };

            return configs[status] || {
                class: 'secondary',
                label: status
            };
        }

        function showPedidoDetails(id) {
            $.ajax({
                url: `/pedidos/show?id=${id}`,
                method: 'GET',
                beforeSend: function() {
                    $('#detailsContent').html(`
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Carregando...</span>
                        </div>
                    </div>
                `);
                    $('#detailsModal').modal('show');
                },
                success: function(pedido) {
                    if (pedido.error) {
                        $('#detailsContent').html(`
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            ${pedido.error}
                        </div>
                    `);
                        return;
                    }

                    const statusConfig = getStatusConfig(pedido.status);
                    const dataFormatada = new Date(pedido.data_pedido).toLocaleDateString('pt-BR');

                    let itensHtml = '';
                    let valorTotal = 0;

                    pedido.itens.forEach(function(item) {
                        const subtotal = item.quantidade * item.preco_unitario;
                        valorTotal += subtotal;

                        itensHtml += `
                        <tr>
                            <td>${item.produto_nome}</td>
                            <td>${item.quantidade}</td>
                            <td>R$ ${parseFloat(item.preco_unitario).toFixed(2)}</td>
                            <td>R$ ${subtotal.toFixed(2)}</td>
                        </tr>
                    `;
                    });

                    const html = `
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Pedido:</strong> #${pedido.id}<br>
                            <strong>Cliente:</strong> ${pedido.cliente_nome}<br>
                            <strong>Email:</strong> ${pedido.cliente_email}
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong> <span class="badge bg-${statusConfig.class}">${statusConfig.label}</span><br>
                            <strong>Data:</strong> ${dataFormatada}<br>
                            <strong>Valor Total:</strong> R$ ${valorTotal.toFixed(2)}
                        </div>
                    </div>
                    
                    ${pedido.observacoes ? `
                        <div class="mb-3">
                            <strong>Observações:</strong><br>
                            <div class="text-muted">${pedido.observacoes}</div>
                        </div>
                    ` : ''}
                    
                    <h6>Itens do Pedido</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Qtd</th>
                                    <th>Preço Unit.</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${itensHtml}
                            </tbody>
                        </table>
                    </div>
                `;

                    $('#detailsContent').html(html);
                },
                error: function() {
                    $('#detailsContent').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Erro ao carregar detalhes do pedido
                    </div>
                `);
                }
            });
        }

        function showStatusModal(id) {
            $('#statusPedidoId').val(id);
            $('#novoStatus').val('');
            $('#statusModal').modal('show');
        }

        $('#confirmStatusChange').on('click', function() {
            const pedidoId = $('#statusPedidoId').val();
            const novoStatus = $('#novoStatus').val();

            if (!novoStatus) {
                return;
            }

            $.ajax({
                url: '/pedidos/updateStatus',
                method: 'POST',
                data: {
                    id: pedidoId,
                    status: novoStatus
                },
                beforeSend: function() {
                    $('#confirmStatusChange').prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-1"></span>Alterando...'
                    );
                },
                success: function(response) {
                    $('#statusModal').modal('hide');

                    if (response.success) {
                        showAlert('success', response.message);
                        loadPedidos();
                    } else {
                        showAlert('danger', response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Erro ao alterar status');
                },
                complete: function() {
                    $('#confirmStatusChange').prop('disabled', false).html('Alterar');
                }
            });
        });

        function renderPagination(response) {
            let html = '';

            if (response.pages > 1) {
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
                    loadPedidos();
                }
            });
        }

        $('#confirmDelete').on('click', function() {
            if (!deletePedidoId) return;

            $.ajax({
                url: '/pedidos/delete',
                method: 'POST',
                data: {
                    id: deletePedidoId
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
                        loadPedidos();
                    } else {
                        showAlert('danger', response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Erro ao excluir pedido');
                },
                complete: function() {
                    $('#confirmDelete').prop('disabled', false).html('Excluir');
                    deletePedidoId = null;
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