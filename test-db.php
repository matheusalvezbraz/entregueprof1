<?php
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
    echo "✅ Conexão com o banco estabelecida!<br>";
    
    // Testar inserção
    try {
        $sql = "INSERT INTO products (name, price, category, stock) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute(['Teste Produto', 99.99, 'Teste', 10]);
        echo "✅ Inserção funcionou!<br>";
        
        // Testar seleção
        $sql = "SELECT * FROM products";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $products = $stmt->fetchAll();
        echo "✅ Seleção funcionou! Encontrados: " . count($products) . " produtos<br>";
        
    } catch (PDOException $e) {
        echo "❌ Erro na operação: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ Falha na conexão com o banco!";
}
?>