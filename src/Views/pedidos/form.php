<?php
$title = isset($pedido) ? 'Editar Pedido' : 'Novo Pedido';
$activeMenu = 'pedidos';

$oldData = $_SESSION['old_data'] ?? [];
unset($_SESSION['old_data']);

$dados = $pedido ?? $oldData;

ob_start();
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shopping-bag text-primary me-2"></i>
                        <?= isset($pedido) ? 'Editar Pedido #' . $pedido['id'] : 'Novo Pedido' ?>
                    </h5>
                    <a href="/pedidos" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form id="pedidoForm" method="POST">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="cliente_id" class="form-label">
                                Cliente <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="cliente_id" name="cliente_id" required>
                                <option value="">Selecione um cliente...</option>
                                <?php foreach ($clientes as $cliente): ?>
                                    <option value="<?= $cliente['id'] ?>"
                                        <?= ($dados['cliente_id'] ?? '') == $cliente['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cliente['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pendente" <?= ($dados['status'] ?? 'pendente') === 'pendente' ? 'selected' : '' ?>>
                                    Pendente
                                </option>
                                <option value="processando" <?= ($dados['status'] ?? '') === 'processando' ? 'selected' : '' ?>>
                                    Processando
                                </option>
                                <option value="enviado" <?= ($dados['status'] ?? '') === 'enviado' ? 'selected' : '' ?>>
                                    Enviado
                                </option>
                                <option value="entregue" <?= ($dados['status'] ?? '') === 'entregue' ? 'selected' : '' ?>>
                                    Entregue
                                </option>
                                <option value="cancelado" <?= ($dados['status'] ?? '') === 'cancelado' ? 'selected' : '' ?>>
                                    Cancelado
                                </option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control"
                            id="observacoes"
                            name="observacoes"
                            rows="3"
                            placeholder="Observações sobre o pedido..."><?= htmlspecialchars($dados['observacoes'] ?? '') ?></textarea>
                    </div>

                    <div class="border rounded p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">
                                <i class="fas fa-list me-2"></i>
                                Itens do Pedido
                            </h6>
                            <button type="button" class="btn btn-success btn-sm" id="addProduct">
                                <i class="fas fa-plus me-1"></i>
                                Adicionar Produto
                            </button>
                        </div>

                        <div id="itensContainer">
                            <?php if (isset($itens) && count($itens) > 0): ?>
                                <?php foreach ($itens as $index => $item): ?>
                                    <div class="row mb-3 item-row" data-index="<?= $index ?>">
                                        <div class="col-md-5">
                                            <label class="form-label">Produto</label>
                                            <select class="form-select produto-select" name="produtos[]" required>
                                                <option value="">Selecione um produto...</option>
                                                <?php foreach ($produtos as $produto): ?>
                                                    <option value="<?= $produto['id'] ?>"
                                                        data-preco="<?= $produto['preco'] ?>"
                                                        <?= $item['produto_id'] == $produto['id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($produto['nome']) ?> - R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Quantidade</label>
                                            <input type="number"
                                                class="form-control quantidade-input"
                                                name="quantidades[]"
                                                value="<?= $item['quantidade'] ?>"
                                                min="1"
                                                required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Subtotal</label>
                                            <input type="text"
                                                class="form-control subtotal-display"
                                                value="R$ <?= number_format($item['quantidade'] * $item['preco_unitario'], 2, ',', '.') ?>"
                                                readonly>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label">&nbsp;</label>
                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm d-block remove-item-btn">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="row mb-3 item-row" data-index="0">
                                    <div class="col-md-5">
                                        <label class="form-label">Produto</label>
                                        <select class="form-select produto-select" name="produtos[]" required>
                                            <option value="">Selecione um produto...</option>
                                            <?php foreach ($produtos as $produto): ?>
                                                <option value="<?= $produto['id'] ?>" data-preco="<?= $produto['preco'] ?>">
                                                    <?= htmlspecialchars($produto['nome']) ?> - R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Quantidade</label>
                                        <input type="number"
                                            class="form-control quantidade-input"
                                            name="quantidades[]"
                                            value="1"
                                            min="1"
                                            required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Subtotal</label>
                                        <input type="text"
                                            class="form-control subtotal-display"
                                            value="R$ 0,00"
                                            readonly>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button"
                                            class="btn btn-outline-danger btn-sm d-block remove-item-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            <div class="col-md-8"></div>
                            <div class="col-md-4">
                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">Total do Pedido:</h6>
                                        <h5 class="mb-0 text-primary" id="valorTotal">R$ 0,00</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/pedidos" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-1"></i>
                            <?= isset($pedido) ? 'Atualizar' : 'Salvar' ?>
                        </button>
                    </div>
                </form>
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
        let itemIndex = <?= isset($itens) ? count($itens) : 0 ?>;

        $('#addProduct').on('click', function() {
            addNewItem();
        });

        $(document).on('click', '.remove-item-btn', function() {
            $(this).closest('.item-row').remove();
            updateTotal();
        });

        $(document).on('change', '.produto-select, .quantidade-input', function() {
            const row = $(this).closest('.item-row');
            calculateSubtotal(row);
            updateTotal();
        });

        function addNewItem() {
            const html = `
            <div class="row mb-3 item-row" data-index="${itemIndex}">
                <div class="col-md-5">
                    <label class="form-label">Produto</label>
                    <select class="form-select produto-select" name="produtos[]" required>
                        <option value="">Selecione um produto...</option>
                        <?php foreach ($produtos as $produto): ?>
                            <option value="<?= $produto['id'] ?>" data-preco="<?= $produto['preco'] ?>">
                                <?= htmlspecialchars($produto['nome']) ?> - R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Quantidade</label>
                    <input type="number" 
                           class="form-control quantidade-input" 
                           name="quantidades[]" 
                           value="1" 
                           min="1" 
                           required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Subtotal</label>
                    <input type="text" 
                           class="form-control subtotal-display" 
                           value="R$ 0,00" 
                           readonly>
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" 
                            class="btn btn-outline-danger btn-sm d-block remove-item-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;

            $('#itensContainer').append(html);
            itemIndex++;
        }

        function calculateSubtotal(row) {
            const produtoSelect = row.find('.produto-select');
            const quantidadeInput = row.find('.quantidade-input');
            const subtotalDisplay = row.find('.subtotal-display');

            const preco = parseFloat(produtoSelect.find('option:selected').data('preco')) || 0;
            const quantidade = parseInt(quantidadeInput.val()) || 0;
            const subtotal = preco * quantidade;

            subtotalDisplay.val(formatMoney(subtotal));
        }

        function updateTotal() {
            let total = 0;

            $('.item-row').each(function() {
                const row = $(this);
                const produtoSelect = row.find('.produto-select');
                const quantidadeInput = row.find('.quantidade-input');

                const preco = parseFloat(produtoSelect.find('option:selected').data('preco')) || 0;
                const quantidade = parseInt(quantidadeInput.val()) || 0;

                total += preco * quantidade;
            });

            $('#valorTotal').text(formatMoney(total));
        }

        function formatMoney(value) {
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            }).format(value);
        }

        $('.item-row').each(function() {
            calculateSubtotal($(this));
        });
        updateTotal();

        $('#pedidoForm').on('submit', function(e) {
            e.preventDefault();

            $('.form-control, .form-select').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            let isValid = true;

            if (!$('#cliente_id').val()) {
                showFieldError('#cliente_id', 'Cliente é obrigatório');
                isValid = false;
            }

            if (!$('#status').val()) {
                showFieldError('#status', 'Status é obrigatório');
                isValid = false;
            }

            const itensValidos = $('.item-row').filter(function() {
                const row = $(this);
                const produto = row.find('.produto-select').val();
                const quantidade = row.find('.quantidade-input').val();

                return produto && quantidade && quantidade > 0;
            });

            if (itensValidos.length === 0) {
                showAlert('danger', 'É necessário adicionar pelo menos um item ao pedido');
                isValid = false;
            }

            if (!isValid) {
                return;
            }

            submitForm();
        });

        function submitForm() {
            const formData = new FormData($('#pedidoForm')[0]);
            formData.append('ajax', '1');

            $.ajax({
                url: $('#pedidoForm').attr('action') || window.location.href,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#submitBtn').prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-1"></span>Salvando...'
                    );
                },
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message);

                        // redireciona apos 1.5 segundos
                        setTimeout(function() {
                            window.location.href = '/pedidos';
                        }, 1500);
                    } else {
                        if (response.errors) {
                            response.errors.forEach(function(error) {
                                showAlert('danger', error);
                            });
                        }
                    }
                },
                error: function() {
                    showAlert('danger', 'Erro interno do servidor');
                },
                complete: function() {
                    $('#submitBtn').prop('disabled', false).html(
                        '<i class="fas fa-save me-1"></i><?= isset($pedido) ? "Atualizar" : "Salvar" ?>'
                    );
                }
            });
        }

        function showFieldError(field, message) {
            $(field).addClass('is-invalid');
            $(field).siblings('.invalid-feedback').text(message);
        }

        function showAlert(type, message) {
            const alert = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

            $('.container-fluid').prepend(alert);

            $('html, body').animate({
                scrollTop: 0
            }, 300);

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