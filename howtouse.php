<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>How to Use - AI Career Guidance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: url('images/photo3.jpg');
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      background: rgba(0, 20, 60, 0.9);
    }

    .content-box {
      background: rgba(0, 20, 60, 0.85);
      color: white;
      border-radius: 15px;
      padding: 40px;
      max-width: 800px;
      margin: auto;
      margin-top: 120px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .content-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #00e5ff;
    }

    ol {
      font-size: 18px;
      line-height: 1.8;
      color: #f0f8ff;
    }

    .btn-custom {
      display: block;
      width: 200px;
      margin: 25px auto 0;
      padding: 10px;
      background-color: #00e5ff;
      color: #001433;
      font-weight: 600;
      text-align: center;
      text-decoration: none;
      border-radius: 5px;
    }

    .btn-custom:hover {
      background-color: #00b8cc;
      color: white;
    }

    .footer {
      margin-top: auto;
      background: rgba(0, 20, 60, 0.9);
      color: white;
      text-align: center;
      padding: 15px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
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
          <li class="nav-item"><a class="nav-link active" href="howtouse.php">How to Use</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a id="loginLink" class="nav-link" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="container">
    <div class="content-box">
      <h2>How to Use the System</h2>
      <ol>
        <li>Go to the <b>Home Page</b> and click on <i>Get Started</i>.</li>
        <li>If you are a <b>Student</b>, choose <i>Login as User</i>.</li>
        <li>Fill in your <b>skills, interests, and academic background</b> in the questionnaire.</li>
        <li>Click <b>Submit</b> to see your personalized career suggestions.</li>
        <li>If you are an <b>Admin</b>, choose <i>Login as Admin</i> to manage student records.</li>
      </ol>
      <a href="index.php" class="btn-custom">Back to Home</a>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>© 2025 Career Guidance Project</p>
  </div>

  <!-- Logout Confirmation Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background: rgba(0,20,60,0.95); color:white;">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Logout</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to logout?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button id="confirmLogout" type="button" class="btn btn-danger">Logout</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ✅ Single Clean Script -->
  <script>
    document.addEventListener("DOMContentLoaded", function(){
      const username = localStorage.getItem("username");
      if(username){
        const nav = document.querySelector(".navbar-nav");
        document.getElementById("loginLink")?.classList.add("d-none");

        // Username Display
        const userItem = document.createElement("li");
        userItem.classList = "nav-item";
        userItem.innerHTML = `<a class="nav-link disabled" style="color:#00e5ff !important;">👤 ${username}</a>`;
        nav.appendChild(userItem);

        // Logout
        const logoutItem = document.createElement("li");
        logoutItem.classList = "nav-item";
        logoutItem.innerHTML = `<a class="nav-link" href="#" id="logoutBtn">Logout</a>`;
        nav.appendChild(logoutItem);

        document.getElementById("logoutBtn").addEventListener("click", function(e){
          e.preventDefault();
          new bootstrap.Modal(document.getElementById("logoutModal")).show();
        });
      }

      // Confirm Logout
      document.getElementById("confirmLogout")?.addEventListener("click", function(){
        localStorage.removeItem("username");
        localStorage.removeItem("role");
        window.location.href = "login.php";
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
