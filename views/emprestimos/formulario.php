<?php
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
                    <h2>Novo empréstimo</h2>
                    <p class="text-muted mb-0">
                        Registre a retirada de um livro por um leitor.
                    </p>
                </div>
                <a href="index.php?rota=emprestimos" class="btn btn-outline-secondary">
                    Voltar
                </a>
            </div>

            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <?php if (empty($livros)): ?>
                <div class="alert alert-warning">
                    Não há livros disponíveis para empréstimo no momento.
                </div>
            <?php endif; ?>

            <?php if (empty($leitores)): ?>
                <div class="alert alert-warning">
                    Cadastre um leitor antes de registrar um empréstimo.
                    <a href="index.php?rota=leitor-cadastrar">Cadastrar leitor</a>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="index.php?rota=emprestimo-cadastrar">
                        <div class="mb-3">
                            <label class="form-label" for="id_livro">
                                Livro *
                            </label>
                            <select class="form-select" id="id_livro" name="id_livro" required>
                                <option value="">Selecione um livro...</option>
                                <?php foreach ($livros as $livro): ?>
                                    <option
                                        value="<?= (int)$livro['id_livro'] ?>"
                                        <?= (string)($emprestimo['id_livro'] ?? '') === (string)$livro['id_livro'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($livro['titulo']) ?>
                                        —
                                        <?= htmlspecialchars($livro['autor']) ?>
                                        (<?= (int)$livro['disponiveis'] ?> disponível(is))
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="id_leitor">
                                Leitor *
                            </label>
                            <select class="form-select" id="id_leitor" name="id_leitor" required>
                                <option value="">Selecione um leitor...</option>
                                <?php foreach ($leitores as $leitor): ?>
                                    <option
                                        value="<?= (int)$leitor['id_leitor'] ?>"
                                        <?= (string)($emprestimo['id_leitor'] ?? '') === (string)$leitor['id_leitor'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($leitor['nome']) ?>
                                        —
                                        <?= htmlspecialchars($leitor['cpf'] ?? '') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Data do empréstimo
                                </label>
                                <input class="form-control" value="<?= htmlspecialchars(date('d/m/Y', strtotime($emprestimo['data_emprestimo'] ?? date('Y-m-d')))) ?>" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="data_prevista">
                                    Data prevista para devolução *
                                </label>
                                <input type="date" class="form-control" id="data_prevista" name="data_prevista" min="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($emprestimo['data_prevista'] ?? '') ?>">
                            </div>
                        </div>

                        <button
                            class="btn btn-primary"
                            <?= empty($livros) || empty($leitores) ? 'disabled' : '' ?>
                        >
                            Registrar empréstimo
                        </button>
                        <a class="btn btn-outline-secondary ms-2" href="index.php?rota=emprestimos">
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