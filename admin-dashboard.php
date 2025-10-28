<?php
// admin-dashboard.php
require_once 'config.php';

// Verificar se o admin está logado
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin-login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Estatísticas
$stats = [];
$queries = [
    'total_products' => "SELECT COUNT(*) as total FROM products",
    'total_users' => "SELECT COUNT(*) as total FROM users",
    'total_orders' => "SELECT COUNT(*) as total FROM orders",
    'total_revenue' => "SELECT SUM(total) as total FROM orders WHERE status = 'completed'",
    'recent_orders' => "SELECT * FROM orders ORDER BY order_date DESC LIMIT 5"
];

foreach ($queries as $key => $sql) {
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $stats[$key] = $key === 'recent_orders' ? $stmt->fetchAll(PDO::FETCH_ASSOC) : $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .admin-header {
            background: rgba(15, 15, 27, 0.95);
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        
        .admin-content {
            margin-top: 80px;
            padding: 30px 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: rgba(15, 15, 27, 0.7);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="admin-nav">
                <div class="admin-logo">
                    <h2>GameStore Admin</h2>
                </div>
                <nav>
                    <ul class="admin-menu">
                        <li><a href="admin-dashboard.php" class="active">Dashboard</a></li>
                        <li><a href="admin-products.php">Produtos</a></li>
                        <li><a href="admin-orders.php">Pedidos</a></li>
                        <li><a href="admin-users.php">Usuários</a></li>
                    </ul>
                </nav>
                <div class="admin-user">
                    <span><?php echo $_SESSION['admin_name']; ?></span>
                    <a href="admin-logout.php" class="btn logout-btn">Sair</a>
                </div>
            </div>
        </div>
    </header>

    <main class="admin-content container">
        <div class="page-title">
            <h1>Dashboard</h1>
            <p>Visão geral da sua loja</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-number"><?php echo $stats['total_orders']; ?></div>
                <div class="stat-label">Vendas Totais</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-gamepad"></i></div>
                <div class="stat-number"><?php echo $stats['total_products']; ?></div>
                <div class="stat-label">Produtos Cadastrados</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                <div class="stat-label">Usuários Registrados</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-number">R$ <?php echo number_format($stats['total_revenue'] ?: 0, 2, ',', '.'); ?></div>
                <div class="stat-label">Faturamento Total</div>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h3>Pedidos Recentes</h3>
            <?php if (!empty($stats['recent_orders'])): ?>
                <?php foreach ($stats['recent_orders'] as $order): ?>
                    <div class="order-item">
                        <div class="order-info">
                            <div class="order-id">Pedido #<?php echo $order['id']; ?></div>
                            <div class="order-customer"><?php echo $order['customer_name']; ?></div>
                        </div>
                        <div class="order-amount">R$ <?php echo number_format($order['total'], 2, ',', '.'); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum pedido recente</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>