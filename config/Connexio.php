<?php

class Connexio{
    private PDO $connexio;

    public function __construct()
    {
        $host = '127.0.0.1';
        $port = '3306';
        $dbname = 'prjf1_uriel_presas';
        $usuari = 'root';
        $contrasenya = '';

        try {
            $this->connexio = new PDO(
                "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                $usuari,
                $contrasenya
            );

            $this->connexio->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            die("Error de connexió: " . $e->getMessage());
        }
    }

    public function obtenirConnexio(): PDO
    {
        return $this->connexio;
    }
}
