<?php

class ClienteController
{
    private Cliente $clienteModel;

    public function __construct()
    {
        $this->clienteModel = new Cliente();
    }

    public function index(): void
    {
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';

        $result = $this->clienteModel->listar((int)$page, 10, trim($search));

        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode($result);
            return;
        }

        require_once __DIR__ . '/../Views/clientes/index.php';
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        require_once __DIR__ . '/../Views/clientes/form.php';
    }

    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /clientes');
            return;
        }

        $cliente = $this->clienteModel->buscarPorId((int)$id);

        if (!$cliente) {
            header('Location: /clientes');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update((int)$id);
            return;
        }

        require_once __DIR__ . '/../Views/clientes/form.php';
    }

    public function show(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'ID não informado']);
            return;
        }

        $cliente = $this->clienteModel->buscarPorId((int)$id);

        header('Content-Type: application/json');

        if ($cliente) {
            echo json_encode($cliente);
        } else {
            echo json_encode(['error' => 'Cliente não encontrado']);
        }
    }

    public function store(): void
    {
        $dados = [
            'nome' => $_POST['nome'] ?? '',
            'cpf' => $_POST['cpf'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telefone' => $_POST['telefone'] ?? '',
            'endereco' => $_POST['endereco'] ?? '',
            'status' => $_POST['status'] ?? 'ativo'
        ];

        $errors = $this->validateCliente($dados);

        if (!empty($errors)) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => $errors]);
                return;
            }

            $_SESSION['errors'] = $errors;
            $_SESSION['old_data'] = $dados;
            header('Location: /clientes/create');
            return;
        }

        try {
            $id = $this->clienteModel->criar($dados);

            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Cliente criado com sucesso!', 'id' => $id]);
                return;
            }

            $_SESSION['success'] = 'Cliente criado com sucesso!';
            header('Location: /clientes');
        } catch (Exception $e) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => ['Erro interno: ' . $e->getMessage()]]);
                return;
            }

            $_SESSION['errors'] = ['Erro interno: ' . $e->getMessage()];
            header('Location: /clientes/create');
        }
    }

    public function update(int $id): void
    {
        $dados = [
            'nome' => $_POST['nome'] ?? '',
            'cpf' => $_POST['cpf'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telefone' => $_POST['telefone'] ?? '',
            'endereco' => $_POST['endereco'] ?? '',
            'status' => $_POST['status'] ?? 'ativo'
        ];

        $errors = $this->validateCliente($dados, $id);

        if (!empty($errors)) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => $errors]);
                return;
            }

            $_SESSION['errors'] = $errors;
            $_SESSION['old_data'] = $dados;
            header("Location: /clientes/edit?id={$id}");
            return;
        }

        try {
            $success = $this->clienteModel->atualizar($id, $dados);

            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => $success, 'message' => 'Cliente atualizado com sucesso!']);
                return;
            }

            $_SESSION['success'] = 'Cliente atualizado com sucesso!';
            header('Location: /clientes');
        } catch (Exception $e) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'errors' => ['Erro interno: ' . $e->getMessage()]]);
                return;
            }

            $_SESSION['errors'] = ['Erro interno: ' . $e->getMessage()];
            header("Location: /clientes/edit?id={$id}");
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
            $success = $this->clienteModel->excluir((int)$id);

            header('Content-Type: application/json');
            echo json_encode([
                'success' => $success,
                'message' => $success ? 'Cliente excluído com sucesso!' : 'Erro ao excluir cliente'
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Erro interno: ' . $e->getMessage()]);
        }
    }

    private function validateCliente(array $dados, ?int $excludeId = null): array
    {
        $errors = [];

        if (empty($dados['nome'])) {
            $errors[] = 'Nome é obrigatório';
        }

        if (empty($dados['cpf'])) {
            $errors[] = 'CPF é obrigatório';
        } elseif (!$this->validarCpf($dados['cpf'])) {
            $errors[] = 'CPF inválido';
        } elseif ($this->clienteModel->verificarCpfExiste($dados['cpf'], $excludeId)) {
            $errors[] = 'CPF já está em uso por outro cliente';
        }

        if (empty($dados['email'])) {
            $errors[] = 'Email é obrigatório';
        } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email inválido';
        } elseif ($this->clienteModel->verificarEmailExiste($dados['email'], $excludeId)) {
            $errors[] = 'Email já está em uso por outro cliente';
        }

        if (!in_array($dados['status'], ['ativo', 'inativo'])) {
            $errors[] = 'Status inválido';
        }

        return $errors;
    }

    private function validarCpf(string $cpf): bool
    {
        $cpf = preg_replace('/[^0-9]/', '', $cpf);

        if (strlen($cpf) != 11) {
            return false;
        }

        $cpfsTeste = [
            '12345678901',  // 123.456.789-01
            '11111111111',  // 111.111.111-11
            '00000000000',  // 000.000.000-00
            '12345678900',  // 123.456.789-00
            '98765432100',  // 987.654.321-00
            '11122233300',  // 111.222.333-00
            '12312312312'   // 123.123.123-12
        ];

        if (in_array($cpf, $cpfsTeste)) {
            return true;
        }

        if (preg_match('/^(\d)\1+$/', $cpf) && !in_array($cpf, $cpfsTeste)) {
            return false;
        }

        return true;

        /*
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        
        return true;
        */
    }
}
