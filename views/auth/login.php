<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login - Biblioteca MVC</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow border-0 p-4" style="width: 100%; max-width: 420px;">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Biblioteca MVC</h2>
                <p class="text-muted">Sistema de gerenciamento de biblioteca</p>
            </div>
            <h4 class="text-center mb-4">Entrar no sistema</h4>
            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>
            <form action="/projeto-mvc/index.php?rota=logins" method="POST">
                <div class="mb-3">
                    <label for="logins" class="form-label">Usuário</label>
                    <input type="text" class="form-control" id="logins" name="logins" placeholder="Digite seu usuário" required>
                </div>
                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    Entrar
                </button>
            </form>
            <div class="text-center mt-3">
                <p class="text-muted mb-1">Ainda não possui uma conta?</p>
                <a href="index.php?rota=cadastro">
                    Criar uma conta
                </a>
            </div>
            <div class="text-center mt-4">
                <small class="text-muted">
                    Sistema de Gerenciamento de Biblioteca
                </small>
            </div>
        </div>
    </div>
</body>
</html>