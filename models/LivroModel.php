<?php
require_once __DIR__ .  '/../config/Database.php';

class LivroModel {
    private $pdo;
    // Construtor: estabelece a conexão com o banco
    public function __construct() {
        $this->pdo = Database::conectar();
    }

    // READ: Listar todos os livros e seus autores
    public function listarTodos() {
        try {
            $sql = "SELECT L.*,
                           A.nome autor,
                           (L.quantidade - (
                               SELECT COUNT(*)
                               FROM emprestimos E
                               WHERE E.id_livro = L.id_livro
                               AND E.data_devolucao IS NULL
                           )) AS disponiveis
                    FROM livros L, autores A
                    WHERE L.id_autor = A.id_autor
                    ORDER BY L.titulo ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar livros: " . $e->getMessage());
            throw $e;
        }
    }

    // READ: Buscar livro pelo ID
    public function buscarPorId($id) {
        try {
            $sql = "SELECT L.*,
                           A.nome autor,
                           (L.quantidade - (
                               SELECT COUNT(*)
                               FROM emprestimos E
                               WHERE E.id_livro = L.id_livro
                               AND E.data_devolucao IS NULL
                           )) disponiveis
                    FROM livros L, autores A
                    WHERE L.id_autor = A.id_autor
                    AND L.id_livro = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar livro: " . $e->getMessage());
            throw $e;
        }
    }

    // CREATE: Cadastrar novo livro
    public function cadastrar(
        $idAutor,
        $titulo,
        $isbn,
        $anoPublicacao,
        $editora,
        $quantidade,
        $descricao
    ) {
        try {
            $sql = "INSERT INTO livros
                    (id_autor, titulo, isbn, ano_publicacao,
                     editora, quantidade, descricao)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $idAutor,
                $titulo,
                $isbn,
                $anoPublicacao,
                $editora,
                $quantidade,
                $descricao
            ]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar livro: " . $e->getMessage());
            throw $e;
        }
    }

    // UPDATE: Atualizar informações de um livro
    public function atualizar(
        $id,
        $idAutor,
        $titulo,
        $isbn,
        $anoPublicacao,
        $editora,
        $quantidade,
        $descricao
    ) {
        try {
            $sql = "UPDATE livros
                    SET id_autor = ?,
                        titulo = ?,
                        isbn = ?,
                        ano_publicacao = ?,
                        editora = ?,
                        quantidade = ?,
                        descricao = ?
                    WHERE id_livro = ?";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $idAutor,
                $titulo,
                $isbn,
                $anoPublicacao,
                $editora,
                $quantidade,
                $descricao,
                $id
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao atualizar livro: " . $e->getMessage());
            throw $e;
        }
    }

    // DELETE: Excluir um livro
    public function excluir($id) {
        try {
            $sql = "DELETE FROM livros WHERE id_livro = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao excluir livro: " . $e->getMessage());
            throw $e;
        }
    }

    // READ: Listar somente livros com exemplares disponíveis
    public function listarDisponiveis() {
        try {
            $sql = "SELECT L.id_livro,
                           L.titulo,
                           A.nome autor,
                           L.quantidade,
                           (L.quantidade - (
                               SELECT COUNT(*)
                               FROM emprestimos E
                               WHERE E.id_livro = L.id_livro
                               AND E.data_devolucao IS NULL
                           )) disponiveis
                    FROM livros L, autores A
                    WHERE L.id_autor = A.id_autor
                    AND L.quantidade > (
                        SELECT COUNT(*)
                        FROM emprestimos E
                        WHERE E.id_livro = L.id_livro
                        AND E.data_devolucao IS NULL
                    )
                    ORDER BY L.titulo ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar livros disponíveis: " . $e->getMessage());
            throw $e;
        }
    }
}