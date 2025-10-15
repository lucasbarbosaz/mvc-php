<?php

class PedidoController
{
    private Pedido $pedidoModel;
    private Cliente $clienteModel;
    private Produto $produtoModel;

    public function __construct()
    {
        $this->pedidoModel = new Pedido();
        $this->clienteModel = new Cliente();
        $this->produtoModel = new Produto();
    }

    public function index(): void
    {
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        $result = $this->pedidoModel->listar((int)$page, 10, trim($search), $status);

        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode($result);
            return;
        }

        require_once __DIR__ . '/../Views/pedidos/index.php';
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        $clientes = $this->clienteModel->listarTodos();
        $produtos = $this->produtoModel->listarAtivos();

        require_once __DIR__ . '/../Views/pedidos/form.php';
    }

    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /pedidos');
            return;
        }

        $pedido = $this->pedidoModel->buscarPorId((int)$id);
        $itens = $this->pedidoModel->buscarItensPedido((int)$id);

        if (!$pedido) {
            header('Location: /pedidos');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update((int)$id);
            return;
        }

        $clientes = $this->clienteModel->listarTodos();
        $produtos = $this->produtoModel->listarAtivos();

        require_once __DIR__ . '/../Views/pedidos/form.php';
    }

    public function show(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'ID não informado']);
            return;
        }

        $pedido = $this->pedidoModel->buscarPorId((int)$id);
        $itens = $this->pedidoModel->buscarItensPedido((int)$id);

        header('Content-Type: application/json');

        if ($pedido) {
            $pedido['itens'] = $itens;
            echo json_encode($pedido);
        } else {
            echo json_encode(['error' => 'Pedido não encontrado']);
        }
    }

    public function store(): void
    {
        $dados = [
            'cliente_id' => $_POST['cliente_id'] ?? '',
            'status' => $_POST['status'] ?? 'pendente',
            'observacoes' => $_POST['observacoes'] ?? '',
            'itens' => []
        ];

        if (isset($_POST['produtos']) && is_array($_POST['produtos'])) {
            foreach ($_POST['produtos'] as $index => $produtoId) {
                if (!empty($produtoId) && isset($_POST['quantidades'][$index]) && $_POST['quantidades'][$index] > 0) {
                    $produto = $this->produtoModel->buscarPorId((int)$produtoId);
                    if ($produto) {
                        $dados['itens'][] = [
                            'produto_id' => $produtoId,
                            'quantidade' => (int)$_POST['quantidades'][$index],
                            'preco_unitario' => $produto['preco']
                        ];
                    }
                }
            }
        }

        $errors = $this->validatePedido($dados);

        if (!empty($errors)) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => $errors]);
                return;
            }

            $_SESSION['errors'] = $errors;
            $_SESSION['old_data'] = $dados;
            header('Location: /pedidos/create');
            return;
        }

        try {
            $id = $this->pedidoModel->criar($dados);

            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Pedido criado com sucesso!', 'id' => $id]);
                return;
            }

            $_SESSION['success'] = 'Pedido criado com sucesso!';
            header('Location: /pedidos');
        } catch (Exception $e) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => ['Erro interno: ' . $e->getMessage()]]);
                return;
            }

            $_SESSION['errors'] = ['Erro interno: ' . $e->getMessage()];
            header('Location: /pedidos/create');
        }
    }

    public function update(int $id): void
    {
        $dados = [
            'cliente_id' => $_POST['cliente_id'] ?? '',
            'status' => $_POST['status'] ?? 'pendente',
            'observacoes' => $_POST['observacoes'] ?? '',
            'itens' => []
        ];

        if (isset($_POST['produtos']) && is_array($_POST['produtos'])) {
            foreach ($_POST['produtos'] as $index => $produtoId) {
                if (!empty($produtoId) && isset($_POST['quantidades'][$index]) && $_POST['quantidades'][$index] > 0) {
                    $produto = $this->produtoModel->buscarPorId((int)$produtoId);
                    if ($produto) {
                        $dados['itens'][] = [
                            'produto_id' => $produtoId,
                            'quantidade' => (int)$_POST['quantidades'][$index],
                            'preco_unitario' => $produto['preco']
                        ];
                    }
                }
            }
        }

        $errors = $this->validatePedido($dados);

        if (!empty($errors)) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => $errors]);
                return;
            }

            $_SESSION['errors'] = $errors;
            $_SESSION['old_data'] = $dados;
            header("Location: /pedidos/edit?id={$id}");
            return;
        }

        try {
            $success = $this->pedidoModel->atualizar($id, $dados);

            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => $success, 'message' => 'Pedido atualizado com sucesso!']);
                return;
            }

            $_SESSION['success'] = 'Pedido atualizado com sucesso!';
            header('Location: /pedidos');
        } catch (Exception $e) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => ['Erro interno: ' . $e->getMessage()]]);
                return;
            }

            $_SESSION['errors'] = ['Erro interno: ' . $e->getMessage()];
            header("Location: /pedidos/edit?id={$id}");
        }
    }

    public function delete(): void
    {
        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'ID não informado']);
            return;
        }

        try {
            $success = $this->pedidoModel->excluir((int)$id);

            header('Content-Type: application/json');
            echo json_encode([
                'success' => $success,
                'message' => $success ? 'Pedido excluído com sucesso!' : 'Erro ao excluir pedido'
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Erro interno: ' . $e->getMessage()]);
        }
    }

    public function updateStatus(): void
    {
        $id = $_POST['id'] ?? null;
        $status = $_POST['status'] ?? null;

        if (!$id || !$status) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Dados incompletos']);
            return;
        }

        $statusValidos = ['pendente', 'processando', 'enviado', 'entregue', 'cancelado'];

        if (!in_array($status, $statusValidos)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Status inválido']);
            return;
        }

        try {
            $success = $this->pedidoModel->atualizarStatus((int)$id, $status);

            header('Content-Type: application/json');
            echo json_encode([
                'success' => $success,
                'message' => $success ? 'Status atualizado com sucesso!' : 'Erro ao atualizar status'
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Erro interno: ' . $e->getMessage()]);
        }
    }

    private function validatePedido(array $dados): array
    {
        $errors = [];

        if (empty($dados['cliente_id'])) {
            $errors[] = 'Cliente é obrigatório';
        } else {
            $cliente = $this->clienteModel->buscarPorId((int)$dados['cliente_id']);
            if (!$cliente) {
                $errors[] = 'Cliente não encontrado';
            }
        }

        $statusValidos = ['pendente', 'processando', 'enviado', 'entregue', 'cancelado'];
        if (!in_array($dados['status'], $statusValidos)) {
            $errors[] = 'Status inválido';
        }

        if (empty($dados['itens'])) {
            $errors[] = 'É necessário adicionar pelo menos um produto ao pedido';
        }

        return $errors;
    }
}
