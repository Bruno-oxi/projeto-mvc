<?php
require_once  __DIR__ . '/../models/AutorModel.php';

class AutorController {
    private $autorModel;

    public function __construct() {
        $this->autorModel = new AutorModel();
    }

    // Verifica se o usuário está autenticado
    private function verificarAutenticacao() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?rota=logins');
            exit;
        }
    }

    // Lista todos os autores
    public function index() {
        $this->verificarAutenticacao();
        $autores = $this->autorModel->listarTodos();
        require  __DIR__ . '/../views/autores/tabela.php';
    }

    // Exibe o formulário e cadastra um autor
    public function cadastrar() {
        $this->verificarAutenticacao();
        $erro = '';
        $autor = [
            'nome' => '',
            'nacionalidade' => '',
            'data_nascimento' => ''
        ];
        // Verifica se o formulário foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $nacionalidade = trim($_POST['nacionalidade'] ?? '') ?: null;
            $dataNascimento = trim($_POST['data_nascimento'] ?? '') ?: null;
            $autor = [
                'nome' => $nome,
                'nacionalidade' => $nacionalidade,
                'data_nascimento' => $dataNascimento
            ];
            // Verifica se o nome foi preenchido
            if ($nome === '') {
                $erro = 'Informe o nome do autor.';
            } else {
                try {
                    $this->autorModel->cadastrar(
                        $nome,
                        $nacionalidade,
                        $dataNascimento
                    );
                    header('Location: index.php?rota=autores');
                    exit;
                } catch (PDOException $e) {
                    $erro = 'Não foi possível cadastrar o autor.';
                }
            }
        }
        require  __DIR__ . '/../views/autores/formulario.php';
    }

    // Busca um autor e exibe o formulário de edição
    public function editar() {
        $this->verificarAutenticacao();
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=autores');
            exit;
        }
        $autor = $this->autorModel->buscarPorId($id);
        if (!$autor) {
            header('Location: index.php?rota=autores');
            exit;
        }
        $erro = '';
        require  __DIR__ . '/../views/autores/formulario.php';
    }

    // Atualiza os dados de um autor
    public function atualizar() {
        $this->verificarAutenticacao();
        $id = filter_var($_POST['id_autor'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=autores');
            exit;
        }
        $nome = trim($_POST['nome'] ?? '');
        $nacionalidade = trim($_POST['nacionalidade'] ?? '') ?: null;
        $dataNascimento = trim($_POST['data_nascimento'] ?? '') ?: null;
        $autor = [
            'id_autor' => $id,
            'nome' => $nome,
            'nacionalidade' => $nacionalidade,
            'data_nascimento' => $dataNascimento
        ];
        if ($nome === '') {
            $erro = 'Informe o nome do autor.';
        } else {
            try {
                $this->autorModel->atualizar(
                    $id,
                    $nome,
                    $nacionalidade,
                    $dataNascimento
                );
                header('Location: index.php?rota=autores');
                exit;
            } catch (PDOException $e) {
                $erro = 'Não foi possível atualizar o autor.';
            }
        }
        require __DIR__ . '/../views/autores/formulario.php';
    }

    // Exclui um autor
    public function excluir() {
        $this->verificarAutenticacao();
        // A exclusão deve ser realizada por POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header('Location: index.php?rota=autores');
            exit;
        }
        $id = filter_var($_POST['id_autor'] ?? '', FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {

            header('Location: index.php?rota=autores');
            exit;
        }
        try {
            $this->autorModel->excluir($id);
            header('Location: index.php?rota=autores');
            exit;
        } catch (PDOException $e) {
            // O banco impede a exclusão se houver livros associados
            header('Location: index.php?rota=autores&erro=exclusao');
            exit;
        }
    }
}