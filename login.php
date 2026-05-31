<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if ($role === 'admin') {
        // Admin login
        $sql = "SELECT * FROM users WHERE username = ? AND role = 'admin'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                
                // Update last login
                $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();
                
                header("Location: admin.php");
                exit();
            }
        }
        $error = "Invalid admin credentials!";
    } else {
        // User/Student login
        $sql = "SELECT * FROM users WHERE username = ? AND role = 'student'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                
                // Update last login
                $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();
                
                header("Location: student.php");
                exit();
            }
        }
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AI Career Guidance - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background: url('images/photo3.jpg');
      background-size:cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      font-family: 'Poppins', sans-serif;
    }
    .navbar { background: rgba(0, 20, 60, 0.9); }
    .login-card {
      background: rgba(0, 20, 60, 0.85);
      color: white;
      border-radius: 15px;
      padding: 30px;
      max-width: 420px;
      margin: auto;
      margin-top: 120px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    .login-card h2 { text-align: center; margin-bottom: 20px; color: #00e5ff; }
    .form-label { font-weight: 600; color: #fff; }
    .form-control { border-radius: 8px; }
    .btn-custom { background-color: #00e5ff; color: #001433; font-weight: 600; width: 100%; }
    .btn-custom:hover { background-color: #00b8cc; color: white; }
    .remember { color: #f0f8ff; }
    .footer { margin-top: auto; background: rgba(0, 20, 60, 0.9); color: white; text-align: center; padding: 15px; }
    .alert { margin-bottom: 20px; }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">AI Career Guidance</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="student.php">Students</a></li>
          <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link active" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Login Card -->
  <div class="container">
    <div class="login-card">
      <h2>Login</h2>
      
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>
      
      <form method="POST" action="login.php">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" name="username" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password" required>
        </div>
        
        <div class="d-grid gap-2 mt-3">
          <button type="submit" name="role" value="student" class="btn btn-custom">Login as User</button>
          <button type="submit" name="role" value="admin" class="btn btn-custom">Login as Admin</button>
        </div>
        
        <div class="text-center mt-3">
          <a href="register.php" style="color: #00e5ff;">Don't have an account? Register here</a>
        </div>
      </form>
    </div>
  </div>

  <div class="footer">
    <p>© 2025 Career Guidance Project</p>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>