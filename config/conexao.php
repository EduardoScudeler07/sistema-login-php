<?php

class Conexao {

    private static $host = 'localhost';
    private static $dbname = 'sistema_login';
    private static $user = 'root';
    private static $pass = '';

    public static function conectar() {

        try {

            $conexao = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4",
                self::$user,
                self::$pass
            );

            return $conexao;

        } catch (PDOException $e) {
            die('Erro na conexão: ' . $e->getMessage());
        }

    }

}