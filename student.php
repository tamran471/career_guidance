<?php
require_once 'auth_check.php';
require_once 'config.php';
check_student();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $academic = sanitize_input($_POST['academic']);
    $skills = isset($_POST['skills']) ? $_POST['skills'] : [];
    $interests = isset($_POST['interests']) ? $_POST['interests'] : [];
    $user_id = $_SESSION['user_id'];
    
    // Store in database instead of localStorage
    try {
        // Begin transaction
        $conn->begin_transaction();
        
        // Get academic background ID
        $academic_sql = "SELECT id FROM academic_backgrounds WHERE background_name = ?";
        $academic_stmt = $conn->prepare($academic_sql);
        $academic_stmt->bind_param("s", $academic);
        $academic_stmt->execute();
        $academic_result = $academic_stmt->get_result();
        
        if ($academic_result->num_rows > 0) {
            $academic_row = $academic_result->fetch_assoc();
            $academic_id = $academic_row['id'];
            
            // Save or update student profile
            $profile_sql = "INSERT INTO student_profiles (user_id, academic_background_id, updated_at) 
                           VALUES (?, ?, NOW()) 
                           ON DUPLICATE KEY UPDATE academic_background_id = ?, updated_at = NOW()";
            $profile_stmt = $conn->prepare($profile_sql);
            $profile_stmt->bind_param("iii", $user_id, $academic_id, $academic_id);
            $profile_stmt->execute();
            $profile_id = $conn->insert_id ?: $user_id; // Use existing profile ID if update
            
            // Clear existing skills and interests
            $clear_skills_sql = "DELETE FROM student_skills WHERE student_profile_id = ?";
            $clear_skills_stmt = $conn->prepare($clear_skills_sql);
            $clear_skills_stmt->bind_param("i", $profile_id);
            $clear_skills_stmt->execute();
            
            $clear_interests_sql = "DELETE FROM student_interests WHERE student_profile_id = ?";
            $clear_interests_stmt = $conn->prepare($clear_interests_sql);
            $clear_interests_stmt->bind_param("i", $profile_id);
            $clear_interests_stmt->execute();
            
            // Insert skills
            foreach ($skills as $skill_name) {
                $skill_sql = "SELECT id FROM skills WHERE skill_name = ?";
                $skill_stmt = $conn->prepare($skill_sql);
                $skill_stmt->bind_param("s", $skill_name);
                $skill_stmt->execute();
                $skill_result = $skill_stmt->get_result();
                
                if ($skill_result->num_rows > 0) {
                    $skill_row = $skill_result->fetch_assoc();
                    $insert_skill_sql = "INSERT INTO student_skills (student_profile_id, skill_id) VALUES (?, ?)";
                    $insert_skill_stmt = $conn->prepare($insert_skill_sql);
                    $insert_skill_stmt->bind_param("ii", $profile_id, $skill_row['id']);
                    $insert_skill_stmt->execute();
                }
            }
            
            // Insert interests
            foreach ($interests as $interest_name) {
                $interest_sql = "SELECT id FROM interests WHERE interest_name = ?";
                $interest_stmt = $conn->prepare($interest_sql);
                $interest_stmt->bind_param("s", $interest_name);
                $interest_stmt->execute();
                $interest_result = $interest_stmt->get_result();
                
                if ($interest_result->num_rows > 0) {
                    $interest_row = $interest_result->fetch_assoc();
                    $insert_interest_sql = "INSERT INTO student_interests (student_profile_id, interest_id) VALUES (?, ?)";
                    $insert_interest_stmt = $conn->prepare($insert_interest_sql);
                    $insert_interest_stmt->bind_param("ii", $profile_id, $interest_row['id']);
                    $insert_interest_stmt->execute();
                }
            }
            
            // Handle CV upload
            if (isset($_FILES['cv_upload']) && $_FILES['cv_upload']['error'] === UPLOAD_ERR_OK) {
                $cv_name = sanitize_input($_FILES['cv_upload']['name']);
                $cv_data = file_get_contents($_FILES['cv_upload']['tmp_name']);
                
                $cv_sql = "UPDATE student_profiles SET cv_filename = ?, cv_data = ? WHERE user_id = ?";
                $cv_stmt = $conn->prepare($cv_sql);
                $cv_stmt->bind_param("sbi", $cv_name, $cv_data, $user_id);
                $cv_stmt->send_long_data(1, $cv_data); // For BLOB data
                $cv_stmt->execute();
            }
            
            $conn->commit();
            $_SESSION['success'] = "Questionnaire submitted successfully! Generating career suggestions...";
            header("Location: career.php");
            exit();
            
        } else {
            throw new Exception("Invalid academic background selected");
        }
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = "Failed to save questionnaire: " . $e->getMessage();
    }
}

// Get existing data if available
$existing_data = [];
$academic_sql = "SELECT ab.background_name 
                FROM student_profiles sp 
                JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id 
                WHERE sp.user_id = ?";
$academic_stmt = $conn->prepare($academic_sql);
$academic_stmt->bind_param("i", $_SESSION['user_id']);
$academic_stmt->execute();
$academic_result = $academic_stmt->get_result();
if ($academic_result->num_rows > 0) {
    $existing_data['academic'] = $academic_result->fetch_assoc()['background_name'];
}

// Get existing skills
$skills_sql = "SELECT s.skill_name 
              FROM student_skills ss 
              JOIN skills s ON ss.skill_id = s.id 
              JOIN student_profiles sp ON ss.student_profile_id = sp.id 
              WHERE sp.user_id = ?";
$skills_stmt = $conn->prepare($skills_sql);
$skills_stmt->bind_param("i", $_SESSION['user_id']);
$skills_stmt->execute();
$skills_result = $skills_stmt->get_result();
$existing_data['skills'] = [];
while ($row = $skills_result->fetch_assoc()) {
    $existing_data['skills'][] = $row['skill_name'];
}

// Get existing interests
$interests_sql = "SELECT i.interest_name 
                 FROM student_interests si 
                 JOIN interests i ON si.interest_id = i.id 
                 JOIN student_profiles sp ON si.student_profile_id = sp.id 
                 WHERE sp.user_id = ?";
$interests_stmt = $conn->prepare($interests_sql);
$interests_stmt->bind_param("i", $_SESSION['user_id']);
$interests_stmt->execute();
$interests_result = $interests_stmt->get_result();
$existing_data['interests'] = [];
while ($row = $interests_result->fetch_assoc()) {
    $existing_data['interests'][] = $row['interest_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Student Questionnaire - AI Career Guidance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background: url('images/photo3.jpg');
      background-size: cover;
      background-attachment: fixed;
      min-height: 100vh;
      color: white;
      display:flex;
      flex-direction:column;
    }
    .navbar { background: rgba(0,20,60,0.9); }
    .container-box {
      background: rgba(0,20,60,0.88);
      border-radius:14px;
      max-width:1100px;
      margin:110px auto 40px;
      padding:26px 28px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.35);
    }
    h2 { color:#00e5ff; text-align:center; margin-bottom:6px; font-weight:700; }
    .section-title { color:#00e5ff; margin-top:14px; margin-bottom:8px; font-weight:600; }
    label { display:block; margin:6px 0; color:#f0f8ff; font-size:15px; cursor:pointer; }
    input[type="checkbox"], input[type="radio"] { margin-right:10px; transform:scale(1.02); }
    .btn-custom { display:block; width:260px; margin:20px auto 0; padding:10px 12px; background:#00e5ff; color:#001433; border-radius:8px; text-align:center; font-weight:600; border:none; }
    .small-muted { color:#cfeff6; font-size:14px; margin-bottom:6px; }
    .cv-info { color:#cfeff6; font-size:13px; margin-top:6px; }
    .footer { margin-top:auto; background:rgba(0,20,60,0.9); color:white; text-align:center; padding:14px; }
    @media (max-width:768px){
      .container-box { margin:90px 12px; padding:18px; }
      .btn-custom { width:200px; }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">AI Career Guidance</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"> <span class="navbar-toggler-icon"></span> </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
    <a class="nav-link" href="chat_interface.php">
        <i class="fas fa-robot"></i> AI Assistant
    </a>
</li>
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="student.php">Student</a></li>
          <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="learn.php">Learn</a></li>
          <li class="nav-item"><a class="nav-link" href="howtouse.php">How to Use</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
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

  <!-- Form -->
  <div class="container container-box">
    <h2>Student Questionnaire</h2>
    <p style="text-align:center;color:#e8fbff;margin-bottom:8px;">Tell us about your academics, skills and interests — we'll suggest career paths.</p>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form id="studentForm" method="POST" enctype="multipart/form-data" novalidate>

      <!-- Academic Background -->
      <div class="section-title">Academic Background</div>
      <p class="small-muted">Select the stream that best describes you:</p>
      <?php
      $academic_options = [
          'Pre-Medical', 'Pre-Engineering', 'ICS_Computer_Science', 
          'Diploma_IT', 'Commerce', 'Arts_Humanities'
      ];
      foreach ($academic_options as $option): 
          $checked = (isset($existing_data['academic']) && $existing_data['academic'] === $option) ? 'checked' : '';
      ?>
        <label><input type="radio" name="academic" value="<?php echo $option; ?>" <?php echo $checked; ?> required> <?php echo str_replace('_', ' ', $option); ?></label>
      <?php endforeach; ?>

      <!-- Skills -->
      <div class="section-title">Skills (select all that apply)</div>
      <p class="small-muted">Pick your technical & soft skills:</p>

      <?php
      $skill_categories = [
          'Programming / Dev' => ['Programming_Python', 'Programming_Java', 'Programming_Cpp', 'Web_Development', 'Mobile_App_Dev', 'Version_Control'],
          'Data / AI' => ['Data_Analysis', 'Machine_Learning', 'Big_Data', 'Databases_SQL', 'AI_Research'],
          'Infra / Security' => ['Cloud_Computing', 'DevOps', 'Scripting_Bash', 'Cybersecurity', 'Computer_Networks', 'Testing_QA'],
          'Design / Soft Skills' => ['UI_UX', 'Graphic_Design', 'Creativity', 'Communication', 'Leadership']
      ];
      
      foreach ($skill_categories as $category => $skills): 
      ?>
        <div style="margin-bottom: 15px;">
          <strong style="color: #00e5ff;"><?php echo $category; ?>:</strong>
          <?php foreach ($skills as $skill): 
                $checked = in_array($skill, $existing_data['skills']) ? 'checked' : '';
          ?>
            <label><input type="checkbox" name="skills[]" value="<?php echo $skill; ?>" <?php echo $checked; ?>> <?php echo str_replace('_', ' ', $skill); ?></label>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>

      <!-- Interests -->
      <div class="section-title">Interests</div>
      <p class="small-muted">What do you enjoy or want to learn more about?</p>

      <?php
      $interest_options = [
          'Software_Development', 'Web_Apps', 'Mobile_Apps', 'DevTools', 'Data_Science', 
          'Machine_Learning', 'Research_and_Academia', 'FinTech', 'AI_Ethics', 'Cloud', 
          'Automation', 'Cybersecurity_Field', 'UX_Design', 'Product_Management', 
          'Startups_Entrepreneurship', 'IoT', 'Robotics', 'Game_Dev', 'AR_VR', 'Blockchain'
      ];
      
      foreach ($interest_options as $interest): 
          $checked = in_array($interest, $existing_data['interests']) ? 'checked' : '';
      ?>
        <label><input type="checkbox" name="interests[]" value="<?php echo $interest; ?>" <?php echo $checked; ?>> <?php echo str_replace('_', ' ', $interest); ?></label>
      <?php endforeach; ?>

      <!-- CV Upload -->
      <div class="section-title">Upload Your CV (optional)</div>
      <p class="small-muted">Accepted: PDF / DOC / DOCX. Max 2 MB.</p>
      <input type="file" name="cv_upload" accept=".pdf,.doc,.docx" class="form-control">

      <!-- Submit -->
      <button type="submit" class="btn-custom">Generate Career Suggestions →</button>
    </form>
  </div>

  <div class="footer">© 2025 Career Guidance Project</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>