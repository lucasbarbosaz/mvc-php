# 🧩 Desafio Técnico — Desenvolvedor PHP 
Pra realização desse teste o candidato deverá realizar um fork do repositório, realizar o teste inserindo os arquivos dentro do mesmo repositório e ao finalizar todo o teste deverá realizar um Pull Request para o repositório original

## 🚀 Sistema Implementado

### 🛠️ Tecnologias Utilizadas
- **PHP 8** - Backend com orientação a objetos
- **MySQL** - Banco de dados com PDO
- **Bootstrap 5** - Framework CSS responsivo  
- **jQuery** - JavaScript e AJAX
- **Font Awesome** - Ícones
- **Arquitetura MVC** - Organização em camadas

### Configuração
### 1. Configure o Banco de Dados
```bash
# Crie o banco
mysql -u root -p
CREATE DATABASE desafio_consolidai;

# Execute o script
mysql -u root -p desafio_consolidai < database.sql
```

### 2. Configure a Conexão
Edite `config/database.php` com suas credenciais.

### 3. Inicie o Servidor
```bash
php -S localhost:8000

```

### 4. Acesse o Sistema
- **URL:** http://localhost:8000
- **Dashboard:** Página inicial com links para módulos
- **Clientes:** http://localhost:8000/clientes
- **Pedidos:** http://localhost:8000/pedidos

## Funcionalidades Testadas

### Módulo de Clientes
- Listagem com paginação AJAX
- Busca por nome, email ou CPF
- CRUD completo (Create, Read, Update, Delete)
- Validação de CPF e email
- Soft delete (exclusão lógica)
- Interface responsiva

### Módulo de Pedidos
- Pedidos com múltiplos produtos
- Cálculo automático de totais
- Filtros por cliente e status
- Controle de status do pedido
- Visualização detalhada
- CRUD completo

### Tecnologias Implementadas
- **PHP 8** - Orientação a objetos
- **MySQL** - Banco normalizado com relacionamentos
- **PDO** - Prepared statements (segurança)
- **MVC** - Arquitetura organizada
- **Bootstrap 5** - UI responsiva moderna
- **jQuery/AJAX** - Interações sem reload
- **Autoload** - Carregamento automático de classes

## Dados de Exemplo

O sistema já vem com dados pré-inseridos:
- **5 clientes** de teste
- **5 produtos** variados
- **6 pedidos** com itens
- Relacionamentos funcionais

## Segurança

- ✅ SQL Injection protegido (Prepared Statements)
- ✅ XSS protegido (htmlspecialchars)
- ✅ Validação server-side completa
- ✅ Headers de segurança (.htaccess)
- ✅ Soft delete (integridade referencial)

## Estrutura Final

```
desafio_tecnico_consolidai/
├── index.php
├── dashboard.php
├── database.sql
├── config/database.php    
├── src/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/ 
│   └── Database/
└── public/
```

## Requisitos Atendidos

- ✅ CRUD completo de clientes e pedidos
- ✅ Paginação server-side
- ✅ Relacionamento pedidos x produtos (N:N)
- ✅ AJAX com jQuery
- ✅ Bootstrap responsivo
- ✅ Arquitetura MVC
- ✅ Segurança implementada
- ✅ Documentação completa


## 📋 Descrição

Este desafio tem como objetivo avaliar sua capacidade de desenvolver uma aplicação web completa utilizando apenas **PHP (sem frameworks)**, **MySQL**, **Bootstrap**, **jQuery** e **JavaScript**.

Você deverá construir um **sistema de gerenciamento de Clientes e Pedidos** com **operações CRUD completas**, **paginação server-side** e **relacionamento de pedidos com múltiplos produtos**, aplicando boas práticas de código, separação em camadas (MVC), organização e clareza.

---

## 🏗️ O que você irá construir

### 1. 👤 CRUD de Clientes

Crie uma aplicação web simples:

#### 📄 Página 1 — Listagem de Clientes
- Exibir uma **tabela responsiva** com os clientes.
- Implementar **filtro de busca** (por nome, e-mail ou CPF).
- Exibir botões para:
  - **Editar** (leva à página de edição)
  - **Excluir** (soft delete — apenas muda o status para "excluído")
- Não exibir clientes com status "excluído".
- Implementar **paginação server-side** ✅
- Usar **AJAX com jQuery** para as ações de CRUD ✅

#### 📄 Página 2 — Edição de Cliente ✅
- Permitir **criação e edição** de clientes ✅
- Campos obrigatórios: ✅
  - nome ✅
  - cpf (com validação) ✅
  - email (com validação) ✅
  - telefone 
  - endereço
  - status (ativo/inativo) ✅
- Registrar a data da última alteração automaticamente ✅

---

### 2. 📦 CRUD de Pedidos ✅

Cada pedido pertence a um cliente e pode conter **vários produtos** ✅

#### 📄 Página de Listagem de Pedidos ✅
- Exibir uma tabela de pedidos com: ✅
  - ID do pedido ✅
  - Nome do cliente ✅
  - Valor total (somatório dos produtos) ✅
  - Data do pedido ✅
  - Status (pendente, processando, enviado, entregue, cancelado) ✅
- Implementar filtro por cliente e status ✅
- Implementar **paginação server-side** ✅

### ✨ Funcionalidades Implementadas

#### 🎯 Módulo de Clientes
- ✅ CRUD completo (Create, Read, Update, Delete)
- ✅ Validação de CPF com algoritmo matemático
- ✅ Validação de email único
- ✅ Busca por nome, email ou CPF
- ✅ Paginação server-side
- ✅ Soft delete (exclusão lógica)
- ✅ Interface responsiva com Bootstrap
- ✅ AJAX para operações sem reload
- ✅ Máscaras de input (CPF, telefone)

#### 🎯 Módulo de Pedidos  
- ✅ CRUD completo de pedidos
- ✅ Relacionamento N:N com produtos
- ✅ Cálculo automático de totais
- ✅ Controle de status do pedido
- ✅ Filtros por cliente e status
- ✅ Visualização detalhada de pedidos
- ✅ Interface para adicionar/remover itens
- ✅ Paginação server-side

#### 🎯 Módulo de Produtos
- ✅ Modelo de produtos para os pedidos
- ✅ Controle de estoque
- ✅ Preços e descrições

### 🏗️ Arquitetura e Boas Práticas

#### ✅ Arquitetura MVC
- **Models:** Lógica de negócio e acesso a dados
- **Views:** Apresentação e interface
- **Controllers:** Controle de fluxo e validações

#### ✅ Segurança Implementada
- Prepared Statements (PDO) contra SQL Injection
- Validação server-side de todos os inputs
- Sanitização de dados de output
- Headers de segurança no .htaccess

#### ✅ Organização de Código
- Autoload de classes
- Tratamento centralizado de erros
- Roteamento limpo e organizado
- Separação de responsabilidades

#### ✅ UX/UI Modernas
- Design responsivo mobile-first
- Loading states e feedbacks visuais
- Confirmações de ação
- Alertas informativos
- Navegação intuitiva
- Ações:
  - Editar pedido
  - Excluir (soft delete)
- A página de edição/cadastro deve permitir selecionar múltiplos produtos e suas quantidades.  
  Cada produto adicionado vai para a tabela `pedido_produtos`.

#### 📄 Página de Edição/Cadastro de Pedido
- Selecionar cliente (dropdown carregado do banco via AJAX).  
- Selecionar produtos e quantidade.  
- Registrar `data_alteracao`.  
- O total do pedido é calculado somando (`quantidade * preco_unitario`) de cada produto.

---

#### Produtos padrão (inserts)

```sql
CREATE TABLE produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  estoque INT NOT NULL,
  descricao TEXT,
  status ENUM('ativo','inativo','excluido') DEFAULT 'ativo',
  data_alteracao DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO produtos (nome, preco, estoque, descricao, status) VALUES
('Caneta Azul', 2.50, 100, 'Caneta esferográfica azul', 'ativo'),
('Caderno 100 folhas', 12.00, 50, 'Caderno pautado 100 folhas', 'ativo'),
('Mochila Escolar', 89.90, 20, 'Mochila resistente', 'ativo'),
('Lápis HB', 1.20, 200, 'Lápis grafite HB', 'ativo'),
('Borracha Branca', 1.50, 150, 'Borracha macia', 'ativo'),
('Marcador de Texto', 5.00, 60, 'Marcador amarelo fluorescente', 'ativo'),
('Agenda 2025', 25.00, 30, 'Agenda anual 2025', 'ativo'),
('Apontador', 3.00, 100, 'Apontador de metal', 'ativo'),
('Régua 30cm', 4.50, 80, 'Régua plástica 30cm', 'ativo'),
('Calculadora Científica', 120.00, 15, 'Calculadora científica básica', 'ativo');

