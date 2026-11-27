<?php
require_once __DIR__ .  '/../models/LivroModel.php';
require_once __DIR__ .  '/../models/AutorModel.php';

class LivroController {
    private $livroModel;
    private $autorModel;

    public function __construct() {
        $this->livroModel = new LivroModel();
        $this->autorModel = new AutorModel();
    }

    // Verifica se o usuário está autenticado
    private function verificarAutenticacao() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?rota=logins');
            exit;
        }
    }

    // Obtém os dados enviados pelo formulário
    private function obterDadosFormulario() {
        $ano = trim($_POST['ano_publicacao'] ?? '');
        return [
            'id_autor' => filter_var($_POST['id_autor'] ?? '', FILTER_VALIDATE_INT),
            'titulo' => trim($_POST['titulo'] ?? ''),
            'isbn' => trim($_POST['isbn'] ?? '') ?: null,
            'ano_publicacao' => $ano === '' ? null : filter_var($ano, FILTER_VALIDATE_INT),
            'editora' => trim($_POST['editora'] ?? '') ?: null,
            'quantidade' => filter_var($_POST['quantidade'] ?? '', FILTER_VALIDATE_INT),
            'descricao' => trim($_POST['descricao'] ?? '') ?: null
        ];
    }

    // Valida os dados do livro
    private function validarDados($dados) {
        if ($dados['titulo'] === '') {
            return 'Informe o título do livro.';
        }
        if ($dados['id_autor'] === false || $dados['id_autor'] < 1) {
            return 'Selecione um autor válido.';
        }
        if (!$this->autorModel->buscarPorId($dados['id_autor'])) {
            return 'O autor selecionado não existe.';
        }
        if ($dados['quantidade'] === false || $dados['quantidade'] < 1) {
            return 'A quantidade deve ser maior que zero.';
        }
        if ($dados['ano_publicacao'] !== null) {
            if ($dados['ano_publicacao'] === false ||
                $dados['ano_publicacao'] < 1 ||
                $dados['ano_publicacao'] > 65535) {
                return 'Informe um ano de publicação válido.';
            }
        }
        return '';
    }

    // Lista todos os livros
    public function index() {
        $this->verificarAutenticacao();
        $livros = $this->livroModel->listarTodos();
        require __DIR__ .  '/../views/livros/tabela.php';
    }

    // Exibe o formulário e cadastra um livro
    public function cadastrar() {
        $this->verificarAutenticacao();
        $erro = '';
        $livro = [
            'id_autor' => '',
            'titulo' => '',
            'isbn' => '',
            'ano_publicacao' => '',
            'editora' => '',
            'quantidade' => 1,
            'descricao' => ''
        ];
        $autores = $this->autorModel->listarTodos();
        // Verifica se o formulário foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $livro = $this->obterDadosFormulario();
            $erro = $this->validarDados($livro);
            if ($erro === '') {
                try {
                    $this->livroModel->cadastrar(
                        $livro['id_autor'],
                        $livro['titulo'],
                        $livro['isbn'],
                        $livro['ano_publicacao'],
                        $livro['editora'],
                        $livro['quantidade'],
                        $livro['descricao']
                    );
                    header('Location: index.php?rota=livros');
                    exit;
                } catch (PDOException $e) {
                    $erro = 'Não foi possível cadastrar o livro. Verifique se o ISBN já está cadastrado.';
                }
            }
        }
        require __DIR__ .  '/../views/livros/formulario.php';
    }

    // Busca um livro e exibe o formulário de edição
    public function editar() {
        $this->verificarAutenticacao();
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=livros');
            exit;
        }
        $livro = $this->livroModel->buscarPorId($id);
        if (!$livro) {
            header('Location: index.php?rota=livros');
            exit;
        }
        $autores = $this->autorModel->listarTodos();
        $erro = '';
        require __DIR__ .  '/../views/livros/formulario.php';
    }

    // Atualiza os dados de um livro
    public function atualizar() {
        $this->verificarAutenticacao();
        $id = filter_var($_POST['id_livro'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=livros');
            exit;
        }
        $livro = $this->obterDadosFormulario();
        $livro['id_livro'] = $id;
        $erro = $this->validarDados($livro);
        if ($erro === '') {
            try {
                $this->livroModel->atualizar(
                    $id,
                    $livro['id_autor'],
                    $livro['titulo'],
                    $livro['isbn'],
                    $livro['ano_publicacao'],
                    $livro['editora'],
                    $livro['quantidade'],
                    $livro['descricao']
                );
                header('Location: index.php?rota=livros');
                exit;
            } catch (PDOException $e) {
                $erro = 'Não foi possível atualizar o livro. Verifique se o ISBN já está cadastrado.';
            }
        }
        $autores = $this->autorModel->listarTodos();
        require __DIR__ . '/../views/livros/formulario.php';
    }

    // Exclui um livro
    public function excluir() {
        $this->verificarAutenticacao();
        // A exclusão deve ser realizada por POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?rota=livros');
            exit;
        }
        $id = filter_var($_POST['id_livro'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=livros');
            exit;
        }
        try {
            $this->livroModel->excluir($id);
            header('Location: index.php?rota=livros');
            exit;
        } catch (PDOException $e) {
            // O banco pode impedir a exclusão se houver empréstimos
            header('Location: index.php?rota=livros&erro=exclusao');
            exit;
        }
    }
}