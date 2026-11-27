
<?php

require_once '/../config/Database.php';

class UsuarioModel {
    private $pdo;
    public function __construct() {
        $this->pdo = Database::conectar();
    }

    // Lista todos os usuários
    public function listarTodos() {
        try {
            $sql = "SELECT id_usuario, nome, logins, criado_em
                    FROM usuarios
                    ORDER BY nome ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar usuários: " . $e->getMessage());
            throw $e;
        }
    }

    // Busca um usuário pelo ID
    public function buscarPorId($id) {
        try {
            $sql = "SELECT id_usuario, nome, logins, criado_em
                    FROM usuarios
                    WHERE id_usuario = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário: " . $e->getMessage());
            throw $e;
        }
    }

    // Cadastra um novo usuário
    public function cadastrar($nome, $logins, $senha) {
        try {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nome, logins, senha)
                    VALUES (?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $nome,
                $logins,
                $senhaHash
            ]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar usuário: " . $e->getMessage());
            throw $e;
        }
    }

    // Atualiza o nome e o logins de um usuário
    public function atualizar($id, $nome, $logins) {
        try {
            $sql = "UPDATE usuarios
                    SET nome = ?, logins = ?
                    WHERE id_usuario = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $nome,
                $logins,
                $id
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao atualizar usuário: " . $e->getMessage());
            throw $e;
        }
    }

    // Atualiza a senha de um usuário
    public function atualizarSenha($id, $senha) {
        try {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios
                    SET senha = ?
                    WHERE id_usuario = ?";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $senhaHash,
                $id
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao atualizar senha: " . $e->getMessage());
            throw $e;
        }
    }

    // Autentica um usuário
    public function autenticar($logins, $senha) {
        try {
            $sql = "SELECT * FROM usuarios WHERE logins = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$logins]);
            $usuario = $stmt->fetch();
            // Verifica se o usuário existe e se a senha está correta
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                // Remove o hash da senha antes de retornar os dados
                unset($usuario['senha']);
                return $usuario;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Erro ao autenticar usuário: " . $e->getMessage());
            throw $e;
        }
    }

    // Exclui um usuário
    public function excluir($id) {
        try {
            $sql = "DELETE FROM usuarios WHERE id_usuario = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao excluir usuário: " . $e->getMessage());
            throw $e;
        }
    }
}