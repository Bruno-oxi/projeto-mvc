<?php
require_once __DIR__ .  '/../models/UsuarioModel.php';

class AuthController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
    }

    // Exibe a página de logins e realiza a autenticação
    public function logins() {
        // Verifica se o usuário já está logado
        if (isset($_SESSION['usuario'])) {
            header('Location: index.php?rota=dashboard');
            exit;
        }
        $erro = '';
        // Verifica se o formulário foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $logins = trim($_POST['logins'] ?? '');
            $senha = $_POST['senha'] ?? '';
            // Verifica se os campos foram preenchidos
            if ($logins === '' || $senha === '') {
                $erro = 'Preencha todos os campos.';
            } else {
                try {
                    // Tenta autenticar o usuário
                    $usuario = $this->usuarioModel->autenticar($logins, $senha);
                    if ($usuario) {
                        // Regenera o ID da sessão
                        session_regenerate_id(true);
                        // Armazena os dados do usuário na sessão
                        $_SESSION['usuario'] = $usuario;
                        header('Location: index.php?rota=dashboard');
                        exit;
                    } else {
                        $erro = 'logins ou senha incorretos.';
                    }
                } catch (PDOException $e) {
                    $erro = 'Não foi possível realizar o logins. Tente novamente.';
                }
            }
        }
        // Carrega a página de logins
        require __DIR__ .  '/../views/auth/login.php';
    }

    // Encerra a sessão do usuário
    public function logout() {
        // Limpa os dados da sessão
        $_SESSION = [];
        // Destrói a sessão
        session_destroy();
        // Retorna para a página de logins
        header('Location: index.php?rota=logins');
        exit;
    }
}