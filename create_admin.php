<?php
session_start();
require_once 'config.php';

// Only allow this page to run once for security
$check_sql = "SELECT id FROM users WHERE role = 'admin'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
    die("Admin user already exists. Delete this file for security.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitize_input($_POST['full_name']);

    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (!is_strong_password($password)) {
        $error = "Password must be at least 8 characters with uppercase, lowercase, number and special character!";
    } else {
        $hashed_password = hash_password($password);
        
        $insert_sql = "INSERT INTO users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, 'admin')";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
        
        if ($insert_stmt->execute()) {
            $success = "Admin user created successfully! Username: $username";
            // Delete this file for security after creation
            // unlink(__FILE__);
        } else {
            $error = "Failed to create admin user: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin - AI Career Guidance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('images/photo3.jpg');
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-card {
            background: rgba(0, 20, 60, 0.9);
            color: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 500px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-card">
            <h2 class="text-center mb-4" style="color:#00e5ff;">Create Admin User</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <div class="text-center mt-3">
                    <a href="login.php" class="btn btn-success">Go to Login</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="full_name" value="System Administrator" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" value="admin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="admin@careerguidance.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                        <small class="text-muted">Use a strong password: Admin123!</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Admin User</button>
                </form>
                <div class="text-center mt-3">
                    <small class="text-muted">Delete this file after creating admin user for security.</small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>