<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('images/photo3.jpg');
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .error-container {
            background: rgba(0, 20, 60, 0.9);
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            max-width: 500px;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h2 style="color: #ff6b6b;">⚠ Access Denied</h2>
        <p>You don't have permission to access this page.</p>
        <a href="index.php" class="btn btn-primary">Go Home</a>
        <a href="login.php" class="btn btn-outline-light">Login</a>
    </div>
</body>
</html>