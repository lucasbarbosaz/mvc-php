
$(document).ready(function () {

    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        error: function (xhr, status, error) {
            console.error('Erro AJAX:', status, error);
            showAlert('danger', 'Erro de comunicação com o servidor');
        }
    });

    $('.alert').each(function () {
        const alert = $(this);
        setTimeout(function () {
            alert.fadeOut('slow', function () {
                alert.remove();
            });
        }, 5000);
    });

    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    $('form').on('submit', function () {
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();

        submitBtn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Processando...'
        );

        setTimeout(function () {
            submitBtn.prop('disabled', false).html(originalText);
        }, 30000);
    });

});

window.Consolidai = {

    showAlert: function (type, message, duration = 5000) {
        const iconMap = {
            'success': 'check-circle',
            'danger': 'exclamation-triangle',
            'warning': 'exclamation-triangle',
            'info': 'info-circle'
        };

        const icon = iconMap[type] || 'info-circle';

        const alert = $(`
            <div class="alert alert-${type} alert-dismissible fade show slide-up" role="alert">
                <i class="fas fa-${icon} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        $(`.alert-${type}`).remove();

        $('.container-fluid').prepend(alert);

        if (duration > 0) {
            setTimeout(function () {
                alert.fadeOut('slow', function () {
                    alert.remove();
                });
            }, duration);
        }

        $('html, body').animate({ scrollTop: 0 }, 300);
    },

    formatMoney: function (value) {
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);
    },

    formatDate: function (dateString, options = {}) {
        const defaultOptions = {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        };

        const formatOptions = { ...defaultOptions, ...options };

        return new Date(dateString).toLocaleDateString('pt-BR', formatOptions);
    },


    formatDateTime: function (dateString) {
        return new Date(dateString).toLocaleString('pt-BR', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit'
        });
    },

    validateCPF: function (cpf) {
        cpf = cpf.replace(/[^\d]/g, '');

        if (cpf.length !== 11) return false;
        if (/^(\d)\1{10}$/.test(cpf)) return false;

        let sum = 0;
        for (let i = 0; i < 9; i++) {
            sum += parseInt(cpf.charAt(i)) * (10 - i);
        }

        let remainder = 11 - (sum % 11);
        if (remainder === 10 || remainder === 11) remainder = 0;
        if (remainder !== parseInt(cpf.charAt(9))) return false;

        sum = 0;
        for (let i = 0; i < 10; i++) {
            sum += parseInt(cpf.charAt(i)) * (11 - i);
        }

        remainder = 11 - (sum % 11);
        if (remainder === 10 || remainder === 11) remainder = 0;
        if (remainder !== parseInt(cpf.charAt(10))) return false;

        return true;
    },

    validateEmail: function (email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },

    debounce: function (func, delay) {
        let timeoutId;
        return function (...args) {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => func.apply(this, args), delay);
        };
    },

    confirm: function (message, callback) {
        if (confirm(message)) {
            callback();
        }
    },

    showLoading: function (message = 'Processando...') {
        $('#loadingModal .modal-body p').text(message);
        $('#loadingModal').modal('show');
    },

    hideLoading: function () {
        $('#loadingModal').modal('hide');
    },

    clearForm: function (formSelector) {
        $(formSelector)[0].reset();
        $(formSelector).find('.is-invalid').removeClass('is-invalid');
        $(formSelector).find('.invalid-feedback').text('');
    },

    showFieldError: function (fieldSelector, message) {
        $(fieldSelector).addClass('is-invalid');
        $(fieldSelector).siblings('.invalid-feedback').text(message);
    },

    clearFieldErrors: function (formSelector = null) {
        const selector = formSelector ? `${formSelector} ` : '';
        $(selector + '.form-control, ' + selector + '.form-select').removeClass('is-invalid');
        $(selector + '.invalid-feedback').text('');
    },

    phoneMask: function (selector) {
        $(selector).mask('(00) 00000-0000');
    },

    cpfMask: function (selector) {
        $(selector).mask('000.000.000-00', { reverse: true });
    },

    cnpjMask: function (selector) {
        $(selector).mask('00.000.000/0000-00', { reverse: true });
    },

    cepMask: function (selector) {
        $(selector).mask('00000-000');
    },

    moneyMask: function (selector) {
        $(selector).mask('#.##0,00', {
            reverse: true,
            translation: {
                '#': { pattern: /[0-9]/ }
            }
        });
    }
};

window.showAlert = Consolidai.showAlert;
window.formatMoney = Consolidai.formatMoney;
window.formatDate = Consolidai.formatDate;
window.validateCPF = Consolidai.validateCPF;
window.validateEmail = Consolidai.validateEmail;

$(document).ready(function () {

    $(document).on('click', '[data-confirm]', function (e) {
        e.preventDefault();
        const message = $(this).data('confirm') || 'Tem certeza que deseja continuar?';
        const href = $(this).attr('href');

        if (confirm(message) && href) {
            window.location.href = href;
        }
    });

    $('form').each(function () {
        $(this).find('input, select, textarea').filter(':visible:first').focus();
    });

    $('.mask-phone').each(function () { Consolidai.phoneMask(this); });
    $('.mask-cpf').each(function () { Consolidai.cpfMask(this); });
    $('.mask-cnpj').each(function () { Consolidai.cnpjMask(this); });
    $('.mask-cep').each(function () { Consolidai.cepMask(this); });
    $('.mask-money').each(function () { Consolidai.moneyMask(this); });

});


window.addEventListener('error', function (e) {
    console.error('Erro JavaScript:', e.error);
});


window.addEventListener('unhandledrejection', function (e) {
    console.error('Promise rejeitada:', e.reason);
});
