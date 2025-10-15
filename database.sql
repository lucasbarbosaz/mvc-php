-- ============================================================
-- Tabela: clientes
-- ============================================================
CREATE TABLE IF NOT EXISTS `clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefone` varchar(15) DEFAULT NULL,
  `endereco` text DEFAULT NULL,
  `status` enum('ativo','inativo','excluido') DEFAULT 'ativo',
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_alteracao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `cpf` (`cpf`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `clientes` (`id`, `nome`, `cpf`, `email`, `telefone`, `endereco`, `status`, `data_criacao`, `data_alteracao`) VALUES
	(1, 'Flávio Lucas', '123.456.789-01', 'flaviodev@email.com', '(82) 99999-9999', 'Rua Maria Joana, 169', 'ativo', '2025-10-12 02:29:38', '2025-10-12 03:20:43'),
	(2, 'Maria Santos', '987.654.321-02', 'maria@email.com', '(11) 88888-8888', 'Rua B, 456, São Paulo, SP', 'ativo', '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(3, 'Pedro Oliveira', '456.789.123-03', 'pedro@email.com', '(11) 77777-7777', 'Rua C, 789, São Paulo, SP', 'ativo', '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(4, 'Abigailson Junior', '000.000.000-00', 'abigailson@gmail.com', '(82) 99999-9999', 'teste', 'ativo', '2025-10-12 03:20:26', '2025-10-12 03:20:26'),
	(5, 'Eddy', '111.111.111-11', 'Eddy@dog.com', '(82) 98825-8258', '', 'ativo', '2025-10-12 03:58:16', '2025-10-12 03:58:16');

-- ============================================================
-- Tabela: produtos
-- ============================================================
CREATE TABLE IF NOT EXISTS `produtos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `estoque` int(11) DEFAULT 0,
  `status` enum('ativo','inativo','excluido') DEFAULT 'ativo',
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_alteracao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `estoque`, `status`, `data_criacao`, `data_alteracao`) VALUES
	(1, 'Notebook Dell', 'Notebook Dell Inspiron 15', 2500.00, 10, 'ativo', '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(2, 'Mouse Logitech', 'Mouse sem fio Logitech MX Master', 299.99, 25, 'ativo', '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(3, 'Teclado Mecânico', 'Teclado mecânico RGB', 450.00, 15, 'ativo', '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(4, 'Monitor 24"', 'Monitor LED 24 polegadas Full HD', 800.00, 8, 'ativo', '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(5, 'SSD 500GB', 'SSD NVMe 500GB Samsung', 350.00, 20, 'ativo', '2025-10-12 02:29:38', '2025-10-12 02:29:38');

-- ============================================================
-- Tabela: pedidos
-- ============================================================
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `valor_total` decimal(10,2) DEFAULT 0.00,
  `status` enum('pendente','processando','enviado','entregue','cancelado','excluido') DEFAULT 'pendente',
  `observacoes` text DEFAULT NULL,
  `data_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_alteracao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_cliente_id` (`cliente_id`),
  CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pedidos` (`id`, `cliente_id`, `valor_total`, `status`, `observacoes`, `data_pedido`, `data_alteracao`) VALUES
	(1, 1, 3249.99, 'processando', NULL, '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(2, 2, 1150.00, 'entregue', NULL, '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(3, 3, 299.99, 'pendente', NULL, '2025-10-12 02:29:38', '2025-10-12 02:29:38'),
	(4, 1, 800.00, 'excluido', 'teste 2', '2025-10-12 02:48:47', '2025-10-12 02:50:19'),
	(5, 4, 20000.00, 'processando', 'teste', '2025-10-12 03:35:29', '2025-10-12 03:42:18'),
	(6, 5, 4050.00, 'pendente', '', '2025-10-12 03:59:10', '2025-10-12 05:03:37');

-- ============================================================
-- Tabela: pedido_itens
-- ============================================================
CREATE TABLE IF NOT EXISTS `pedido_itens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pedido_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `preco_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) GENERATED ALWAYS AS (`quantidade` * `preco_unitario`) STORED,
  PRIMARY KEY (`id`),
  KEY `idx_pedido_id` (`pedido_id`),
  KEY `idx_produto_id` (`produto_id`),
  CONSTRAINT `pedido_itens_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pedido_itens_ibfk_2` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pedido_itens` (`id`, `pedido_id`, `produto_id`, `quantidade`, `preco_unitario`) VALUES
	(1, 1, 1, 1, 2500.00),
	(2, 1, 3, 1, 450.00),
	(3, 1, 2, 1, 299.99),
	(4, 2, 4, 1, 800.00),
	(5, 2, 5, 1, 350.00),
	(6, 3, 2, 1, 299.99),
	(8, 4, 4, 1, 800.00),
	(12, 5, 1, 8, 2500.00),
	(15, 6, 3, 9, 450.00);
