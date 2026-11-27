
<?php

require_once __DIR__ . '/../config/Database.php';

class EmprestimoModel {

    private $pdo;

    public function __construct() {
        $this->pdo = Database::conectar();
    }

    // Lista todos os empréstimos
    public function listarTodos() {

        try {

            $sql = "SELECT E.*,
                           L.titulo AS livro,
                           R.nome AS leitor,
                           CASE
                               WHEN E.data_devolucao IS NOT NULL THEN 'Devolvido'
                               WHEN E.data_prevista < CURDATE() THEN 'Atrasado'
                               ELSE 'Em andamento'
                           END AS status
                    FROM emprestimos E, livros L, leitores R
                    WHERE E.id_livro = L.id_livro
                      AND E.id_leitor = R.id_leitor
                    ORDER BY E.data_emprestimo DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll();

        } catch (PDOException $e) {

            error_log("Erro ao listar empréstimos: " . $e->getMessage());
            throw $e;
        }
    }

 // Busca um empréstimo pelo ID
    public function buscarPorId($id) {
        try {
            $sql = "SELECT E.*,
                        L.titulo livro,
                        R.nome leitor
                    FROM emprestimos E, livros L, leitores R
                    WHERE E.id_livro = L.id_livro
                    AND E.id_leitor = R.id_leitor
                    AND E.id_emprestimo = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            $emprestimo = $stmt->fetch();
            // Verifica se o empréstimo foi encontrado
            if ($emprestimo) {
                if ($emprestimo['data_devolucao'] != null) {
                    $emprestimo['status'] = 'Devolvido';
                } elseif ($emprestimo['data_prevista'] < date('Y-m-d')) {
                    $emprestimo['status'] = 'Atrasado';
                } else {
                    $emprestimo['status'] = 'Em andamento';
                }
            }
            return $emprestimo;
        } catch (PDOException $e) {
            error_log("Erro ao buscar empréstimo: " . $e->getMessage());
            throw $e;
        }
    }

    // Cadastra um novo empréstimo
    public function cadastrar($idLivro, $idLeitor, $dataEmprestimo, $dataPrevista) {
        try {
            $this->pdo->beginTransaction();
            // Busca a quantidade de exemplares do livro
            $sql = "SELECT quantidade
                    FROM livros
                    WHERE id_livro = ?
                    FOR UPDATE";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$idLivro]);
            $livro = $stmt->fetch();
            if (!$livro) {
                throw new RuntimeException("Livro não encontrado.");
            }
            // Conta quantos exemplares estão emprestados
            $sql = "SELECT COUNT(*) AS total
                    FROM emprestimos
                    WHERE id_livro = ?
                      AND data_devolucao IS NULL";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$idLivro]);
            $emprestimosAbertos = $stmt->fetch();
            // Verifica se ainda existem exemplares disponíveis
            if ($emprestimosAbertos['total'] >= $livro['quantidade']) {
                throw new RuntimeException("Não existem exemplares disponíveis desse livro.");
            }

            // Registra o empréstimo
            $sql = "INSERT INTO emprestimos
                    (id_livro, id_leitor, data_emprestimo, data_prevista)
                    VALUES (?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $idLivro,
                $idLeitor,
                $dataEmprestimo,
                $dataPrevista
            ]);
            $id = $this->pdo->lastInsertId();
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e instanceof PDOException) {
                error_log("Erro ao cadastrar empréstimo: " . $e->getMessage());
            }
            throw $e;
        }
    }

    // Registra a devolução de um livro
    public function registrarDevolucao($idEmprestimo, $dataDevolucao) {
        try {
            $sql = "UPDATE emprestimos
                    SET data_devolucao = ?
                    WHERE id_emprestimo = ?
                      AND data_devolucao IS NULL";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $dataDevolucao,
                $idEmprestimo
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao registrar devolução: " . $e->getMessage());
            throw $e;
        }
    }
}