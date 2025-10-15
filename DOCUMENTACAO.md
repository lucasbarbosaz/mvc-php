# 📚 Documentação Técnica - Desafio Técnico Consolidai

## 🏗️ Arquitetura do Sistema

### Padrão MVC Implementado

O sistema segue rigorosamente o padrão **Model-View-Controller**:

#### **Models**
- **Cliente.php** - Gerencia operações CRUD de clientes
- **Pedido.php** - Gerencia pedidos e relacionamentos
- **Produto.php** - Gerencia produtos do sistema

#### **Views**
- **layouts/app.php** - Template base com Bootstrap
- **clientes/** - Views específicas de clientes
- **pedidos/** - Views específicas de pedidos

#### **Controllers**
- **ClienteController.php** - Lógica de negócio de clientes
- **PedidoController.php** - Lógica de negócio de pedidos

### 🗄️ Estrutura do Banco de Dados

```sql
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefone VARCHAR(15),
    endereco TEXT,
    status ENUM('ativo', 'inativo', 'excluido') DEFAULT 'ativo',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_alteracao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT DEFAULT 0,
    status ENUM('ativo', 'inativo', 'excluido') DEFAULT 'ativo'
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    valor_total DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('pendente', 'processando', 'enviado', 'entregue', 'cancelado', 'excluido') DEFAULT 'pendente',
    observacoes TEXT,
    data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
);

CREATE TABLE pedido_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    preco_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) AS (quantidade * preco_unitario) STORED,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
);
```

## 🔐 Segurança Implementada

### Prevenção de SQL Injection filtrando pesquisa
```php
$stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
```

### Validação de Dados (Server-side)
```php
private function validateCliente(array $dados): array {
    $errors = [];
    
    if (empty($dados['nome'])) {
        $errors[] = 'Nome é obrigatório';
    }
    
    if (!$this->validarCpf($dados['cpf'])) {
        $errors[] = 'CPF inválido';
    }
    
    return $errors;
}
```

### Headers de Segurança (.htaccess)
```apache
Header always set X-Frame-Options DENY
Header always set X-Content-Type-Options nosniff
Header always set X-XSS-Protection "1; mode=block"
```

## 🔄 Fluxo de Requisições

### 1. Roteamento (index.php)
```php
switch ($path) {
    case '/clientes':
        $controller = new ClienteController();
        $controller->index();
        break;
        
    case '/clientes/create':
        $controller = new ClienteController();
        $controller->create();
        break;
}
```

### 2. Controller
```php
public function index(): void {
    $page = $_GET['page'] ?? 1;
    $search = $_GET['search'] ?? '';
    
    $result = $this->clienteModel->listar((int)$page, 10, $search);
    
    if (isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode($result);
        return;
    }
    
    require_once __DIR__ . '/../Views/clientes/index.php';
}
```

### 3. Model Data Access
```php
public function listar(int $page = 1, int $limit = 10, string $search = ''): array {
    $offset = ($page - 1) * $limit;
    
    $whereClause = "WHERE status != 'excluido'";
    $params = [];
    
    if (!empty($search)) {
        $whereClause .= " AND (nome LIKE :search OR email LIKE :search OR cpf LIKE :search)";
        $params[':search'] = "%{$search}%";
    }

}
```

## 📱 Frontend e UX

### AJAX com jQuery
```javascript
function loadClientes() {
    $.ajax({
        url: '/clientes',
        method: 'GET',
        data: {
            ajax: true,
            page: currentPage,
            search: currentSearch
        },
        success: function(response) {
            renderTable(response.data);
            renderPagination(response);
        }
    });
}
```

### Paginação Server-Side
```javascript
function renderPagination(response) {
    let html = '';
    
    for (let i = startPage; i <= endPage; i++) {
        html += `
            <li class="page-item ${i === response.page ? 'active' : ''}">
                <a class="page-link" href="#" data-page="${i}">${i}</a>
            </li>
        `;
    }
    
    $('#pagination ul').html(html);
}
```

### Validações Client-Side
```javascript
function validarCPF(cpf) {
    cpf = cpf.replace(/[^\d]/g, '');
    if (cpf.length !== 11) return false;
    if (/^(\d)\1{10}$/.test(cpf)) return false;
    
    
    return true;
}
```

## 🚀 Otimizações Implementadas

### 1. **Índices de Banco de Dados**
```sql
INDEX idx_status (status),
INDEX idx_nome (nome),
INDEX idx_cpf (cpf),
INDEX idx_email (email),
INDEX idx_cliente_id (cliente_id)
```

### 2. **Cache de Assets**
```apache
# Cache de 1 ano para arquivos estáticos
ExpiresByType text/css "access plus 1 year"
ExpiresByType application/javascript "access plus 1 year"
```

### 3. **Compressão GZIP**
```apache
# Compressão automática
AddOutputFilterByType DEFLATE text/css
AddOutputFilterByType DEFLATE application/javascript
```

### 4. **Loading States**
```javascript
beforeSend: function() {
    $('#submitBtn').prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm me-1"></span>Salvando...'
    );
}
```

## 🔧 Boas Práticas Aplicadas

### Código Limpo
- Nomes descritivos de variáveis e funções
- Comentários explicativos onde necessário
- Indentação e formatação consistentes

### Tratamento de Erros
```php
set_exception_handler(function($exception) {
    error_log("Exceção: " . $exception->getMessage());
    handleError("Erro interno do servidor");
});
```

### Responsabilidade Única
- Cada classe tem uma responsabilidade específica
- Métodos pequenos e focados
- Separação clara entre lógica de negócio e apresentação

### DRY (Don't Repeat Yourself)
- Funções utilitárias reutilizáveis
- Templates base para evitar duplicação
- Configurações centralizadas

## 📊 Performance

### Métricas Implementadas
- ⚡ Paginação server-side (carrega apenas registros necessários)
- 🗜️ Compressão GZIP (reduz tamanho de arquivos em ~70%)
- 💾 Cache de assets (reduz requisições ao servidor)
- 🔍 Índices de banco (acelera consultas)

### Escalabilidade
- Arquitetura modular facilita expansão
- Banco normalizado suporta grandes volumes
- AJAX reduz carga no servidor
- Soft delete mantém integridade referencial


**Desenvolvido com ❤️ por Flávio Lucas.**
