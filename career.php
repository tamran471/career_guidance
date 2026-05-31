<?php
require_once 'auth_check.php';
require_once 'config.php';
require_once 'adzuna_config.php'; // Add this line
check_student();

// Get student data from database instead of localStorage
$user_id = $_SESSION['user_id'];

// Fetch student profile and responses from database
$student_data = [];
$student_interests = []; // Initialize this variable
$error = '';

try {
    // Get academic background
    $academic_sql = "SELECT ab.background_name 
                    FROM student_profiles sp 
                    JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id 
                    WHERE sp.user_id = ?";
    $academic_stmt = $conn->prepare($academic_sql);
    $academic_stmt->bind_param("i", $user_id);
    $academic_stmt->execute();
    $academic_result = $academic_stmt->get_result();
    
    if ($academic_result->num_rows === 0) {
        $error = "Please complete the questionnaire first.";
    } else {
        $student_data['academic'] = $academic_result->fetch_assoc()['background_name'];
        
        // Get skills
        $skills_sql = "SELECT s.skill_name 
                      FROM student_skills ss 
                      JOIN skills s ON ss.skill_id = s.id 
                      JOIN student_profiles sp ON ss.student_profile_id = sp.id 
                      WHERE sp.user_id = ?";
        $skills_stmt = $conn->prepare($skills_sql);
        $skills_stmt->bind_param("i", $user_id);
        $skills_stmt->execute();
        $skills_result = $skills_stmt->get_result();
        $student_data['skills'] = [];
        while ($row = $skills_result->fetch_assoc()) {
            $student_data['skills'][] = $row['skill_name'];
        }
        
        // Get interests
        $interests_sql = "SELECT i.interest_name 
                         FROM student_interests si 
                         JOIN interests i ON si.interest_id = i.id 
                         JOIN student_profiles sp ON si.student_profile_id = sp.id 
                         WHERE sp.user_id = ?";
        $interests_stmt = $conn->prepare($interests_sql);
        $interests_stmt->bind_param("i", $user_id);
        $interests_stmt->execute();
        $interests_result = $interests_stmt->get_result();
        $student_data['interests'] = [];
        $student_interests = []; // Store interests for job search
        while ($row = $interests_result->fetch_assoc()) {
            $student_data['interests'][] = $row['interest_name'];
            $student_interests[] = $row; // Store for job search input
        }
        
        // Check if CV exists
        $cv_sql = "SELECT cv_filename FROM student_profiles WHERE user_id = ? AND cv_filename IS NOT NULL";
        $cv_stmt = $conn->prepare($cv_sql);
        $cv_stmt->bind_param("i", $user_id);
        $cv_stmt->execute();
        $cv_result = $cv_stmt->get_result();
        if ($cv_result->num_rows > 0) {
            $student_data['cv_filename'] = $cv_result->fetch_assoc()['cv_filename'];
        }
    }
    
} catch (Exception $e) {
    $error = "Error loading your data: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Career Suggestions - AI Career Guidance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body { 
        background: url('images/photo3.jpg'); 
        background-size:cover; 
        background-attachment:fixed; 
        min-height:100vh; 
        color:white; 
    }
    .navbar { background: rgba(0,20,60,0.9); }
    .content-box { 
        background: rgba(0,20,60,0.85); 
        border-radius:15px; 
        padding:30px; 
        max-width:1200px; 
        margin:120px auto 50px; 
    }
    .card-result { 
        background: rgba(0,15,40,0.7); 
        border-radius:12px; 
        padding:16px; 
        margin-bottom: 20px;
        border-left: 4px solid #00e5ff;
    }
    .badge-role { 
        background:#00e5ff; 
        color:#001433; 
        padding:6px 8px; 
        border-radius:6px; 
        margin-right:6px; 
        display:inline-block; 
        margin-bottom:8px; 
    }
    .btn-custom { 
        display:block; 
        width:220px; 
        margin:22px auto 0; 
        padding:10px; 
        background:#00e5ff; 
        color:#001433; 
        border-radius:8px; 
        text-align:center; 
        text-decoration: none;
    }
    .footer { 
        margin-top:auto; 
        background:rgba(0,20,60,0.9); 
        color:white; 
        text-align:center; 
        padding:14px; 
    }
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .ai-section {
        background: rgba(0,229,255,0.1);
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
        border: 1px solid #00e5ff;
    }
    .job-search-section {
        background: rgba(40,167,69,0.1);
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
        border: 1px solid #28a745;
    }
    .btn-ai {
        background: linear-gradient(45deg, #00e5ff, #007bff);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        margin: 5px;
    }
    .loading-spinner {
        display: none;
        text-align: center;
        padding: 20px;
    }
    .job-card {
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
        padding: 15px;
        margin: 10px 0;
        border-left: 3px solid #28a745;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .job-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    .save-notification {
        animation: slideInRight 0.5s ease-out;
        position: fixed;
        top: 100px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
    }
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .fa-spin {
        animation: fa-spin 1s infinite linear;
    }
    .job-search-form {
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .form-control, .form-select {
        background: rgba(255,255,255,0.9);
        border: 1px solid #00e5ff;
    }
    .salary-badge {
        background: #28a745;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        margin-left: 5px;
    }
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
          <li class="nav-item"><a class="nav-link" href="student.php">Student</a></li>
          <li class="nav-item"><a class="nav-link active" href="career.php">Career</a></li>
          <li class="nav-item"><a class="nav-link" href="job_search.php">Job Search</a></li>
          <li class="nav-item"><a class="nav-link" href="learn.php">Learn</a></li>
          <li class="nav-item"><a class="nav-link" href="howtouse.php">How to Use</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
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

  <div class="content-box">
    <h2 style="color:#00e5ff;text-align:center;margin-bottom:8px;">🎯 Your AI-Powered Career Suggestions</h2>
    <p style="text-align:center;color:#e8fbff;margin-bottom:12px;">Based on your skills, interests and academic background — with live job search</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center">
            <?php echo $error; ?>
            <div class="mt-2">
                <a href="student.php" class="btn btn-custom">Complete Questionnaire</a>
            </div>
        </div>
    <?php else: ?>

        <!-- Live Job Search Section -->
        <div class="job-search-section">
            <h4><i class="fas fa-search"></i> Live Job Search</h4>
            <p>Search real-time jobs from Adzuna API based on your career interests:</p>
            
            <div class="job-search-form">
                <form id="jobSearchForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="keywords" class="form-label">Job Title or Keywords</label>
                            <input type="text" class="form-control" id="keywords" 
                                   placeholder="e.g. Software Developer, Marketing Manager"
                                   value="<?php 
                                        $interest_names = array_column($student_interests, 'interest_name');
                                        echo implode(', ', array_map(function($name) {
                                            return str_replace('_', ' ', $name);
                                        }, $interest_names)); 
                                   ?>">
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
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-search me-2"></i>Search Live Jobs
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="loading-spinner" id="jobLoading">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Searching for live jobs...</p>
            </div>
            
            <div id="jobResults" class="mt-3"></div>
        </div>

        <!-- AI Career Assistant Section -->
        <div class="ai-section">
            <h4><i class="fas fa-robot"></i> AI Career Assistant</h4>
            <p>Get personalized career guidance powered by AI:</p>
            <div class="row">
                <div class="col-md-6 mb-2">
                    <button class="btn btn-ai w-100" onclick="getAICareerAdvice()">
                        <i class="fas fa-lightbulb"></i> Get Career Advice
                    </button>
                </div>
                <div class="col-md-6 mb-2">
                    <button class="btn btn-ai w-100" onclick="getLearningPath()">
                        <i class="fas fa-graduation-cap"></i> Learning Path
                    </button>
                </div>
            </div>
            <div class="loading-spinner" id="aiLoading">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">AI is analyzing your profile...</p>
            </div>
            <div id="aiResponse" class="mt-3"></div>
        </div>

        <!-- Career Suggestions -->
        <h4 class="section-title" style="color:#00e5ff; margin-top:14px; margin-bottom:8px;">📊 Your Career Matches</h4>
        <div id="resultsArea">
            <div class="text-center">Generating your personalized suggestions...</div>
        </div>

        <?php if (isset($student_data['cv_filename'])): ?>
            <div class="text-center mt-3">
                <a href="download_cv.php" class="btn btn-custom" style="width:auto;padding:8px 14px;">
                    <i class="fas fa-download"></i> Download CV (<?php echo htmlspecialchars($student_data['cv_filename']); ?>)
                </a>
            </div>
        <?php endif; ?>

        <a href="student.php" class="btn-custom">← Retake Questionnaire</a>
        <div style="color:#cfeff6;text-align:center;margin-top:8px;">
            Tip: Each card shows suggested job roles and why they match your profile.
        </div>
    <?php endif; ?>
  </div>

  <div class="footer"><p>© 2025 Career Guidance Project | Designed by TTZ</p></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
      <?php if (empty($error)): ?>
        // Generate career suggestions using PHP data passed to JavaScript
        const studentData = <?php echo json_encode($student_data); ?>;
        generateCareerSuggestions(studentData);
        
        // Auto-search jobs on page load with user's interests
        setTimeout(searchJobs, 1000);
      <?php endif; ?>
  });

  // Job Search Function with Adzuna API
  function searchJobs() {
      const keywords = document.getElementById('keywords').value;
      const location = document.getElementById('location').value;
      const country = document.getElementById('country').value || 'gb';
      const category = document.getElementById('category').value;

      // Show loading spinner
      document.getElementById('jobLoading').style.display = 'block';
      document.getElementById('jobResults').innerHTML = '';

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
          document.getElementById('jobLoading').style.display = 'none';
          
          if (data.success && data.jobs && data.jobs.length > 0) {
              displayJobResults(data.jobs);
          } else {
              document.getElementById('jobResults').innerHTML = `
                  <div class="alert alert-warning">
                      <i class="fas fa-search fa-3x text-muted mb-3"></i>
                      <h4>No jobs found</h4>
                      <p class="text-muted">Try adjusting your search criteria</p>
                  </div>
              `;
          }
      })
      .catch(error => {
          console.error('Error:', error);
          document.getElementById('jobLoading').style.display = 'none';
          document.getElementById('jobResults').innerHTML = `
              <div class="alert alert-danger">
                  <p>Error searching jobs. Please try again.</p>
              </div>
          `;
      });
  }

  function displayJobResults(jobs) {
      const container = document.getElementById('jobResults');
      let html = `<h5>💼 Found ${jobs.length} Live Jobs:</h5>`;
      
      jobs.forEach(job => {
          const salary = job.salary_min || job.salary_max ? 
              `£${job.salary_min ? job.salary_min.toLocaleString() : 'N/A'} - £${job.salary_max ? job.salary_max.toLocaleString() : 'N/A'}` : 
              'Salary not specified';

          const location = job.location ? job.location.display_name : 'Location not specified';
          const company = job.company ? job.company.display_name : 'Company not specified';
          const description = job.description ? job.description.substring(0, 200) + '...' : 'No description available';

          html += `
              <div class="job-card">
                  <h6 style="color:#00e5ff;">${job.title}</h6>
                  <p class="mb-1"><strong>${company}</strong> - ${location}</p>
                  <small style="color:#cce7ff;">${description}</small>
                  <div class="mt-2">
                      <span class="salary-badge">${salary}</span>
                      <small class="text-muted">${new Date(job.created).toLocaleDateString()}</small>
                  </div>
                  <a href="${job.redirect_url}" target="_blank" class="btn btn-sm btn-success mt-2">
                      Apply Now <i class="fas fa-external-link-alt"></i>
                  </a>
              </div>
          `;
      });
      
      container.innerHTML = html;
  }

  // Add event listener for job search form
  document.getElementById('jobSearchForm').addEventListener('submit', function(e) {
      e.preventDefault();
      searchJobs();
  });

  // Rest of your existing functions remain the same...
  function generateCareerSuggestions(responses) {
      const resultsArea = document.getElementById('resultsArea');
      
      // Career profiles
      const profiles = [
          { id:'software_dev', title:'Software Developer', matches:{ skills:['Programming_Python','Programming_Java','Programming_Cpp','Web_Development','Mobile_App_Dev','Version_Control'], interests:['Software_Development','Web_Apps','Mobile_Apps','DevTools'] }, careers:['Software Engineer','Full-stack Developer','Backend Developer','Frontend Developer'] },
          { id:'data_science', title:'Data Scientist / Analyst', matches:{ skills:['Data_Analysis','Machine_Learning','Big_Data','Databases_SQL','Problem_Solving'], interests:['Data_Science','Machine_Learning','Research_and_Academia','FinTech'] }, careers:['Data Scientist','Business Analyst','Data Engineer','Statistician'] },
          { id:'ml_engineer', title:'Machine Learning / AI Engineer', matches:{ skills:['Machine_Learning','AI_Research','Programming_Python','Big_Data'], interests:['Machine_Learning','AI_Ethics','Research_and_Academia'] }, careers:['ML Engineer','AI Researcher','ML Ops Engineer'] },
          { id:'cloud_devops', title:'Cloud & DevOps Engineer', matches:{ skills:['Cloud_Computing','DevOps','Scripting_Bash','Version_Control'], interests:['Cloud','DevTools','Automation'] }, careers:['DevOps Engineer','Cloud Engineer','Site Reliability Engineer'] },
          { id:'cybersec', title:'Cybersecurity Specialist', matches:{ skills:['Cybersecurity','Computer_Networks','Testing_QA','Problem_Solving'], interests:['Cybersecurity_Field','Security','Automation'] }, careers:['Cybersecurity Analyst','Penetration Tester','Security Engineer'] },
          { id:'uiux', title:'UI / UX & Product Design', matches:{ skills:['UI_UX','Graphic_Design','Creativity','Communication'], interests:['UX_Design','Product_Management','Startups_Entrepreneurship'] }, careers:['UI/UX Designer','Product Designer','Interaction Designer'] },
          { id:'embedded_iot', title:'Embedded Systems / IoT Engineer', matches:{ skills:['Embedded_Systems','Programming_Cpp','Computer_Networks'], interests:['IoT','Robotics','Automation'] }, careers:['Embedded Systems Engineer','IoT Developer','Firmware Engineer'] },
          { id:'game_dev', title:'Game Development & AR/VR', matches:{ skills:['Programming_Cpp','Programming_Java','UI_UX'], interests:['Game_Dev','AR_VR'] }, careers:['Game Developer','AR/VR Developer','Graphics Programmer'] },
          { id:'blockchain', title:'Blockchain / FinTech', matches:{ skills:['Databases_SQL','Programming_Python','Scripting_Bash'], interests:['Blockchain','FinTech'] }, careers:['Blockchain Developer','Smart Contract Engineer','FinTech Developer'] },
          { id:'qa_test', title:'QA & Test Engineering', matches:{ skills:['Testing_QA','Problem_Solving','Version_Control'], interests:['DevTools','Automation'] }, careers:['QA Engineer','Test Automation Engineer'] },
          { id:'product_mgmt', title:'Product Management / Startup', matches:{ skills:['Leadership','Communication','Version_Control'], interests:['Product_Management','Startups_Entrepreneurship'] }, careers:['Product Manager','Technical Product Owner','Startup Founder'] },
          { id:'research', title:'Research & Academia', matches:{ skills:['Research_and_Academia','AI_Research','Big_Data','Problem_Solving'], interests:['Research_and_Academia','AI_Ethics'] }, careers:['Research Scientist','PhD / Academic Researcher'] }
      ];

      // Scoring system (your existing code remains the same)
      const weightAcademic = 2, weightSkill = 1, weightInterest = 1;
      const responsesSkills = Array.isArray(responses.skills) ? responses.skills : [];
      const responsesInterests = Array.isArray(responses.interests) ? responses.interests : [];
      const studentsAcademic = responses.academic;

      // Academic boost mapping
      const acadBoostRules = {
          'Pre-Medical': [],
          'Pre-Engineering': ['embedded_iot','cloud_devops','software_dev','game_dev','cybersec'],
          'ICS_Computer_Science': ['software_dev','data_science','ml_engineer','cybersec','uiux','product_mgmt'],
          'Diploma_IT': ['software_dev','cloud_devops','qa_test'],
          'Commerce': ['product_mgmt','blockchain'],
          'Arts_Humanities': ['uiux','product_mgmt','research']
      };

      const scored = profiles.map(p => {
          let score = 0; 
          const reasons = [];
          const matchedSkills = p.matches.skills.filter(s => responsesSkills.includes(s));
          const matchedInterests = p.matches.interests.filter(i => responsesInterests.includes(i));
          
          if(studentsAcademic && acadBoostRules[studentsAcademic] && acadBoostRules[studentsAcademic].includes(p.id)){
              score += weightAcademic; 
              reasons.push(`Academic background (${studentsAcademic.replace(/_/g,' ')}) matches this field`);
          }
          
          if(matchedSkills.length){ 
              score += matchedSkills.length * weightSkill; 
              reasons.push(`Skills matched: ${matchedSkills.join(', ').replace(/_/g,' ')}`);
          }
          
          if(matchedInterests.length){ 
              score += matchedInterests.length * weightInterest; 
              reasons.push(`Interests matched: ${matchedInterests.join(', ').replace(/_/g,' ')}`);
          }
          
          return { 
              profile: p, 
              score, 
              reasons, 
              matchedSkills, 
              matchedInterests,
              academicBackground: studentsAcademic 
          };
      });

      scored.sort((a,b) => b.score - a.score || b.reasons.length - a.reasons.length );

      resultsArea.innerHTML = '';

      const topScore = (scored[0] && scored[0].score) ? scored[0].score : 0;
      if(topScore === 0){
          resultsArea.innerHTML = `<div style="color:#cfeff6;text-align:center;">We couldn't find strong matches. Try selecting more skills or interests and retake the questionnaire.</div>`;
          return;
      }

      const grid = document.createElement('div'); 
      grid.className='cards-grid'; 
      resultsArea.appendChild(grid);

      const top = scored.slice(0,6);
      top.forEach(item=>{
          const p = item.profile;
          const card = document.createElement('div'); 
          card.className='card-result';
          const careersHtml = `<div style="margin-bottom:8px;">${p.careers.map(c=>`<span class="badge-role">${c}</span>`).join('')}</div>`;
          const reasonsHtml = item.reasons.length ? `<ul style="padding-left:18px;margin:6px 0 0 0;color:#dff9ff;">${item.reasons.map(r=>`<li style="margin-bottom:6px;font-size:14px;">${r}</li>`).join('')}</ul>` : `<p style="color:#cfeff6;">No direct matches, but this field may still suit you.</p>`;
          
          // Add explore button
          const exploreBtn = `<button class="btn btn-sm btn-outline-light mt-2" onclick="exploreRole('${p.title}', this)">
                              <i class="fas fa-external-link-alt"></i> Explore
                          </button>`;
          
          card.innerHTML = `<h5 style="color:#00e5ff;margin-bottom:8px;font-weight:700;">${p.title}</h5>
                          ${careersHtml}
                          <p style="margin:6px 0 0 0;font-size:13px;color:#e3fbff;">
                              <strong>Match Score:</strong> ${item.score}/10
                          </p>
                          ${reasonsHtml}
                          ${exploreBtn}`;
          grid.appendChild(card);
      });

      // Save results to database
      saveCareerResults(top);
  }

  // Your existing saveCareerResults, AI functions, and other utilities remain the same
  function saveCareerResults(results) {
      fetch('save_career_results.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({results: results})
      })
      .then(response => response.json())
      .then(data => {
          if (data.success) {
              console.log('Career suggestions saved successfully');
          }
      })
      .catch(error => {
          console.error('Error saving career results:', error);
      });
  }

  function getAICareerAdvice() {
      showLoading('aiLoading');
      // Your existing AI function implementation
  }

  function getLearningPath() {
      showLoading('aiLoading');
      // Your existing AI function implementation
  }

  function exploreRole(roleName, button) {
      const originalText = button.innerHTML;
      button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Exploring...';
      button.disabled = true;
      
      setTimeout(() => {
          window.open(`role_explorer.php?role=${encodeURIComponent(roleName)}`, '_blank');
          setTimeout(() => {
              button.innerHTML = originalText;
              button.disabled = false;
          }, 2000);
      }, 500);
  }

  function showLoading(elementId) {
      document.getElementById(elementId).style.display = 'block';
  }

  function hideLoading(elementId) {
      document.getElementById(elementId).style.display = 'none';
  }
  </script>
</body>
</html>