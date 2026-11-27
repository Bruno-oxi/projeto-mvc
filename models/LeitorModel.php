<?php
require_once __DIR__ . '/../config/Database.php';

class LeitorModel {
    private $pdo;
    public function __construct() {
        $this->pdo = Database::conectar();
    }

    // Lista todos os leitores
    public function listarTodos() {
        try {
            $sql = "SELECT * FROM leitores ORDER BY nome ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar leitores: " . $e->getMessage());
            throw $e;
        }
    }

    // Busca um leitor pelo ID
    public function buscarPorId($id) {
        try {
            $sql = "SELECT * FROM leitores WHERE id_leitor = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar leitor: " . $e->getMessage());
            throw $e;
        }
    }

    // Cadastra um novo leitor
    public function cadastrar($nome, $cpf, $email, $telefone, $dataCadastro) {
        try {
            $sql = "INSERT INTO leitores
                    (nome, cpf, email, telefone, data_cadastro)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $nome,
                $cpf,
                $email,
                $telefone,
                $dataCadastro
            ]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar leitor: " . $e->getMessage());
            throw $e;
        }
    }

    // Atualiza os dados de um leitor
    public function atualizar($id, $nome, $cpf, $email, $telefone) {
        try {
            $sql = "UPDATE leitores
                    SET nome = ?, cpf = ?, email = ?, telefone = ?
                    WHERE id_leitor = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $nome,
                $cpf,
                $email,
                $telefone,
                $id
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao atualizar leitor: " . $e->getMessage());
            throw $e;
        }
    }

    // Exclui um leitor
    public function excluir($id) {
        try {
            $sql = "DELETE FROM leitores WHERE id_leitor = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao excluir leitor: " . $e->getMessage());
            throw $e;
        }
    }
}