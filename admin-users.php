<?php
// admin-users.php
require_once 'config.php';

// Verificar se o admin está logado
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin-login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

$message = '';
$message_type = '';

// Processar formulário de adicionar/editar usuário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id = $_POST['id'] ?? null;
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $status = trim($_POST['status']);
        $password = trim($_POST['password']);

        // Validar campos obrigatórios
        if (empty($name) || empty($email) || empty($status)) {
            throw new Exception("Preencha todos os campos obrigatórios!");
        }

        // Validar email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email inválido!");
        }

        if ($id) {
            // EDITAR usuário existente
            // Verificar se email já existe em outro usuário
            $check_sql = "SELECT id FROM users WHERE email = ? AND id != ?";
            $check_stmt = $db->prepare($check_sql);
            $check_stmt->execute([$email, $id]);
            
            if ($check_stmt->rowCount() > 0) {
                throw new Exception("Já existe um usuário com este email!");
            }

            if (!empty($password)) {
                // Atualizar com nova senha
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET name = ?, email = ?, phone = ?, status = ?, password = ? WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$name, $email, $phone, $status, $hashed_password, $id]);
            } else {
                // Manter senha atual
                $sql = "UPDATE users SET name = ?, email = ?, phone = ?, status = ? WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$name, $email, $phone, $status, $id]);
            }
            $message = "Usuário atualizado com sucesso!";
            
        } else {
            // ADICIONAR novo usuário
            // Verificar se email já existe
            $check_sql = "SELECT id FROM users WHERE email = ?";
            $check_stmt = $db->prepare($check_sql);
            $check_stmt->execute([$email]);
            
            if ($check_stmt->rowCount() > 0) {
                throw new Exception("Já existe um usuário com este email!");
            }

            // Validar senha para novo usuário
            if (empty($password)) {
                throw new Exception("Senha é obrigatória para novo usuário!");
            }

            // Inserir novo usuário
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, phone, status, password) VALUES (?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$name, $email, $phone, $status, $hashed_password]);
            $message = "Usuário adicionado com sucesso!";
        }
        
        $message_type = 'success';
        
        // Redirecionar para evitar reenvio do formulário
        header('Location: admin-users.php?message=' . urlencode($message) . '&type=' . $message_type);
        exit;
        
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'error';
    }
}

// Processar exclusão de usuário
if (isset($_GET['delete'])) {
    try {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$_GET['delete']]);
        $message = "Usuário excluído com sucesso!";
        $message_type = 'success';
        
        header('Location: admin-users.php?message=' . urlencode($message) . '&type=' . $message_type);
        exit;
        
    } catch (PDOException $e) {
        $message = "Erro ao excluir usuário: " . $e->getMessage();
        $message_type = 'error';
    }
}

// Verificar mensagens via GET
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'success';
}

// Buscar usuários
try {
    $sql = "SELECT * FROM users ORDER BY id DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $users = [];
    $message = "Erro ao carregar usuários: " . $e->getMessage();
    $message_type = 'error';
}

// Buscar usuário para edição
$edit_user = null;
if (isset($_GET['edit'])) {
    try {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$_GET['edit']]);
        $edit_user = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Erro ao carregar usuário: " . $e->getMessage();
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore - Gerenciar Usuários</title>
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
        
        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-logo h2 {
            background: linear-gradient(90deg, #3a86ff, #83aaff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.5rem;
        }
        
        .admin-menu {
            display: flex;
            list-style: none;
            gap: 20px;
        }
        
        .admin-menu a {
            color: var(--text-color);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
        }
        
        .admin-menu a:hover, .admin-menu a.active {
            background: rgba(58, 134, 255, 0.2);
            color: var(--primary-color);
        }
        
        .admin-content {
            margin-top: 80px;
            padding: 30px;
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
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        table th {
            background-color: #f8f9fa;
        }
        
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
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
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
                        <li><a href="admin-products.php">Produtos</a></li>
                        <li><a href="admin-orders.php">Pedidos</a></li>
                        <li><a href="admin-users.php" class="active">Usuários</a></li>
                    </ul>
                </nav>
                <div class="admin-user">
                    <span>Olá, <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                    <a href="admin-logout.php" class="btn btn-danger">Sair</a>
                </div>
            </div>
        </div>
    </header>

    <main class="admin-content">
        <div class="page-header">
            <h1>Gerenciar Usuários</h1>
            <button class="btn btn-primary" onclick="openModal()">Adicionar Usuário</button>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Status</th>
                    <th>Data Registro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Nenhum usuário cadastrado</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                        <td>
                            <span style="color: <?php echo $user['status'] === 'active' ? 'green' : 'red'; ?>;">
                                <?php echo $user['status'] === 'active' ? 'Ativo' : 'Inativo'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($user['registration_date'])); ?></td>
                        <td>
                            <a href="?edit=<?php echo $user['id']; ?>" class="btn btn-primary">Editar</a>
                            <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger" 
                               onclick="return confirm('Tem certeza?')">Excluir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>

    <!-- Modal -->
    <div id="userModal" class="modal" style="<?php echo $edit_user ? 'display: block;' : ''; ?>">
        <div class="modal-content">
            <h2><?php echo $edit_user ? 'Editar Usuário' : 'Adicionar Usuário'; ?></h2>
            
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $edit_user['id'] ?? ''; ?>">
                
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" name="name" value="<?php echo $edit_user['name'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo $edit_user['email'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Telefone:</label>
                    <input type="text" name="phone" value="<?php echo $edit_user['phone'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Status:</label>
                    <select name="status" required>
                        <option value="active" <?php echo ($edit_user['status'] ?? '') == 'active' ? 'selected' : ''; ?>>Ativo</option>
                        <option value="inactive" <?php echo ($edit_user['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inativo</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Senha:</label>
                    <input type="password" name="password" 
                           placeholder="<?php echo $edit_user ? 'Deixe em branco para manter atual' : 'Digite a senha'; ?>"
                           <?php echo !$edit_user ? 'required' : ''; ?>>
                </div>
                
                <div style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <button type="button" onclick="closeModal()" class="btn btn-danger">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('userModal').style.display = 'block';
            // Limpar formulário
            document.querySelector('#userModal form').reset();
            document.querySelector('#userModal h2').textContent = 'Adicionar Usuário';
            document.querySelector('#userModal input[name="id"]').value = '';
        }
        
        function closeModal() {
            document.getElementById('userModal').style.display = 'none';
            window.location.href = 'admin-users.php';
        }
        
        window.onclick = function(event) {
            if (event.target === document.getElementById('userModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>