<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AI Career Guidance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('images/photo3.jpg');
      background-size:cover;
      background-repeat:no-repeat;
      background-attachment:fixed;
      width:100%;
      min-height:100vh;
      color:white;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar { background: rgba(0,20,60,0.9); }
    .hero { background: rgba(0,0,0,0.6); padding:80px 20px; border-radius:20px; text-align:center; margin-top:50px; }
    .hero h1 { font-size:3rem; color:#00e5ff; }
    .card { background: rgba(0,20,60,0.85); border:none; border-radius:15px; }
    .btn-custom { background:#00e5ff; color:#001433; font-weight:600; }
    .btn-custom:hover { background:#00b8cc; color:#fff; }
    .footer { margin-top:auto; background: rgba(0,20,60,0.9); color:#cce7ff; text-align:center; padding:15px; }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">AI Career Guidance</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
		  <li class="nav-item"><a class="nav-link" href="student.php">Students</a></li>
          <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="howtouse.php">How to use</a></li>
          <li class="nav-item"><a class="nav-link" href="learn.php">Learn about website</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php" id="loginLink">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="job_search.php">Job Search</a></li>
          <li class="nav-item">
    <a class="nav-link" href="chat_interface.php">
        <i class="fas fa-robot"></i> AI Assistant
    </a>
</li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <div class="container hero">
    <h1>Welcome to AI Career Guidance</h1>
    <p class="lead">Your personalized path to future success with Artificial Intelligence.</p>
    <a href="login.php" class="btn btn-custom btn-lg mt-3">Get Started</a>
  </div>

  <!-- Features -->
  <div class="container my-5">
    <div class="row text-center g-4">
      <div class="col-md-4">
        <div class="card p-3">
          <h5 class="card-title" style="color:#00e5ff;">How To use</h5>
          <p class="card-text" style="color:white;">Explore AI career options tailored to your interests and skills.</p>
          <a href="howtouse.php" class="btn btn-custom">Learn More</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3">
          <h5 class="card-title" style="color:#00e5ff;">Learn about Website</h5>
          <p class="card-text" style="color:white;">Manage users, resources, and track student progress easily.</p>
          <a href="learn.php" class="btn btn-custom">Go to info</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3">
          <h5 class="card-title" style="color:#00e5ff;">Help</h5>
          <p class="card-text" style="color:white;">Receive AI-powered career suggestions for a bright future.</p>
          <a href="contact.php" class="btn btn-custom">Contact Us</a>
        </div>
      </div>
    </div>
  </div>

  <footer class="footer">
    <p>© 2025 Career Guidance Project</p>
  </footer>

  <!-- Shared Navbar script (public pages) -->
  <script>
  document.addEventListener('DOMContentLoaded', function(){
    const username = localStorage.getItem('username');
    const nav = document.querySelector('.navbar-nav');
    const loginLink = document.getElementById('loginLink');
    if(username){
      if(loginLink) loginLink.classList.add('d-none');
      if(!document.getElementById('nav-username')){
        const liUser = document.createElement('li');
        liUser.className = 'nav-item';
        liUser.innerHTML = `<a class="nav-link disabled" id="nav-username" style="color:#00e5ff !important;">👤 ${username}</a>`;
        nav.appendChild(liUser);
      }
      if(!document.getElementById('logoutBtn')){
        const liLogout = document.createElement('li');
        liLogout.className = 'nav-item';
        liLogout.innerHTML = `<a class="nav-link" href="#" id="logoutBtn">Logout</a>`;
        nav.appendChild(liLogout);
        document.getElementById('logoutBtn').addEventListener('click', function(e){
          e.preventDefault();
          if(confirm('Logout?')){ localStorage.removeItem('username'); localStorage.removeItem('role'); window.location.href='login.php'; }
        });
      }
    }
  });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
