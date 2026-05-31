<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - AI Career Guidance</title>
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
      color: white;
      font-family: 'Poppins', sans-serif;
    }

    .navbar {
      background: rgba(0, 15, 50, 0.9);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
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

    .about-section {
      background: rgba(0, 20, 60, 0.85);
      padding: 45px;
      border-radius: 20px;
      max-width: 950px;
      margin: 120px auto;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    }

    .about-section h2 {
      color: #00e5ff;
      margin-bottom: 20px;
      font-weight: 700;
    }

    .about-section p {
      font-size: 17px;
      color: #e0f7fa;
      line-height: 1.8;
      text-align: justify;
    }

    .footer {
      background: rgba(0, 15, 50, 0.9);
      text-align: center;
      padding: 15px;
      color: #cce7ff;
      margin-top: auto;
    }

    .footer span {
      color: #00e5ff;
      font-weight: 600;
    }
  </style>
</head>

<body>

  <!-- ✅ Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">AI Career Guidance</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="student.php">Students</a></li>
          <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="howtouse.php">How to Use</a></li>
          <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" id="loginLink" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="about-section">
    <h2>About AI Career Guidance</h2>
    <p>
      The <b>AI Career Guidance System</b> uses AI recommendations to help students choose
      the best professional path by analyzing their interests, skills, and academic performance.
      <br><br>
      Our mission is to help young minds achieve clarity about their future and make  
      smart informed career choices across fields like <b>IT, Engineering, Medical, Business, Arts</b> and more.
      <br><br>
      Designed and developed with 💙 by <b>TTZ Team</b>.
    </p>
  </div>

  <footer class="footer">
    <p>© 2025  Career Guidance project </p>
  </footer>

  <!-- ✅ Script ONLY for showing username + logout -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const username = localStorage.getItem("username");
      const nav = document.querySelector(".navbar-nav");
      const loginLink = document.getElementById("loginLink");

      if (username) {
        loginLink.style.display = "none";

        let userItem = document.createElement("li");
        userItem.className = "nav-item";
        userItem.innerHTML = `<a class="nav-link disabled" style="color:#00e5ff!important;">👤 ${username}</a>`;
        nav.appendChild(userItem);

        let logoutItem = document.createElement("li");
        logoutItem.className = "nav-item";
        logoutItem.innerHTML = `<a class="nav-link" href="#" id="logoutBtn">Logout</a>`;
        nav.appendChild(logoutItem);

        document.getElementById("logoutBtn").addEventListener("click", function () {
          localStorage.clear();
          window.location.href = "login.php";
        });
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
