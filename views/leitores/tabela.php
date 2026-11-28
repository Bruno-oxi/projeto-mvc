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
                    <h2>Leitores</h2>
                    <p class="text-muted mb-0">
                        Gerencie os leitores cadastrados.
                    </p>
                </div>
                <a href="index.php?rota=leitor-cadastrar" class="btn btn-primary">
                    + Novo leitor
                </a>
            </div>

            <?php if (($_GET['erro'] ?? '') === 'exclusao'): ?>
                <div class="alert alert-warning">
                    Não foi possível excluir. Este leitor possui empréstimos associados.
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nome</th>
                                    <th>CPF</th>
                                    <th>E-mail</th>
                                    <th>Telefone</th>
                                    <th>Cadastro</th>
                                    <th class="text-end">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($leitores)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Nenhum leitor cadastrado.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($leitores as $leitor): ?>
                                        <tr>
                                            <td>
                                                <?= (int)$leitor['id_leitor'] ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($leitor['nome']) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($leitor['cpf'] ?? '-') ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($leitor['email'] ?? '-') ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($leitor['telefone'] ?? '-') ?>
                                            </td>
                                            <td>
                                                <?= !empty($leitor['data_cadastro']) ? date('d/m/Y', strtotime($leitor['data_cadastro'])) : '-' ?>
                                            </td>
                                            <td class="text-end">
                                                <a class="btn btn-sm btn-outline-primary" href="index.php?rota=leitor-editar&id=<?= (int)$leitor['id_leitor'] ?>">
                                                    Editar
                                                </a>
                                                <form class="d-inline" method="POST" action="index.php?rota=leitor-excluir" onsubmit="return confirm('Deseja excluir este leitor?')">
                                                    <input type="hidden" name="id_leitor" value="<?= (int)$leitor['id_leitor'] ?>">
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        Excluir
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>