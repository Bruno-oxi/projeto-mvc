<?php
require_once __DIR__ .'/../models/EmprestimoModel.php';
require_once __DIR__ .'/../models/LivroModel.php';
require_once __DIR__ .'/../models/LeitorModel.php';

class EmprestimoController {
    private $emprestimoModel;
    private $livroModel;
    private $leitorModel;

    public function __construct() {
        $this->emprestimoModel = new EmprestimoModel();
        $this->livroModel = new LivroModel();
        $this->leitorModel = new LeitorModel();
    }

    // Verifica se o usuário está autenticado
    private function verificarAutenticacao() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?rota=logins');
            exit;
        }
    }

    // Verifica se uma data está no formato correto
    private function validarData($data) {
        $dataFormatada = DateTime::createFromFormat('!Y-m-d', $data);
        return $dataFormatada &&
               $dataFormatada->format('Y-m-d') === $data;
    }

    // Lista todos os empréstimos
    public function index() {
        $this->verificarAutenticacao();
        $emprestimos = $this->emprestimoModel->listarTodos();
        require __DIR__ . '/../views/emprestimos/tabela.php';
    }

    // Exibe o formulário e cadastra um empréstimo
    public function cadastrar() {
        $this->verificarAutenticacao();
        $erro = '';
        $emprestimo = [
            'id_livro' => '',
            'id_leitor' => '',
            'data_emprestimo' => date('Y-m-d'),
            'data_prevista' => ''
        ];
        // Busca os livros disponíveis e todos os leitores
        $livros = $this->livroModel->listarDisponiveis();
        $leitores = $this->leitorModel->listarTodos();
        // Verifica se o formulário foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idLivro = filter_var($_POST['id_livro'] ?? '', FILTER_VALIDATE_INT);
            $idLeitor = filter_var($_POST['id_leitor'] ?? '', FILTER_VALIDATE_INT);
            $dataPrevista = trim($_POST['data_prevista'] ?? '');
            $dataEmprestimo = date('Y-m-d');
            $emprestimo = [
                'id_livro' => $idLivro,
                'id_leitor' => $idLeitor,
                'data_emprestimo' => $dataEmprestimo,
                'data_prevista' => $dataPrevista
            ];
            // Valida os campos obrigatórios
            if ($idLivro === false || $idLivro < 1) {
                $erro = 'Selecione um livro válido.';
            } elseif ($idLeitor === false || $idLeitor < 1) {
                $erro = 'Selecione um leitor válido.';
            } elseif (!$this->validarData($dataPrevista)) {
                $erro = 'Informe uma data prevista de devolução válida.';
            } elseif ($dataPrevista < $dataEmprestimo) {
                $erro = 'A data prevista não pode ser anterior à data do empréstimo.';
            } else {
                // Verifica se o leitor existe
                $leitor = $this->leitorModel->buscarPorId($idLeitor);
                if (!$leitor) {
                    $erro = 'O leitor selecionado não existe.';
                } else {
                    try {
                        $this->emprestimoModel->cadastrar(
                            $idLivro,
                            $idLeitor,
                            $dataEmprestimo,
                            $dataPrevista
                        );
                        header('Location: index.php?rota=emprestimos');
                        exit;
                    } catch (RuntimeException $e) {
                        $erro = $e->getMessage();
                    } catch (PDOException $e) {
                        $erro = 'Não foi possível registrar o empréstimo.';
                    }
                }
            }
            // Atualiza a lista de livros disponíveis
            $livros = $this->livroModel->listarDisponiveis();
        }
        require __DIR__ . '/../views/emprestimos/formulario.php';
    }

    // Registra a devolução de um livro
    public function devolver() {
        $this->verificarAutenticacao();
        // A devolução deve ser realizada por POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?rota=emprestimos');
            exit;
        }
        $id = filter_var($_POST['id_emprestimo'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            header('Location: index.php?rota=emprestimos');
            exit;
        }
        // Busca o empréstimo
        $emprestimo = $this->emprestimoModel->buscarPorId($id);
        // Verifica se o empréstimo existe
        if (!$emprestimo) {
            header('Location: index.php?rota=emprestimos');
            exit;
        }
        // Verifica se o livro já foi devolvido
        if ($emprestimo['data_devolucao'] !== null) {
            header('Location: index.php?rota=emprestimos&erro=devolucao');
            exit;
        }
        try {
            // Registra a data atual como data de devolução
            $dataDevolucao = date('Y-m-d');
            $this->emprestimoModel->registrarDevolucao(
                $id,
                $dataDevolucao
            );
            header('Location: index.php?rota=emprestimos');
            exit;
        } catch (PDOException $e) {
            header('Location: index.php?rota=emprestimos&erro=devolucao');
            exit;
        }
    }
}