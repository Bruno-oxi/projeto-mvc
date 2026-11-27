<?php
$usuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Biblioteca MVC</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="d-flex">
        <!-- Menu lateral -->
        <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
            <h4 class="text-center mb-4">Biblioteca MVC</h4>
            <hr>
            <p class="text-secondary small">MENU PRINCIPAL</p>
            <div class="d-grid gap-2">
                <a href="index.php?rota=dashboard" class="nav-link active">
                    Dashboard
                </a>
                <a href="index.php?rota=livros" class="nav-link text-white">
                    Livros
                </a>
                <a href="index.php?rota=autores" class="nav-link text-white">
                    Autores
                </a>
                <a href="index.php?rota=leitores" class="nav-link text-white">
                    Leitores
                </a>
                <a href="index.php?rota=emprestimos" class="nav-link text-white">
                    Empréstimos
                </a>
            </div>
            <hr>
            <div>
                <p class="small text-secondary mb-1">Usuário conectado:</p>
                <p class="fw-bold">
                    <?= htmlspecialchars($usuario['nome']) ?>
                </p>
                <a href="index.php?rota=logout" class="btn btn-outline-danger btn-sm w-100">
                    Sair do sistema
                </a>
            </div>
        </div>
        <!-- Conteúdo principal -->
        <div class="flex-grow-1 bg-light p-4">
            <div class="mb-4">
                <h2 class="fw-bold">Dashboard</h2>
                <p class="text-muted">
                    Bem-vindo ao sistema de gerenciamento da biblioteca!
                </p>
            </div>
            <!-- Cards informativos -->
            <div class="row g-4">
                <div class="col-md-6 col-xl-4">
                    <div class="card shadow-sm border-0 p-3">
                        <div class="card-body">
                            <h6 class="text-muted">Livros cadastrados</h6>
                            <h2 class="fw-bold">--</h2>
                            <p class="text-muted mb-0">
                                Total de livros no acervo
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card shadow-sm border-0 p-3">
                        <div class="card-body">
                            <h6 class="text-muted">Leitores cadastrados</h6>
                            <h2 class="fw-bold">--</h2>
                            <p class="text-muted mb-0">
                                Total de leitores registrados
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card shadow-sm border-0 p-3">
                        <div class="card-body">
                            <h6 class="text-muted">Empréstimos ativos</h6>
                            <h2 class="fw-bold">--</h2>
                            <p class="text-muted mb-0">
                                Livros que ainda não foram devolvidos
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Atalhos -->
            <div class="mt-5">
                <h4 class="fw-bold mb-3">Acesso rápido</h4>
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <a href="index.php?rota=livro-cadastrar" class="btn btn-primary w-100 p-3">
                            Cadastrar livro
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="index.php?rota=autor-cadastrar" class="btn btn-secondary w-100 p-3">
                            Cadastrar autor
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="index.php?rota=leitor-cadastrar" class="btn btn-success w-100 p-3">
                            Cadastrar leitor
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="index.php?rota=emprestimo-cadastrar" class="btn btn-warning w-100 p-3">
                            Novo empréstimo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>