<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Learn - AI Career Guidance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: url('images/photo3.jpg') no-repeat center center/cover fixed;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .navbar { background: rgba(0, 20, 60, 0.9); }
    .content-box {
      background: rgba(0, 20, 60, 0.85);
      color: white;
      border-radius: 15px;
      padding: 40px;
      max-width: 850px;
      margin: auto;
      margin-top: 120px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      text-align: justify;
    }
    .content-box h2 { text-align: center; margin-bottom: 25px; color: #00e5ff; font-weight: 700; }
    .content-box p { font-size: 18px; line-height: 1.8; color: #f0f8ff; }
    .btn-custom {
      display: block; width: 200px; margin: 30px auto 0;
      padding: 10px; background-color: #00e5ff; color: #001433;
      font-weight: 600; text-align: center; border-radius: 5px;
      transition: 0.3s ease; text-decoration: none;
    }
    .btn-custom:hover { background-color: #00b8cc; color: white; transform: scale(1.05); }
    .footer {
      margin-top: auto; background: rgba(0, 20, 60, 0.9);
      color: white; text-align: center; padding: 15px;
    }
  </style>
</head>

<body>

  <!-- ✅ Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">AI Career Guidance</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto" id="navMenu">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="student.php">Students</a></li>
          <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link active" href="learn.php">Learn</a></li>
          <li class="nav-item"><a class="nav-link" href="howtouse.php">How to Use</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" id="loginNav" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>


  <!-- ✅ Main Content -->
  <div class="container">
    <div class="content-box">
      <h2>Discover Your Ideal Career Path</h2>
<p>
  Welcome to the <b>AI Career Guidance System</b> – your personal roadmap to future success!   
  Answer a few questions about your skills, interests, and academic strengths, and let our AI-powered system suggest the career paths best suited for you.
</p>
<p>
  Dive into exciting fields like <i>Artificial Intelligence, Machine Learning, Data Science, Software Engineering</i>, and uncover opportunities you never imagined! 
</p>
<p>
  Start exploring today and take the first step towards a career you’ll love. 
</p>

      <a href="index.php" class="btn-custom">Back to Home</a>
    </div>
  </div>


  <!-- ✅ Footer -->
  <div class="footer">
    <p>© 2025 Career Guidance Project</p>
  </div>


  <!-- ✅ Logout Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-dark text-white">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Logout</h5>
          <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">Are you sure you want to logout?</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-danger" id="confirmLogout">Logout</button>
        </div>
      </div>
    </div>
  </div>


  <!-- ✅ Final Authentication Script (100% Clean + Working) -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {

      const username = localStorage.getItem("username");
      const role = localStorage.getItem("role");
      const nav = document.getElementById("navMenu");
      const loginBtn = document.getElementById("loginNav");

      // ✅ Remove duplicates if exists
      document.querySelectorAll("#navUser, #navLogout").forEach(e => e.remove());

      if (username) {
        loginBtn.classList.add("d-none");

        nav.insertAdjacentHTML("beforeend",
          `<li class="nav-item"><a class="nav-link disabled text-info" id="navUser">👤 ${username}</a></li>
           <li class="nav-item"><a class="nav-link text-danger" href="#" id="navLogout">Logout</a></li>`
        );

        document.getElementById("navLogout").addEventListener("click", e => {
          e.preventDefault();
          new bootstrap.Modal(document.getElementById("logoutModal")).show();
        });
      }

      document.getElementById("confirmLogout")?.addEventListener("click", () => {
        localStorage.clear();
        window.location.href = "login.php";
      });


      // ✅ Restrict admin/student pages if not logged in
      document.querySelectorAll('a[href="admin.php"], a[href="student.php"]').forEach(a => {
        a.addEventListener("click", e => {
          if (!username) {
            e.preventDefault();
            alert("Please login first!");
            window.location.href = "login.php";
          }
        });
      });

    });
  </script>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
