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
                    <h2>Empréstimos</h2>
                    <p class="text-muted mb-0">
                        Acompanhe retiradas e devoluções de livros.
                    </p>
                </div>
                <a href="index.php?rota=emprestimo-cadastrar" class="btn btn-primary">
                    + Novo empréstimo
                </a>
            </div>

            <?php if (($_GET['erro'] ?? '') === 'devolucao'): ?>
                <div class="alert alert-warning">
                    Não foi possível registrar a devolução. Atualize a página e tente novamente.
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Livro</th>
                                    <th>Leitor</th>
                                    <th>Empréstimo</th>
                                    <th>Devolução prevista</th>
                                    <th>Devolvido em</th>
                                    <th>Status</th>
                                    <th class="text-end">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($emprestimos)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            Nenhum empréstimo registrado.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($emprestimos as $emprestimo): ?>
                                        <?php
                                        $status = $emprestimo['status'] ?? 'Em andamento';
                                        $cor = $status === 'Devolvido' ? 'success' : ($status === 'Atrasado' ? 'danger' : 'primary');
                                        ?>
                                        <tr>
                                            <td>
                                                <?= (int)$emprestimo['id_emprestimo'] ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($emprestimo['livro']) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($emprestimo['leitor']) ?>
                                            </td>
                                            <td>
                                                <?= !empty($emprestimo['data_emprestimo']) ? date('d/m/Y', strtotime($emprestimo['data_emprestimo'])) : '-' ?>
                                            </td>
                                            <td>
                                                <?= !empty($emprestimo['data_prevista']) ? date('d/m/Y', strtotime($emprestimo['data_prevista'])) : '-' ?>
                                            </td>
                                            <td>
                                                <?= !empty($emprestimo['data_devolucao']) ? date('d/m/Y', strtotime($emprestimo['data_devolucao'])) : '-' ?>
                                            </td>
                                            <td>
                                                <span class="badge text-bg-<?= $cor ?>">
                                                    <?= htmlspecialchars($status) ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <?php if (empty($emprestimo['data_devolucao'])): ?>
                                                    <form method="POST" action="index.php?rota=emprestimo-devolver" onsubmit="return confirm('Confirmar a devolução deste livro?')">
                                                        <input type="hidden" name="id_emprestimo" value="<?= (int)$emprestimo['id_emprestimo'] ?>">
                                                        <button class="btn btn-sm btn-outline-success">
                                                            Registrar devolução
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-muted">
                                                        Concluído
                                                    </span>
                                                <?php endif; ?>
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