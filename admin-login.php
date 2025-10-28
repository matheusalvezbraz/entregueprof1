<?php
// admin-login.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM admins WHERE username = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    if ($stmt->rowCount() == 1) {
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verificar senha (em produção, usar password_verify)
        if ($password === 'admin123' || password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['name'];
            
            header('Location: admin-dashboard.php');
            exit;
        }
    }
    
    $error = "Credenciais inválidas!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GameStore</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .admin-login-page {
            background: linear-gradient(135deg, rgba(15, 15, 27, 0.9), rgba(58, 134, 255, 0.7));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        
        .admin-login-container {
            background: rgba(15, 15, 27, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 50px;
            width: 100%;
            max-width: 450px;
            border: 1px solid rgba(58, 134, 255, 0.3);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            text-align: center;
        }
        
        .admin-logo h1 {
            font-size: 2.8rem;
            background: linear-gradient(90deg, #3a86ff, #83aaff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .admin-logo span {
            color: #ff5555;
        }
        
        .login-error {
            background: rgba(255, 85, 85, 0.1);
            border: 1px solid rgba(255, 85, 85, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            color: #ff5555;
            display: <?php echo isset($error) ? 'block' : 'none'; ?>;
        }
    </style>
</head>
<body>
    <main class="admin-login-page">
        <div class="admin-login-container">
            <div class="admin-logo">
                <h1>Game<span>Store</span> Admin</h1>
                <p>Painel de Administração</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="login-error">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="admin-form">
                <div class="form-group">
                    <label for="admin-username">Usuário Administrativo</label>
                    <input type="text" id="admin-username" name="username" required value="admin">
                </div>
                
                <div class="form-group">
                    <label for="admin-password">Senha de Acesso</label>
                    <input type="password" id="admin-password" name="password" required value="admin123">
                </div>
                
                <button type="submit" class="btn auth-btn">Acessar Painel</button>
            </form>
            
            <div class="back-to-store">
                <a href="index.php"><i class="fas fa-arrow-left"></i> Voltar para a Loja</a>
            </div>
        </div>
    </main>
</body>
</html>