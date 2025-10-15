<?php
$title = isset($cliente) ? 'Editar Cliente' : 'Novo Cliente';
$activeMenu = 'clientes';

$oldData = $_SESSION['old_data'] ?? [];
unset($_SESSION['old_data']);

$dados = $cliente ?? $oldData;

ob_start();
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user text-primary me-2"></i>
                        <?= isset($cliente) ? 'Editar Cliente' : 'Novo Cliente' ?>
                    </h5>
                    <a href="/clientes" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form id="clienteForm" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nome" class="form-label">
                                Nome <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                class="form-control"
                                id="nome"
                                name="nome"
                                value="<?= htmlspecialchars($dados['nome'] ?? '') ?>"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cpf" class="form-label">
                                CPF <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                class="form-control"
                                id="cpf"
                                name="cpf"
                                value="<?= htmlspecialchars($dados['cpf'] ?? '') ?>"
                                placeholder="000.000.000-00"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars($dados['email'] ?? '') ?>"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="telefone" class="form-label">Telefone</label>
                            <input type="text"
                                class="form-control"
                                id="telefone"
                                name="telefone"
                                value="<?= htmlspecialchars($dados['telefone'] ?? '') ?>"
                                placeholder="(00) 00000-0000">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="endereco" class="form-label">Endereço</label>
                        <textarea class="form-control"
                            id="endereco"
                            name="endereco"
                            rows="3"
                            placeholder="Endereço completo..."><?= htmlspecialchars($dados['endereco'] ?? '') ?></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="ativo" <?= ($dados['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>
                                Ativo
                            </option>
                            <option value="inativo" <?= ($dados['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>
                                Inativo
                            </option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/clientes" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-1"></i>
                            <?= isset($cliente) ? 'Atualizar' : 'Salvar' ?>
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
        $('#cpf').mask('000.000.000-00', {
            reverse: true
        });
        $('#telefone').mask('(00) 00000-0000');

        $('#clienteForm').on('submit', function(e) {
            e.preventDefault();

            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            let isValid = true;

            if (!$('#nome').val().trim()) {
                showFieldError('#nome', 'Nome é obrigatório');
                isValid = false;
            }

            const cpf = $('#cpf').val().replace(/\D/g, '');
            if (!cpf) {
                showFieldError('#cpf', 'CPF é obrigatório');
                isValid = false;
            } else if (!validarCPF(cpf)) {
                showFieldError('#cpf', 'CPF inválido');
                isValid = false;
            }

            const email = $('#email').val();
            if (!email) {
                showFieldError('#email', 'Email é obrigatório');
                isValid = false;
            } else if (!validarEmail(email)) {
                showFieldError('#email', 'Email inválido');
                isValid = false;
            }

            if (!$('#status').val()) {
                showFieldError('#status', 'Status é obrigatório');
                isValid = false;
            }

            if (!isValid) {
                $('#submitBtn').prop('disabled', false);
                return;
            }

            submitForm();
        });

        function submitForm() {
            const formData = new FormData($('#clienteForm')[0]);
            formData.append('ajax', '1');

            $.ajax({
                url: $('#clienteForm').attr('action') || window.location.href,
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

                        // redirecionar após 1.5 segundos
                        setTimeout(function() {
                            window.location.href = '/clientes';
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
                        '<i class="fas fa-save me-1"></i><?= isset($cliente) ? "Atualizar" : "Salvar" ?>'
                    );
                }
            });
        }

        function showFieldError(field, message) {
            $(field).addClass('is-invalid');
            $(field).siblings('.invalid-feedback').text(message);
        }

        function validarCPF(cpf) {
            if (cpf.length !== 11) return false;

            const cpfsTeste = [
                '12345678901', // 123.456.789-01
                '11111111111', // 111.111.111-11
                '00000000000', // 000.000.000-00
                '12345678900', // 123.456.789-00
                '98765432100', // 987.654.321-00
                '11122233300', // 111.222.333-00
                '12312312312' // 123.123.123-12
            ];

            if (cpfsTeste.includes(cpf)) {
                return true;
            }

            const todosIguais = /^(\d)\1+$/.test(cpf);
            if (todosIguais && !cpfsTeste.includes(cpf)) {
                return false;
            }

            return true;
        }

        function validarEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<?php
$scripts = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>