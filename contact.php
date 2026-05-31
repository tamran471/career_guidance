<?php
require_once 'auth_check.php';
require_once 'config.php';
check_student(); // Only logged-in students can access contact page

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $message = sanitize_input($_POST['message']);
    $user_id = $_SESSION['user_id'];

    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        $_SESSION['contact_error'] = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['contact_error'] = "Invalid email format!";
    } else {
        // Save contact message to database
        try {
            $sql = "INSERT INTO contact_messages (name, email, message, submitted_at) VALUES (?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $name, $email, $message);
            
            if ($stmt->execute()) {
                $_SESSION['contact_success'] = "Thank you for your message! We'll get back to you soon.";
                // Clear form
                $_POST = array();
            } else {
                $_SESSION['contact_error'] = "Failed to send message. Please try again.";
            }
        } catch (Exception $e) {
            $_SESSION['contact_error'] = "System error. Please try again later.";
        }
    }
    
    // Redirect to avoid form resubmission
    header("Location: contact.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - AI Career Guidance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: url('images/photo3.jpg');
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      width: 100%;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      font-family: 'Poppins', sans-serif;
      color: white;
    }
    .navbar {
      background: rgba(0, 15, 50, 0.9);
      backdrop-filter: blur(6px);
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    .navbar-brand {
      color: #00e5ff !important;
      font-weight: 700;
    }
    .nav-link {
      color: #dcefff !important;
      transition: 0.3s;
    }
    .nav-link:hover, .nav-link.active {
      color: #00e5ff !important;
    }

    .contact-box {
      background: rgba(0, 20, 60, 0.85);
      border-radius: 20px;
      padding: 40px;
      max-width: 800px;
      margin: 120px auto;
      backdrop-filter: blur(8px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    }
    .contact-box h2 {
      text-align: center;
      color: #00e5ff;
      font-weight: 700;
      margin-bottom: 30px;
    }

    .form-control {
      background-color: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.3);
      color: white;
    }

    .form-control:focus {
      box-shadow: 0 0 8px #00e5ff;
      border-color: #00e5ff;
    }

    .btn-custom {
      width: 100%;
      background-color: #00e5ff;
      color: #001433;
      font-weight: 600;
      border-radius: 8px;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #00bcd4;
      color: white;
      transform: scale(1.03);
      box-shadow: 0 0 15px #00e5ff;
    }

    .footer {
      margin-top: auto;
      background: rgba(0, 15, 50, 0.9);
      text-align: center;
      color: #cce7ff;
      padding: 15px;
    }
    .footer span {
      color: #00e5ff;
      font-weight: 600;
    }
  </style>
</head>

<body>

  <!-- ✅ NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">AI Career Guidance</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="student.php">Student</a></li>
          <li class="nav-item"><a class="nav-link" href="learn.php">Learn</a></li>
          <li class="nav-item"><a class="nav-link" href="howtouse.php">How to Use</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
          <?php if (isset($_SESSION['username'])): ?>
            <li class="nav-item">
              <a class="nav-link disabled" style="color:#00e5ff !important;">
                👤 <?php echo htmlspecialchars($_SESSION['username']); ?>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="logout.php">Logout</a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Login</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ✅ CONTACT FORM -->
  <div class="contact-box">
    <h2>Get in Touch</h2>
    
    <?php if (isset($_SESSION['contact_error'])): ?>
      <div class="alert alert-danger">
        <?php 
        echo $_SESSION['contact_error']; 
        unset($_SESSION['contact_error']);
        ?>
      </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['contact_success'])): ?>
      <div class="alert alert-success">
        <?php 
        echo $_SESSION['contact_success']; 
        unset($_SESSION['contact_success']);
        ?>
      </div>
    <?php endif; ?>
    
    <form method="POST" action="contact.php">
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" placeholder="Your full name" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" placeholder="Your email address" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea class="form-control" name="message" rows="4" placeholder="Type your message here..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
      </div>
      <button type="submit" class="btn btn-custom">Send Message</button>
    </form>
  </div>

  <footer class="footer">
    <p>© 2025 Career Guidance Project</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>