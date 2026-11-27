<?php
class Database {
    private static $conexao = null;
    public static function conectar() {
        if (self::$conexao === null) {
            $host = 'localhost';
            $db = 'biblioteca';
            $user = 'root';
            $pass = '';
            $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            try {
                self::$conexao = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                error_log("Falha na conexão: " . $e->getMessage());
                exit("Erro interno: Não foi possível conectar ao banco de dados.");
            }
        }
        return self::$conexao;
    }
}
?>