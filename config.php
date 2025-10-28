<?php
// config.php
class Database {
    private $host = "localhost";
    private $db_name = "gamestore";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        // Primeiro tenta conectar sem especificar o banco
        try {
            $this->conn = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Verifica se o banco existe, se não, cria
            $this->conn->exec("CREATE DATABASE IF NOT EXISTS $this->db_name");
            $this->conn->exec("USE $this->db_name");
            
        } catch(PDOException $exception) {
            // Se falhar, tenta conectar diretamente
            try {
                $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch(PDOException $e) {
                echo "Erro de conexão: " . $e->getMessage();
                exit;
            }
        }
        
        return $this->conn;
    }
}

session_start();

function debug($data) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}
?>