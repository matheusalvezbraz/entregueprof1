<?php
// admin-products.php
require_once 'config.php';

// Verificar se o admin está logado
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin-login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

$message = '';
$message_type = '';

// Processar formulário de adicionar/editar produto
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name'])) {
    try {
        $id = $_POST['id'] ?? null;
        $name = trim($_POST['name']);
        $price = floatval($_POST['price']);
        $category = trim($_POST['category']);
        $stock = intval($_POST['stock']);
        $description = trim($_POST['description']);
        $image = trim($_POST['image']);

        if ($id) {
            // Atualizar produto existente
            $sql = "UPDATE products SET name = ?, price = ?, category = ?, stock = ?, description = ?, image = ? WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$name, $price, $category, $stock, $description, $image, $id]);
            $message = "Produto atualizado com sucesso!";
        } else {
            // Inserir novo produto
            $sql = "INSERT INTO products (name, price, category, stock, description, image) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$name, $price, $category, $stock, $description, $image]);
            $message = "Produto adicionado com sucesso!";
        }
        $message_type = 'success';
        
    } catch (PDOException $e) {
        $message = "Erro ao salvar produto: " . $e->getMessage();
        $message_type = 'error';
    }
}

// Processar exclusão de produto
if (isset($_GET['delete'])) {
    try {
        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$_GET['delete']]);
        $message = "Produto excluído com sucesso!";
        $message_type = 'success';
        
        // Redirecionar para remover o parâmetro delete da URL
        header('Location: admin-products.php?message=' . urlencode($message) . '&type=' . $message_type);
        exit;
    } catch (PDOException $e) {
        $message = "Erro ao excluir produto: " . $e->getMessage();
        $message_type = 'error';
    }
}

// Verificar mensagens via GET (após redirecionamento)
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'success';
}

// Buscar produtos
try {
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $products = [];
    $message = "Erro ao carregar produtos: " . $e->getMessage();
    $message_type = 'error';
}

// Buscar produto para edição
$edit_product = null;
if (isset($_GET['edit'])) {
    try {
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$_GET['edit']]);
        $edit_product = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Erro ao carregar produto: " . $e->getMessage();
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore - Gerenciar Produtos</title>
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
        
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
        }
        
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 20px;
            width: 90%;
            max-width: 500px;
            border-radius: 10px;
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
                        <li><a href="admin-dashboard.php">Dashboard</a></li>
                        <li><a href="admin-products.php" class="active">Produtos</a></li>
                        <li><a href="admin-orders.php">Pedidos</a></li>
                        <li><a href="admin-users.php">Usuários</a></li>
                    </ul>
                </nav>
                <div class="admin-user">
                    <span><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                    <a href="admin-logout.php" class="btn logout-btn">Sair</a>
                </div>
            </div>
        </div>
    </header>

    <main class="admin-content container">
        <div class="page-header">
            <div class="page-title">
                <h1>Gerenciar Produtos</h1>
                <p>Adicione, edite ou remova produtos da loja</p>
            </div>
            <button class="btn add-product-btn" onclick="openModal()">
                <i class="fas fa-plus"></i> Adicionar Produto
            </button>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="products-table-container">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Categoria</th>
                        <th>Estoque</th>
                        <th>Imagem</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px;">
                                Nenhum produto cadastrado
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                            <td>R$ <?php echo number_format($product['price'], 2, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td>
                                <?php if ($product['image']): ?>
                                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <?php else: ?>
                                    <span>Sem imagem</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="?edit=<?php echo $product['id']; ?>" class="action-btn edit-btn">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="?delete=<?php echo $product['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                                        <i class="fas fa-trash"></i> Excluir
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal para adicionar/editar produto -->
    <div id="productModal" class="modal" style="<?php echo $edit_product ? 'display: block;' : ''; ?>">
        <div class="modal-content">
            <div class="modal-header">
                <h2><?php echo $edit_product ? 'Editar Produto' : 'Adicionar Produto'; ?></h2>
                <button onclick="closeModal()" class="close-modal">&times;</button>
            </div>
            
            <form method="POST" class="modal-form">
                <input type="hidden" name="id" value="<?php echo $edit_product['id'] ?? ''; ?>">
                
                <div class="form-group">
                    <label for="productName">Nome do Produto</label>
                    <input type="text" id="productName" name="name" value="<?php echo $edit_product['name'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="productPrice">Preço (R$)</label>
                    <input type="number" id="productPrice" name="price" step="0.01" min="0" value="<?php echo $edit_product['price'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="productCategory">Categoria</label>
                    <select id="productCategory" name="category" required>
                        <option value="">Selecione uma categoria</option>
                        <option value="Battle Royale" <?php echo ($edit_product['category'] ?? '') == 'Battle Royale' ? 'selected' : ''; ?>>Battle Royale</option>
                        <option value="Sandbox" <?php echo ($edit_product['category'] ?? '') == 'Sandbox' ? 'selected' : ''; ?>>Sandbox</option>
                        <option value="Ação" <?php echo ($edit_product['category'] ?? '') == 'Ação' ? 'selected' : ''; ?>>Ação</option>
                        <option value="FPS" <?php echo ($edit_product['category'] ?? '') == 'FPS' ? 'selected' : ''; ?>>FPS</option>
                        <option value="Esportes" <?php echo ($edit_product['category'] ?? '') == 'Esportes' ? 'selected' : ''; ?>>Esportes</option>
                        <option value="RPG" <?php echo ($edit_product['category'] ?? '') == 'RPG' ? 'selected' : ''; ?>>RPG</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="productStock">Estoque</label>
                    <input type="number" id="productStock" name="stock" min="0" value="<?php echo $edit_product['stock'] ?? '0'; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="productDescription">Descrição</label>
                    <textarea id="productDescription" name="description" rows="4"><?php echo $edit_product['description'] ?? ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="productImage">URL da Imagem</label>
                    <input type="text" id="productImage" name="image" value="<?php echo $edit_product['image'] ?? ''; ?>" placeholder="ex: nome-da-imagem.jpg">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn auth-btn">
                        <i class="fas fa-save"></i> <?php echo $edit_product ? 'Atualizar' : 'Salvar'; ?> Produto
                    </button>
                    <button type="button" onclick="closeModal()" class="btn logout-btn">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('productModal').style.display = 'block';
            // Limpar formulário ao abrir para adicionar novo
            document.querySelector('#productModal form').reset();
            document.querySelector('#productModal h2').textContent = 'Adicionar Produto';
            document.querySelector('#productModal input[name="id"]').value = '';
        }
        
        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
            // Redirecionar para remover parâmetros da URL
            window.location.href = 'admin-products.php';
        }
        
        // Fechar modal ao clicar fora
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                closeModal();
            }
        }
        
        // Se estiver editando, manter o modal aberto
        <?php if ($edit_product): ?>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('productModal').style.display = 'block';
        });
        <?php endif; ?>
    </script>
</body>
</html>