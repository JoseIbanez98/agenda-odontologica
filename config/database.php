<?php
class Database {
    private $host = "localhost";
    private $db = "agenda_odontologica";
    private $user = "root";
    private $pass = "";

    public function connect() {
        try {
            return new PDO(
                "mysql:host={$this->host};dbname={$this->db}",
                $this->user,
                $this->pass
            );
        } catch (PDOException $e) {
            die("Error DB: " . $e->getMessage());
        }
    }
}