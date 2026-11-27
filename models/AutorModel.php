<?php
require_once __DIR__ . '/../config/Database.php';

class AutorModel {
    private $pdo;
    // Construtor: estabelece a conexão com o banco
    public function __construct() {
        $this->pdo = Database::conectar();
    }

    // READ: Listar todos os autores
    public function listarTodos() {
        try {
            $sql = "SELECT * FROM autores ORDER BY nome ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar autores: " . $e->getMessage());
            throw $e;
        }
    }

    // READ: Buscar autor pelo ID
    public function buscarPorId($id) {
        try {
            $sql = "SELECT * FROM autores WHERE id_autor = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar autor: " . $e->getMessage());
            throw $e;
        }
    }

    // CREATE: Cadastrar novo autor
    public function cadastrar($nome, $nacionalidade, $dataNascimento) {
        try {
            $sql = "INSERT INTO autores
                    (nome, nacionalidade, data_nascimento)
                    VALUES (?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $nome,
                $nacionalidade,
                $dataNascimento
            ]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar autor: " . $e->getMessage());
            throw $e;
        }
    }

    // UPDATE: Atualizar dados de um autor
    public function atualizar($id, $nome, $nacionalidade, $dataNascimento) {
        try {
            $sql = "UPDATE autores
                    SET nome = ?,
                        nacionalidade = ?,
                        data_nascimento = ?
                    WHERE id_autor = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $nome,
                $nacionalidade,
                $dataNascimento,
                $id
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao atualizar autor: " . $e->getMessage());
            throw $e;
        }
    }

    // DELETE: Excluir um autor
    public function excluir($id) {
        try {
            $sql = "DELETE FROM autores WHERE id_autor = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao excluir autor: " . $e->getMessage());
            throw $e;
        }
    }
}