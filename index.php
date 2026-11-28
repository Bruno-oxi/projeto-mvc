<?php
// Inicia a sessão
session_start();
// Inclui os Controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/LivroController.php';
require_once __DIR__ . '/controllers/AutorController.php';
require_once __DIR__ . '/controllers/LeitorController.php';
require_once __DIR__ . '/controllers/EmprestimoController.php';

// Obtém a rota enviada pela URL
$rota = $_GET['rota'] ?? 'logins';

// Verifica se o usuário está autenticado
if (!isset($_SESSION['usuario']) && $rota !== 'logins' && $rota !== 'cadastro') {
    header('Location: index.php?rota=logins');
    exit;
}
// Direciona para a rota correspondente
switch ($rota) {
    // Autenticação
    case 'logins':
        $controller = new AuthController();
        $controller->logins();
        break;
    
    case 'cadastro':
    $controller = new AuthController();
    $controller->cadastrar();
    break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    // Dashboard
    case 'dashboard':
        require __DIR__ .'/views/dashboard/index.php';
        break;

    // Livros
    case 'livros':
        $controller = new LivroController();
        $controller->index();
        break;

    case 'livro-cadastrar':
        $controller = new LivroController();
        $controller->cadastrar();
        break;

    case 'livro-editar':
        $controller = new LivroController();
        $controller->editar();
        break;

    case 'livro-atualizar':
        $controller = new LivroController();
        $controller->atualizar();
        break;

    case 'livro-excluir':
        $controller = new LivroController();
        $controller->excluir();
        break;

    // Autores
    case 'autores':
        $controller = new AutorController();
        $controller->index();
        break;

    case 'autor-cadastrar':
        $controller = new AutorController();
        $controller->cadastrar();
        break;

    case 'autor-editar':
        $controller = new AutorController();
        $controller->editar();
        break;

    case 'autor-atualizar':
        $controller = new AutorController();
        $controller->atualizar();
        break;

    case 'autor-excluir':
        $controller = new AutorController();
        $controller->excluir();
        break;

    // Leitores
    case 'leitores':
        $controller = new LeitorController();
        $controller->index();
        break;

    case 'leitor-cadastrar':
        $controller = new LeitorController();
        $controller->cadastrar();
        break;

    case 'leitor-editar':
        $controller = new LeitorController();
        $controller->editar();
        break;

    case 'leitor-atualizar':
        $controller = new LeitorController();
        $controller->atualizar();
        break;

    case 'leitor-excluir':
        $controller = new LeitorController();
        $controller->excluir();
        break;

    // Empréstimos
    case 'emprestimos':
        $controller = new EmprestimoController();
        $controller->index();
        break;

    case 'emprestimo-cadastrar':
        $controller = new EmprestimoController();
        $controller->cadastrar();
        break;

    case 'emprestimo-devolver':
        $controller = new EmprestimoController();
        $controller->devolver();
        break;

    // Rota inexistente
    default:
        http_response_code(404);
        echo "Página não encontrada.";
        break;
}