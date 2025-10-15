<?php

class Pedido
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function listar(int $page = 1, int $limit = 10, string $search = '', string $status = ''): array
    {
        $offset = ($page - 1) * $limit;

        $whereClause = "WHERE p.status != 'excluido'";

        if (!empty($search)) {
            $whereClause .= " AND c.nome LIKE :search";
        }

        if (!empty($status)) {
            $whereClause .= " AND p.status = :status";
        }

        // contagem total
        $countQuery = "SELECT COUNT(*) as total 
                      FROM pedidos p 
                      INNER JOIN clientes c ON p.cliente_id = c.id 
                      {$whereClause}";
        $countStmt = $this->pdo->prepare($countQuery);

        if (!empty($search)) {
            $countStmt->bindValue(':search', "%{$search}%");
        }

        if (!empty($status)) {
            $countStmt->bindValue(':status', $status);
        }

        $countStmt->execute();
        $total = $countStmt->fetch()['total'];

        // buscar dados
        $query = "SELECT p.*, c.nome as cliente_nome
                  FROM pedidos p 
                  INNER JOIN clientes c ON p.cliente_id = c.id 
                  {$whereClause} 
                  ORDER BY p.id ASC 
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($query);

        if (!empty($search)) {
            $stmt->bindValue(':search', "%{$search}%");
        }

        if (!empty($status)) {
            $stmt->bindValue(':status', $status);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        $pedidos = $stmt->fetchAll();

        return [
            'data' => $pedidos,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'pages' => ceil($total / $limit)
        ];
    }

    public function buscarPorId(int $id): ?array
    {
        $query = "SELECT p.*, c.nome as cliente_nome, c.email as cliente_email
                  FROM pedidos p 
                  INNER JOIN clientes c ON p.cliente_id = c.id 
                  WHERE p.id = :id AND p.status != 'excluido'";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function buscarItensPedido(int $pedidoId): array
    {
        $query = "SELECT pi.*, pr.nome as produto_nome, pr.descricao as produto_descricao
                  FROM pedido_itens pi 
                  INNER JOIN produtos pr ON pi.produto_id = pr.id 
                  WHERE pi.pedido_id = :pedido_id
                  ORDER BY pr.nome";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':pedido_id', $pedidoId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function criar(array $dados): int
    {
        $this->pdo->beginTransaction();

        try {
            $query = "INSERT INTO pedidos (cliente_id, status, observacoes) 
                      VALUES (:cliente_id, :status, :observacoes)";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':cliente_id', $dados['cliente_id']);
            $stmt->bindParam(':status', $dados['status']);
            $stmt->bindParam(':observacoes', $dados['observacoes']);

            $stmt->execute();
            $pedidoId = $this->pdo->lastInsertId();

            if (!empty($dados['itens'])) {
                $valorTotal = 0;

                foreach ($dados['itens'] as $item) {
                    $queryItem = "INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preco_unitario) 
                                  VALUES (:pedido_id, :produto_id, :quantidade, :preco_unitario)";

                    $stmtItem = $this->pdo->prepare($queryItem);
                    $stmtItem->bindParam(':pedido_id', $pedidoId, PDO::PARAM_INT);
                    $stmtItem->bindParam(':produto_id', $item['produto_id'], PDO::PARAM_INT);
                    $stmtItem->bindParam(':quantidade', $item['quantidade'], PDO::PARAM_INT);
                    $stmtItem->bindParam(':preco_unitario', $item['preco_unitario']);

                    $stmtItem->execute();

                    $valorTotal += $item['quantidade'] * $item['preco_unitario'];
                }

                $queryUpdate = "UPDATE pedidos SET valor_total = :valor_total WHERE id = :id";
                $stmtUpdate = $this->pdo->prepare($queryUpdate);
                $stmtUpdate->bindParam(':valor_total', $valorTotal);
                $stmtUpdate->bindParam(':id', $pedidoId, PDO::PARAM_INT);
                $stmtUpdate->execute();
            }

            $this->pdo->commit();
            return $pedidoId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function atualizar(int $id, array $dados): bool
    {
        $this->pdo->beginTransaction();

        try {
            $query = "UPDATE pedidos SET 
                      cliente_id = :cliente_id, 
                      status = :status, 
                      observacoes = :observacoes,
                      data_alteracao = CURRENT_TIMESTAMP
                      WHERE id = :id";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':cliente_id', $dados['cliente_id']);
            $stmt->bindParam(':status', $dados['status']);
            $stmt->bindParam(':observacoes', $dados['observacoes']);

            $stmt->execute();

            $queryDelete = "DELETE FROM pedido_itens WHERE pedido_id = :pedido_id";
            $stmtDelete = $this->pdo->prepare($queryDelete);
            $stmtDelete->bindParam(':pedido_id', $id, PDO::PARAM_INT);
            $stmtDelete->execute();

            if (!empty($dados['itens'])) {
                $valorTotal = 0;

                foreach ($dados['itens'] as $item) {
                    $queryItem = "INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preco_unitario) 
                                  VALUES (:pedido_id, :produto_id, :quantidade, :preco_unitario)";

                    $stmtItem = $this->pdo->prepare($queryItem);
                    $stmtItem->bindParam(':pedido_id', $id, PDO::PARAM_INT);
                    $stmtItem->bindParam(':produto_id', $item['produto_id'], PDO::PARAM_INT);
                    $stmtItem->bindParam(':quantidade', $item['quantidade'], PDO::PARAM_INT);
                    $stmtItem->bindParam(':preco_unitario', $item['preco_unitario']);

                    $stmtItem->execute();

                    $valorTotal += $item['quantidade'] * $item['preco_unitario'];
                }

                $queryUpdate = "UPDATE pedidos SET valor_total = :valor_total WHERE id = :id";
                $stmtUpdate = $this->pdo->prepare($queryUpdate);
                $stmtUpdate->bindParam(':valor_total', $valorTotal);
                $stmtUpdate->bindParam(':id', $id, PDO::PARAM_INT);
                $stmtUpdate->execute();
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function excluir(int $id): bool
    {
        $query = "UPDATE pedidos SET status = 'excluido', data_alteracao = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function atualizarStatus(int $id, string $status): bool
    {
        $query = "UPDATE pedidos SET status = :status, data_alteracao = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }
}
