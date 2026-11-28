<?php
require_once __DIR__ .'/../models/LeitorModel.php';

class LeitorController {
    private $leitorModel;

    public function __construct() {
        $this->leitorModel = new LeitorModel();
    }

    // Verifica se o usuário está autenticado
    private function verificarAutenticacao() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?rota=logins');
            exit;
        }
    }

    // Lista todos os leitores
    public function index() {
        $this->verificarAutenticacao();
        $leitores = $this->leitorModel->listarTodos();
        require __DIR__ . '/../views/leitores/tabela.php';
    }

    // Exibe o formulário e cadastra um leitor
    public function cadastrar() {
        $this->verificarAutenticacao();
        $erro = '';
        $leitor = [
            'nome' => '',
            'cpf' => '',
            'email' => '',
            'telefone' => '',
            'data_cadastro' => date('Y-m-d')
        ];
        // Verifica se o formulário foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $cpf = trim($_POST['cpf'] ?? '');
            $email = trim($_POST['email'] ?? '') ?: null;
            $telefone = trim($_POST['telefone'] ?? '') ?: null;
            $leitor = [
                'nome' => $nome,
                'cpf' => $cpf,
                'email' => $email,
                'telefone' => $telefone,
                'data_cadastro' => date('Y-m-d')
            ];
            // Verifica os campos obrigatórios
            if ($nome === '') {
                $erro = 'Informe o nome do leitor.';
            } elseif ($cpf === '') {
                $erro = 'Informe o CPF do leitor.';
            } else {
                try {
                    $this->leitorModel->cadastrar(
                        $nome,
                        $cpf,
                        $email,
                        $telefone,
                        date('Y-m-d')
                    );
                    header('Location: index.php?rota=leitores');
                    exit;
                } catch (PDOException $e) {
                    $erro = 'Não foi possível cadastrar o leitor. Verifique se o CPF ou e-mail já estão cadastrados.';
                }
            }
        }
        require __DIR__ . '/../views/leitores/formulario.php';
    }

    // Busca um leitor e exibe o formulário de edição
    public function editar() {
        $this->verificarAutenticacao();
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=leitores');
            exit;
        }
        $leitor = $this->leitorModel->buscarPorId($id);
        if (!$leitor) {
            header('Location: index.php?rota=leitores');
            exit;
        }
        $erro = '';
        require '/../views/leitores/formulario.php';
    }

    // Atualiza os dados de um leitor
    public function atualizar() {
        $this->verificarAutenticacao();
        $id = filter_var($_POST['id_leitor'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=leitores');
            exit;
        }
        // Busca os dados atuais do leitor
        $leitor = $this->leitorModel->buscarPorId($id);
        if (!$leitor) {
            header('Location: index.php?rota=leitores');
            exit;
        }
        $nome = trim($_POST['nome'] ?? '');
        $cpf = trim($_POST['cpf'] ?? '');
        $email = trim($_POST['email'] ?? '') ?: null;
        $telefone = trim($_POST['telefone'] ?? '') ?: null;
        // Atualiza os dados que serão exibidos no formulário
        $leitor['nome'] = $nome;
        $leitor['cpf'] = $cpf;
        $leitor['email'] = $email;
        $leitor['telefone'] = $telefone;
        if ($nome === '') {
            $erro = 'Informe o nome do leitor.';
        } elseif ($cpf === '') {
            $erro = 'Informe o CPF do leitor.';
        } else {
            try {
                $this->leitorModel->atualizar(
                    $id,
                    $nome,
                    $cpf,
                    $email,
                    $telefone
                );
                header('Location: index.php?rota=leitores');
                exit;
            } catch (PDOException $e) {
                $erro = 'Não foi possível atualizar o leitor. Verifique se o CPF ou e-mail já estão cadastrados.';
            }
        }
        require '/../views/leitores/formulario.php';
    }

    // Exclui um leitor
    public function excluir() {
        $this->verificarAutenticacao();
        // A exclusão deve ser realizada por POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?rota=leitores');
            exit;
        }
        $id = filter_var($_POST['id_leitor'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=leitores');
            exit;
        }
        try {
            $this->leitorModel->excluir($id);
            header('Location: index.php?rota=leitores');
            exit;
        } catch (PDOException $e) {
            // O banco impede a exclusão se houver empréstimos associados
            header('Location: index.php?rota=leitores&erro=exclusao');
            exit;
        }
    }
}