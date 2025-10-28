<?php
// debug-db.php
echo "<h3>🔍 Diagnóstico do Banco de Dados</h3>";

// Testar conexão básica
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conectado ao MySQL<br>";
    
    // Listar bancos de dados
    $stmt = $pdo->query("SHOW DATABASES");
    $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h4>Bancos de dados encontrados:</h4>";
    foreach ($databases as $db) {
        echo "- $db<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Erro MySQL: " . $e->getMessage() . "<br>";
}

// Testar seu config.php
echo "<h4>Testando config.php:</h4>";
class Database {
    private $host = "localhost";
    private $db_name = "gamestore";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
            echo "✅ Conectado ao banco 'gamestore'<br>";
            
            // Testar se tabelas existem
            $stmt = $this->conn->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (empty($tables)) {
                echo "❌ Nenhuma tabela encontrada no banco 'gamestore'<br>";
            } else {
                echo "<h4>Tabelas encontradas em 'gamestore':</h4>";
                foreach ($tables as $table) {
                    echo "- $table<br>";
                }
            }
            
        } catch(PDOException $exception) {
            echo "❌ Erro ao conectar em 'gamestore': " . $exception->getMessage() . "<br>";
            
            // Tentar conectar sem especificar banco
            try {
                $this->conn = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
                echo "✅ Conectado ao MySQL (sem banco específico)<br>";
            } catch(PDOException $e2) {
                echo "❌ Erro geral MySQL: " . $e2->getMessage() . "<br>";
            }
        }
        return $this->conn;
    }
}

$database = new Database();
$db = $database->getConnection();
?>