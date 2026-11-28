<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Biblioteca MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow border-0 p-4" style="width: 100%; max-width: 450px;">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Biblioteca MVC</h2>
                <p class="text-muted">Sistema de gerenciamento de biblioteca</p>
            </div>

            <h4 class="text-center mb-4">Criar conta</h4>

            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?rota=cadastro" method="POST">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome completo</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nome"
                        name="nome"
                        placeholder="Digite seu nome"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="logins" class="form-label">Usuário</label>
                    <input
                        type="text"
                        class="form-control"
                        id="logins"
                        name="logins"
                        placeholder="Escolha um nome de usuário"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input
                        type="password"
                        class="form-control"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="confirmar_senha" class="form-label">
                        Confirmar senha
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="confirmar_senha"
                        name="confirmar_senha"
                        placeholder="Digite a senha novamente"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Cadastrar
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted mb-1">
                    Já possui uma conta?
                </p>
                <a href="index.php?rota=logins">
                    Voltar para o login
                </a>
            </div>
        </div>
    </div>
</body>
</html>