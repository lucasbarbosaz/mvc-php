<?php

session_start();

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/src/Controllers/',
        __DIR__ . '/src/Models/',
        __DIR__ . '/src/Database/',
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

function handleError($message, $code = 500) {
    http_response_code($code);
    if (isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['error' => $message]);
    } else {
        echo "<h1>Erro {$code}</h1><p>{$message}</p>";
    }
    exit;
}

set_error_handler(function($severity, $message, $file, $line) {
    error_log("Erro PHP: {$message} em {$file} linha {$line}");
    if (!(error_reporting() & $severity)) {
        return;
    }
    handleError("Erro interno do servidor");
});

set_exception_handler(function($exception) {
    error_log("Exceção: " . $exception->getMessage());
    handleError("Erro interno do servidor");
});

$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

if ($path !== '/' && substr($path, -1) === '/') {
    $path = rtrim($path, '/');
}

try {
    switch ($path) {
        case '':
        case '/':
            require_once __DIR__ . '/dashboard.php';
            break;
            
        case '/clientes':
            $controller = new ClienteController();
            $controller->index();
            break;
            
        case '/clientes/create':
            $controller = new ClienteController();
            $controller->create();
            break;
            
        case '/clientes/edit':
            $controller = new ClienteController();
            $controller->edit();
            break;
            
        case '/clientes/show':
            $controller = new ClienteController();
            $controller->show();
            break;
            
        case '/clientes/delete':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new ClienteController();
                $controller->delete();
            } else {
                handleError('Método não permitido', 405);
            }
            break;
            
        case '/pedidos':
            $controller = new PedidoController();
            $controller->index();
            break;
            
        case '/pedidos/create':
            $controller = new PedidoController();
            $controller->create();
            break;
            
        case '/pedidos/edit':
            $controller = new PedidoController();
            $controller->edit();
            break;
            
        case '/pedidos/show':
            $controller = new PedidoController();
            $controller->show();
            break;
            
        case '/pedidos/delete':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new PedidoController();
                $controller->delete();
            } else {
                handleError('Método não permitido', 405);
            }
            break;
            
        case '/pedidos/updateStatus':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new PedidoController();
                $controller->updateStatus();
            } else {
                handleError('Método não permitido', 405);
            }
            break;
            
        default:
            handleError('Página não encontrada', 404);
            break;
    }
    
} catch (Exception $e) {
    error_log("Erro na aplicação: " . $e->getMessage());
    handleError("Erro interno do servidor");
}
