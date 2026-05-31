<?php
session_start();
require_once 'config.php';
require_once 'adzuna_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Live Job Search - AI Career Guidance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
    .job-card {
      transition: transform 0.3s ease;
      margin-bottom: 20px;
      background: rgba(0,20,60,0.85) !important;
    }
    .job-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    .search-container {
      background: rgba(0,20,60,0.8);
      padding: 40px 0;
      color: white;
      margin-bottom: 30px;
      border-radius: 15px;
    }
    .loading-spinner {
      display: none;
      text-align: center;
      padding: 20px;
    }
    .salary-badge {
      background: #28a745;
      color: white;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 0.8rem;
    }
    .form-control, .form-select {
      background: rgba(255,255,255,0.9);
      border: 1px solid #00e5ff;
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
          <li class="nav-item"><a class="nav-link" href="career.php">Career Assessment</a></li>
          <li class="nav-item"><a class="nav-link active" href="job_search.php">Job Search</a></li>
          <li class="nav-item"><a class="nav-link" href="learn.php">Learn</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php" id="loginLink">Login</a></li>
          <li class="nav-item">
            <a class="nav-link" href="chat_interface.php">
                <i class="fas fa-robot"></i> AI Career Assistant
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container" style="margin-top: 100px;">
    <div class="search-container">
      <div class="container">
        <h1 class="text-center mb-4"><i class="fas fa-search me-2"></i>Live Job Search</h1>
        
        <div class="row justify-content-center">
          <div class="col-md-12">
            <div class="card shadow">
              <div class="card-body">
                <form id="jobSearchForm">
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label for="keywords" class="form-label">Job Title or Keywords</label>
                      <input type="text" class="form-control" id="keywords" 
                             placeholder="e.g. Software Developer, Marketing Manager">
                    </div>
                    <div class="col-md-3">
                      <label for="location" class="form-label">Location</label>
                      <input type="text" class="form-control" id="location" 
                             placeholder="e.g. London, New York">
                    </div>
                    <div class="col-md-3">
                      <label for="country" class="form-label">Country</label>
                      <select class="form-select" id="country">
                        <option value="">Select Country</option>
                        <?php foreach($adzuna_countries as $code => $name): ?>
                          <option value="<?php echo $code; ?>"><?php echo $name; ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-2">
                      <label for="category" class="form-label">Category</label>
                      <select class="form-select" id="category">
                        <option value="">All Categories</option>
                        <?php foreach($job_categories as $code => $name): ?>
                          <option value="<?php echo $code; ?>"><?php echo $name; ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <div class="row mt-3">
                    <div class="col-12">
                      <button type="submit" class="btn btn-custom w-100">
                        <i class="fas fa-search me-2"></i>Search Jobs
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="searchResults" class="row">
      <!-- Results will be loaded here -->
    </div>
    
    <div id="loadingSpinner" class="loading-spinner">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <p class="mt-2">Searching for jobs...</p>
    </div>
    
    <div id="noResults" class="text-center" style="display: none;">
      <i class="fas fa-search fa-3x text-muted mb-3"></i>
      <h4>No jobs found</h4>
      <p class="text-muted">Try adjusting your search criteria</p>
    </div>
  </div>

  <footer class="footer mt-5">
    <p>© 2025 Career Guidance Project</p>
  </footer>

  <script>
    document.getElementById('jobSearchForm').addEventListener('submit', function(e) {
      e.preventDefault();
      searchJobs();
    });

    function searchJobs() {
      const keywords = document.getElementById('keywords').value;
      const location = document.getElementById('location').value;
      const country = document.getElementById('country').value;
      const category = document.getElementById('category').value;

      // Show loading spinner
      document.getElementById('loadingSpinner').style.display = 'block';
      document.getElementById('noResults').style.display = 'none';
      document.getElementById('searchResults').innerHTML = '';

      // Create form data
      const formData = new FormData();
      formData.append('keywords', keywords);
      formData.append('location', location);
      formData.append('country', country);
      formData.append('category', category);

      fetch('job_search_results.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        document.getElementById('loadingSpinner').style.display = 'none';
        
        if (data.success && data.jobs && data.jobs.length > 0) {
          displayJobs(data.jobs);
        } else {
          document.getElementById('noResults').style.display = 'block';
        }
      })
      .catch(error => {
        console.error('Error:', error);
        document.getElementById('loadingSpinner').style.display = 'none';
        document.getElementById('noResults').style.display = 'block';
      });
    }

    function displayJobs(jobs) {
      const resultsContainer = document.getElementById('searchResults');
      resultsContainer.innerHTML = '';

      jobs.forEach(job => {
        const jobCard = createJobCard(job);
        resultsContainer.innerHTML += jobCard;
      });
    }

    function createJobCard(job) {
      const salary = job.salary_min || job.salary_max ? 
        `£${job.salary_min ? job.salary_min.toLocaleString() : 'N/A'} - £${job.salary_max ? job.salary_max.toLocaleString() : 'N/A'}` : 
        'Salary not specified';

      const location = job.location ? job.location.display_name : 'Location not specified';
      const company = job.company ? job.company.display_name : 'Company not specified';
      const description = job.description ? job.description.substring(0, 200) + '...' : 'No description available';

      return `
        <div class="col-md-6 col-lg-4">
          <div class="card job-card h-100">
            <div class="card-body">
              <div class="d-flex align-items-start mb-3">
                <div class="flex-grow-1">
                  <h5 class="card-title" style="color:#00e5ff;">${job.title}</h5>
                  <h6 class="card-subtitle mb-2 text-muted">${company}</h6>
                </div>
              </div>
              <p class="card-text small" style="color:#cce7ff;">${description}</p>
              <div class="mb-2">
                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                <small style="color:#cce7ff;">${location}</small>
              </div>
              <div class="mb-3">
                <i class="fas fa-pound-sign text-success me-1"></i>
                <small class="salary-badge">${salary}</small>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">${new Date(job.created).toLocaleDateString()}</small>
                <a href="${job.redirect_url}" target="_blank" class="btn btn-sm btn-custom">
                  Apply <i class="fas fa-external-link-alt ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    // Load some default jobs on page load
    document.addEventListener('DOMContentLoaded', function() {
      searchJobs();
    });
  </script>

  <!-- Shared Navbar script -->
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
          if(confirm('Logout?')){ 
            localStorage.removeItem('username'); 
            localStorage.removeItem('role'); 
            window.location.href='login.php'; 
          }
        });
      }
    }
  });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>