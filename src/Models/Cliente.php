<?php

class Cliente
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function listar(int $page = 1, int $limit = 10, string $search = ''): array
    {
        $offset = ($page - 1) * $limit;

        $whereClause = "WHERE status != 'excluido'";

        if (!empty($search)) {
            $whereClause .= " AND (nome LIKE :search_nome OR email LIKE :search_email OR cpf LIKE :search_cpf)";
        }

        try {
            // contagem total
            $countQuery = "SELECT COUNT(*) as total FROM clientes {$whereClause}";
            $countStmt = $this->pdo->prepare($countQuery);

            if (!empty($search)) {
                $searchTerm = "%{$search}%";
                $countStmt->bindValue(':search_nome', $searchTerm, PDO::PARAM_STR);
                $countStmt->bindValue(':search_email', $searchTerm, PDO::PARAM_STR);
                $countStmt->bindValue(':search_cpf', $searchTerm, PDO::PARAM_STR);
            }

            $countStmt->execute();
            $total = $countStmt->fetch()['total'];

            // buscar dados
            $query = "SELECT * FROM clientes {$whereClause} ORDER BY id ASC LIMIT :limit OFFSET :offset";
            $stmt = $this->pdo->prepare($query);

            if (!empty($search)) {
                $searchTerm = "%{$search}%";
                $stmt->bindValue(':search_nome', $searchTerm, PDO::PARAM_STR);
                $stmt->bindValue(':search_email', $searchTerm, PDO::PARAM_STR);
                $stmt->bindValue(':search_cpf', $searchTerm, PDO::PARAM_STR);
            }

            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

            $stmt->execute();
            $clientes = $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Erro no método listar de Cliente: " . $e->getMessage());
            throw $e;
        }

        return [
            'data' => $clientes,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'pages' => ceil($total / $limit)
        ];
    }

    public function buscarPorId(int $id): ?array
    {
        $query = "SELECT * FROM clientes WHERE id = :id AND status != 'excluido'";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function criar(array $dados): int
    {
        $query = "INSERT INTO clientes (nome, cpf, email, telefone, endereco, status) 
                  VALUES (:nome, :cpf, :email, :telefone, :endereco, :status)";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':cpf', $dados['cpf']);
        $stmt->bindParam(':email', $dados['email']);
        $stmt->bindParam(':telefone', $dados['telefone']);
        $stmt->bindParam(':endereco', $dados['endereco']);
        $stmt->bindParam(':status', $dados['status']);

        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, array $dados): bool
    {
        $query = "UPDATE clientes SET 
                  nome = :nome, 
                  cpf = :cpf, 
                  email = :email, 
                  telefone = :telefone, 
                  endereco = :endereco, 
                  status = :status,
                  data_alteracao = CURRENT_TIMESTAMP
                  WHERE id = :id";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':cpf', $dados['cpf']);
        $stmt->bindParam(':email', $dados['email']);
        $stmt->bindParam(':telefone', $dados['telefone']);
        $stmt->bindParam(':endereco', $dados['endereco']);
        $stmt->bindParam(':status', $dados['status']);

        return $stmt->execute();
    }

    public function excluir(int $id): bool
    {
        $query = "UPDATE clientes SET status = 'excluido', data_alteracao = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function verificarCpfExiste(string $cpf, ?int $excludeId = null): bool
    {
        $query = "SELECT id FROM clientes WHERE cpf = :cpf AND status != 'excluido'";

        if ($excludeId !== null) {
            $query .= " AND id != :exclude_id";
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':cpf', $cpf);

        if ($excludeId !== null) {
            $stmt->bindParam(':exclude_id', $excludeId, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function verificarEmailExiste(string $email, ?int $excludeId = null): bool
    {
        $query = "SELECT id FROM clientes WHERE email = :email AND status != 'excluido'";

        if ($excludeId !== null) {
            $query .= " AND id != :exclude_id";
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':email', $email);

        if ($excludeId !== null) {
            $stmt->bindParam(':exclude_id', $excludeId, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function listarTodos(): array
    {
        $query = "SELECT id, nome FROM clientes WHERE status = 'ativo' ORDER BY nome ASC";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
