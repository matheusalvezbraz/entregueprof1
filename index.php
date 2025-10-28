<?php
// index.php
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// Buscar produtos
$sql = "SELECT * FROM products ORDER BY id DESC LIMIT 8";
$stmt = $db->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Contar itens do carrinho
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore - Compre jogos digitais</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <a href="index.php"><h1>Game<span>Store</span></h1></a>
            </div>
            <nav>
                <ul>
                    <li><a href="index-php">Início</a></li>
                    <li><a href="buy-php">Comprar Jogos</a></li>
                    <li><a href="about-php">Sobre</a></li>
                    <li><a href="support-php">Suporte</a></li>
                    <li><a href="admin-login.php" style="color: #ff5555;"><i class="fas fa-lock"></i> Admin</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <a href="cart.php" class="cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-count"><?php echo $cart_count; ?></span>
                </a>
                <div class="auth-buttons">
                    <a href="login.php" class="btn login-btn">Login</a>
                    <a href="register.php" class="btn register-btn">Cadastre-se</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="popular-games">
            <div class="container">
                <h2>Jogos Populares</h2>
                <div class="games-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="game-card" onclick="window.location.href='product.php?id=<?php echo $product['id']; ?>'">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                        <h3><?php echo $product['name']; ?></h3>
                        <p>R$ <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-logo">
                <h2>Game<span>Store</span></h2>
                <p>© 2023 GameStore. Todos os direitos reservados.</p>
            </div>
            <div class="footer-links">
                <h3>Links</h3>
                <ul>
                    <li><a href="#">Termos de Serviço</a></li>
                    <li><a href="#">Política de Privacidade</a></li>
                    <li><a href="support.php">FAQ</a></li>
                    <li><a href="support.php">Contato</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h3>Redes Sociais</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-discord"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>