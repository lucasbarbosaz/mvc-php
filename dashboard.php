<?php
$title = 'Dashboard';
$activeMenu = 'dashboard';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <div class="jumbotron bg-gradient-primary text-white p-5 rounded mb-4">
            <div class="container">
                <h1 class="display-4">
                    <i class="fas fa-chart-line me-3"></i>
                    Sistema de Gerenciamento Consolidai
                </h1>
                <p class="lead">
                    Gerencie seus clientes e pedidos de forma eficiente e organizada.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card h-100 shadow-hover">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-users fa-3x text-primary"></i>
                </div>
                <h5 class="card-title">Gerenciar Clientes</h5>
                <p class="card-text text-muted">
                    Cadastre, edite e gerencie informações dos seus clientes de forma completa e organizada.
                </p>
                <a href="/clientes" class="btn btn-primary">
                    <i class="fas fa-arrow-right me-1"></i>
                    Acessar Clientes
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card h-100 shadow-hover">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-shopping-bag fa-3x text-success"></i>
                </div>
                <h5 class="card-title">Gerenciar Pedidos</h5>
                <p class="card-text text-muted">
                    Controle pedidos com múltiplos produtos, acompanhe status e gerencie todo o processo.
                </p>
                <a href="/pedidos" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i>
                    Acessar Pedidos
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle text-info me-2"></i>
                    Funcionalidades do Sistema
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">
                            <i class="fas fa-users me-2"></i>
                            Módulo de Clientes
                        </h6>
                        <ul class="list-unstyled ms-3">
                            <li><i class="fas fa-check text-success me-2"></i>CRUD completo de clientes</li>
                            <li><i class="fas fa-check text-success me-2"></i>Validação de CPF e email</li>
                            <li><i class="fas fa-check text-success me-2"></i>Busca e filtros avançados</li>
                            <li><i class="fas fa-check text-success me-2"></i>Paginação server-side</li>
                            <li><i class="fas fa-check text-success me-2"></i>Soft delete</li>
                        </ul>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-success">
                            <i class="fas fa-shopping-bag me-2"></i>
                            Módulo de Pedidos
                        </h6>
                        <ul class="list-unstyled ms-3">
                            <li><i class="fas fa-check text-success me-2"></i>Pedidos com múltiplos produtos</li>
                            <li><i class="fas fa-check text-success me-2"></i>Controle de status do pedido</li>
                            <li><i class="fas fa-check text-success me-2"></i>Cálculo automático de totais</li>
                            <li><i class="fas fa-check text-success me-2"></i>Relatórios e visualizações</li>
                            <li><i class="fas fa-check text-success me-2"></i>Interface responsiva</li>
                        </ul>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="p-3">
                            <i class="fas fa-code fa-2x text-primary mb-2"></i>
                            <h6>PHP 8</h6>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3">
                            <i class="fas fa-database fa-2x text-info mb-2"></i>
                            <h6>MySQL + PDO</h6>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3">
                            <i class="fab fa-bootstrap fa-2x text-purple mb-2"></i>
                            <h6>Bootstrap 5</h6>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3">
                            <i class="fab fa-js fa-2x text-warning mb-2"></i>
                            <h6>jQuery + AJAX</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.jumbotron {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.text-purple {
    color: #6f42c1 !important;
}
</style>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/src/Views/layouts/app.php';
?>
