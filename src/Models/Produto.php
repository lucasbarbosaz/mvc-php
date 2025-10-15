<?php

class Produto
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
            $whereClause .= " AND (nome LIKE :search OR descricao LIKE :search)";
        }

        // contagem total
        $countQuery = "SELECT COUNT(*) as total FROM produtos {$whereClause}";
        $countStmt = $this->pdo->prepare($countQuery);

        if (!empty($search)) {
            $countStmt->bindValue(':search', "%{$search}%");
        }

        $countStmt->execute();
        $total = $countStmt->fetch()['total'];

        // buscar dados
        $query = "SELECT * FROM produtos {$whereClause} ORDER BY nome ASC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($query);

        if (!empty($search)) {
            $stmt->bindValue(':search', "%{$search}%");
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        $produtos = $stmt->fetchAll();

        return [
            'data' => $produtos,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'pages' => ceil($total / $limit)
        ];
    }

    public function buscarPorId(int $id): ?array
    {
        $query = "SELECT * FROM produtos WHERE id = :id AND status != 'excluido'";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function listarAtivos(): array
    {
        $query = "SELECT id, nome, preco, estoque FROM produtos WHERE status = 'ativo' ORDER BY nome ASC";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function criar(array $dados): int
    {
        $query = "INSERT INTO produtos (nome, descricao, preco, estoque, status) 
                  VALUES (:nome, :descricao, :preco, :estoque, :status)";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':descricao', $dados['descricao']);
        $stmt->bindParam(':preco', $dados['preco']);
        $stmt->bindParam(':estoque', $dados['estoque']);
        $stmt->bindParam(':status', $dados['status']);

        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, array $dados): bool
    {
        $query = "UPDATE produtos SET 
                  nome = :nome, 
                  descricao = :descricao, 
                  preco = :preco, 
                  estoque = :estoque, 
                  status = :status,
                  data_alteracao = CURRENT_TIMESTAMP
                  WHERE id = :id";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':descricao', $dados['descricao']);
        $stmt->bindParam(':preco', $dados['preco']);
        $stmt->bindParam(':estoque', $dados['estoque']);
        $stmt->bindParam(':status', $dados['status']);

        return $stmt->execute();
    }

    public function excluir(int $id): bool
    {
        $query = "UPDATE produtos SET status = 'excluido', data_alteracao = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function atualizarEstoque(int $id, int $quantidade): bool
    {
        $query = "UPDATE produtos SET estoque = estoque - :quantidade WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':quantidade', $quantidade, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
