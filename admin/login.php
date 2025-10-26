<?php
session_start();
include '../config/db.php';

if (isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']);

    $result = $conn->query("SELECT * FROM admin WHERE username='$username' AND password='$password'");
    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Natera Properti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .login-container {
      max-width: 450px;
      width: 100%;
      padding: 20px;
    }
    
    .login-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      overflow: hidden;
    }
    
    .login-header {
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      color: white;
      padding: 40px 30px;
      text-align: center;
    }
    
    .login-header i {
      font-size: 3.5rem;
      margin-bottom: 15px;
      display: block;
    }
    
    .login-header h3 {
      margin: 0;
      font-weight: 700;
      font-size: 1.8rem;
    }
    
    .login-header p {
      margin: 8px 0 0 0;
      opacity: 0.9;
      font-size: 0.95rem;
    }
    
    .login-body {
      padding: 40px 30px;
    }
    
    .form-group {
      margin-bottom: 25px;
    }
    
    .form-label {
      font-weight: 600;
      color: #374151;
      margin-bottom: 8px;
      font-size: 0.95rem;
    }
    
    .form-control {
      border: 2px solid #e5e7eb;
      border-radius: 10px;
      padding: 14px 18px;
      font-size: 1rem;
      transition: all 0.3s;
    }
    
    .form-control:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }
    
    .input-icon {
      position: relative;
    }
    
    .input-icon i {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: 1.1rem;
    }
    
    .input-icon .form-control {
      padding-left: 50px;
    }
    
    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      border: none;
      padding: 15px;
      border-radius: 10px;
      color: white;
      font-weight: 600;
      font-size: 1.05rem;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .btn-login:hover {
      background: linear-gradient(135deg, #1d4ed8, #1e40af);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    
    .alert {
      border-radius: 10px;
      border: none;
      padding: 15px;
      margin-bottom: 25px;
    }
    
    .alert-danger {
      background: #fef2f2;
      color: #dc2626;
      border-left: 4px solid #dc2626;
    }
    
    .login-footer {
      text-align: center;
      padding: 20px;
      background: #f9fafb;
      color: #6b7280;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <i class="fas fa-building"></i>
        <h3>Natera Properti</h3>
        <p>Admin Dashboard Login</p>
      </div>
      
      <div class="login-body">
        <?php if(isset($error)): ?>
          <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> <?= $error ?>
          </div>
        <?php endif; ?>
        
        <form method="POST">
          <div class="form-group">
            <label class="form-label">
              <i class="fas fa-user"></i> Username
            </label>
            <div class="input-icon">
              <i class="fas fa-user"></i>
              <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">
              <i class="fas fa-lock"></i> Password
            </label>
            <div class="input-icon">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
          </div>
          
          <button type="submit" name="login" class="btn btn-login">
            <i class="fas fa-sign-in-alt"></i> Login
          </button>
        </form>
      </div>
      
      <div class="login-footer">
        <i class="fas fa-shield-alt"></i> Secure Admin Area
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>