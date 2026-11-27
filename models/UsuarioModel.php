<?php
require_once __DIR__ . '/../config/Database.php';

class UsuarioModel {
    private $conexao;

    public function __construct() {
        $this->conexao = Database::conectar();
    }

    // Lista todos os usuários
    public function listarTodos() {
        try {
            $sql = "SELECT id_usuario, nome, logins, criado_em FROM usuarios";
            $stmt = $this->conexao->prepare($sql);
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
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário: " . $e->getMessage());
            throw $e;
        }
    }

    // Cadastra um novo usuário
    public function cadastrar($dados) {
        try {
            $sql = "INSERT INTO usuarios (nome, logins, senha)
                    VALUES (?, ?, ?)";
            $stmt = $this->conexao->prepare($sql);
            return $stmt->execute([
                $dados['nome'],
                $dados['logins'],
                $dados['senha']
            ]);
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar usuário: " . $e->getMessage());
            throw $e;
        }
    }

    // Atualiza os dados de um usuário
    public function atualizar($id, $dados) {
        try {
            $sql = "UPDATE usuarios
                    SET nome = ?, logins = ?
                    WHERE id_usuario = ?";
            $stmt = $this->conexao->prepare($sql);
            return $stmt->execute([
                $dados['nome'],
                $dados['logins'],
                $id
            ]);
        } catch (PDOException $e) {
            error_log("Erro ao atualizar usuário: " . $e->getMessage());
            throw $e;
        }
    }

    // Atualiza a senha de um usuário
    public function atualizarSenha($id, $senha) {
        try {
            $sql = "UPDATE usuarios
                    SET senha = ?
                    WHERE id_usuario = ?";

            $stmt = $this->conexao->prepare($sql);
            return $stmt->execute([
                $senha,
                $id
            ]);
        } catch (PDOException $e) {
            error_log("Erro ao atualizar senha: " . $e->getMessage());
            throw $e;
        }
    }

    // Verifica o login e a senha do usuário
    public function autenticar($login, $senha) {
        try {
            $sql = "SELECT * FROM usuarios
                    WHERE logins = ? AND senha = ?";
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute([$login, $senha]);
            $usuario = $stmt->fetch();
            if ($usuario) {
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

            $stmt = $this->conexao->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erro ao excluir usuário: " . $e->getMessage());
            throw $e;
        }
    }
}