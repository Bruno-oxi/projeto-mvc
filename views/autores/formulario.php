<?php
$editando = !empty($autor['id_autor']);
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
                    <h2><?= $editando ? 'Editar autor' : 'Cadastrar autor' ?></h2>
                    <p class="text-muted mb-0">
                        Informe os dados do autor.
                    </p>
                </div>
                <a href="index.php?rota=autores" class="btn btn-outline-secondary">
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
                    <form method="POST" action="index.php?rota=<?= $editando ? 'autor-atualizar' : 'autor-cadastrar' ?>">
                        <?php if ($editando): ?>
                            <input type="hidden" name="id_autor" value="<?= (int)$autor['id_autor'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label" for="nome">
                                Nome *
                            </label>
                            <input class="form-control" id="nome" name="nome" maxlength="150" required value="<?= htmlspecialchars($autor['nome'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="nacionalidade">
                                Nacionalidade
                            </label>
                            <input class="form-control" id="nacionalidade" name="nacionalidade" maxlength="100" value="<?= htmlspecialchars($autor['nacionalidade'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="data_nascimento">
                                Data de nascimento
                            </label>
                            <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" value="<?= htmlspecialchars($autor['data_nascimento'] ?? '') ?>">
                        </div>

                        <button class="btn btn-primary" type="submit">
                            <?= $editando ? 'Salvar alterações' : 'Cadastrar autor' ?>
                        </button>
                        <a class="btn btn-outline-secondary ms-2" href="index.php?rota=autores">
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