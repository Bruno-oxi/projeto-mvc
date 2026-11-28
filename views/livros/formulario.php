<?php
$editando = !empty($livro['id_livro']);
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
                    <h2><?= $editando ? 'Editar livro' : 'Cadastrar livro' ?></h2>
                    <p class="text-muted mb-0">
                        Preencha as informações do livro.
                    </p>
                </div>
                <a href="index.php?rota=livros" class="btn btn-outline-secondary">
                    Voltar
                </a>
            </div>

            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <?php if (empty($autores)): ?>
                <div class="alert alert-warning">
                    Cadastre pelo menos um autor antes de cadastrar livros.
                    <a href="index.php?rota=autor-cadastrar">Cadastrar autor</a>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="index.php?rota=<?= $editando ? 'livro-atualizar' : 'livro-cadastrar' ?>">
                        <?php if ($editando): ?>
                            <input type="hidden" name="id_livro" value="<?= (int)$livro['id_livro'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label" for="titulo">
                                Título *
                            </label>
                            <input class="form-control" id="titulo" name="titulo" maxlength="200" required value="<?= htmlspecialchars($livro['titulo'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="id_autor">
                                Autor *
                            </label>
                            <select class="form-select" id="id_autor" name="id_autor" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($autores as $autor): ?>
                                    <option
                                        value="<?= (int)$autor['id_autor'] ?>"
                                        <?= (string)($livro['id_autor'] ?? '') === (string)$autor['id_autor'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($autor['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="isbn">
                                    ISBN
                                </label>
                                <input class="form-control" id="isbn" name="isbn" maxlength="20" value="<?= htmlspecialchars($livro['isbn'] ?? '') ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="ano_publicacao">
                                    Ano de publicação
                                </label>
                                <input type="number" min="1" max="65535" class="form-control" id="ano_publicacao" name="ano_publicacao" value="<?= htmlspecialchars($livro['ano_publicacao'] ?? '') ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="quantidade">
                                    Quantidade *
                                </label>
                                <input type="number" min="1" class="form-control" id="quantidade" name="quantidade" required value="<?= htmlspecialchars($livro['quantidade'] ?? 1) ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="editora">
                                Editora
                            </label>
                            <input class="form-control" id="editora" name="editora" maxlength="100" value="<?= htmlspecialchars($livro['editora'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="descricao">
                                Descrição
                            </label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="4"><?= htmlspecialchars($livro['descricao'] ?? '') ?></textarea>
                        </div>

                        <button class="btn btn-primary" <?= empty($autores) ? 'disabled' : '' ?>>
                            <?= $editando ? 'Salvar alterações' : 'Cadastrar livro' ?>
                        </button>
                        <a class="btn btn-outline-secondary ms-2" href="index.php?rota=livros">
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