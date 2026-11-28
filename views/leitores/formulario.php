<?php
$editando = !empty($leitor['id_leitor']);
$usuario = $_SESSION['usuario'] ?? [];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblioteca MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="bg-light">
    <div class="d-flex min-vh-100">
        <div class="bg-dark text-white p-3" style="width:240px; flex-shrink:0">
            <h4 class="text-center mb-4">Biblioteca MVC</h4>
            <hr>
            <div class="d-grid gap-2">
                <a class="nav-link text-white" href="index.php?rota=dashboard">Dashboard</a>
                <a class="nav-link text-white" href="index.php?rota=livros">Livros</a>
                <a class="nav-link text-white" href="index.php?rota=autores">Autores</a>
                <a class="nav-link text-white" href="index.php?rota=leitores">Leitores</a>
                <a class="nav-link text-white" href="index.php?rota=emprestimos">Empréstimos</a>
            </div>
            <hr>
            <p class="small text-secondary mb-1">Usuário conectado</p>
            <p class="fw-bold">
                <?= htmlspecialchars($usuario['nome'] ?? 'Usuário') ?>
            </p>
            <a class="btn btn-outline-danger btn-sm w-100" href="index.php?rota=logout">
                Sair
            </a>
        </div>

        <div class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2><?= $editando ? 'Editar leitor' : 'Cadastrar leitor' ?></h2>
                    <p class="text-muted mb-0">
                        Informe os dados do leitor.
                    </p>
                </div>
                <a href="index.php?rota=leitores" class="btn btn-outline-secondary">
                    Voltar
                </a>
            </div>

            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="index.php?rota=<?= $editando ? 'leitor-atualizar' : 'leitor-cadastrar' ?>">
                        <?php if ($editando): ?>
                            <input type="hidden" name="id_leitor" value="<?= (int)$leitor['id_leitor'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label" for="nome">
                                Nome completo *
                            </label>
                            <input class="form-control" id="nome" name="nome" maxlength="150" required value="<?= htmlspecialchars($leitor['nome'] ?? '') ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="cpf">
                                    CPF *
                                </label>
                                <input class="form-control" id="cpf" name="cpf" maxlength="14" required placeholder="000.000.000-00" value="<?= htmlspecialchars($leitor['cpf'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="telefone">
                                    Telefone
                                </label>
                                <input class="form-control" id="telefone" name="telefone" maxlength="20" value="<?= htmlspecialchars($leitor['telefone'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">
                                E-mail
                            </label>
                            <input type="email" class="form-control" id="email" name="email" maxlength="150" value="<?= htmlspecialchars($leitor['email'] ?? '') ?>">
                        </div>

                        <button class="btn btn-primary">
                            <?= $editando ? 'Salvar alterações' : 'Cadastrar leitor' ?>
                        </button>
                        <a class="btn btn-outline-secondary ms-2" href="index.php?rota=leitores">
                            Cancelar
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>