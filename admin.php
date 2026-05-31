<?php

require_once 'auth_check.php';
require_once 'config.php';
check_admin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - AI Career Guidance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root {
      --primary: #00e5ff;
      --dark-blue: #001433;
      --light-blue: #0a2a5a;
      --success: #00d4aa;
      --warning: #ffbe0b;
      --danger: #ff6b6b;
    }

    body {
      background: linear-gradient(135deg, #001433 0%, #003366 100%);
      background-attachment: fixed;
      min-height: 100vh;
      color: white;
      font-family: 'Poppins', sans-serif;
    }

    .navbar {
      background: rgba(0, 20, 60, 0.95) !important;
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--primary);
      box-shadow: 0 4px 20px rgba(0, 229, 255, 0.1);
    }

    .sidebar {
      background: rgba(0, 20, 60, 0.9);
      min-height: calc(100vh - 76px);
      border-right: 1px solid rgba(0, 229, 255, 0.2);
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
    }

    .sidebar .nav-link {
      color: #dcefff;
      padding: 15px 20px;
      margin: 5px 10px;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .sidebar .nav-link:hover, .sidebar .nav-link.active {
      background: linear-gradient(135deg, var(--primary), #0099cc);
      color: var(--dark-blue);
      transform: translateX(5px);
      box-shadow: 0 4px 15px rgba(0, 229, 255, 0.3);
    }

    .sidebar .nav-link i {
      width: 25px;
      text-align: center;
    }

    .main-content {
      padding: 30px;
      background: rgba(255, 255, 255, 0.02);
      min-height: calc(100vh - 76px);
    }

    .dashboard-card {
      background: linear-gradient(135deg, rgba(0, 20, 60, 0.8), rgba(0, 40, 100, 0.6));
      border: 1px solid rgba(0, 229, 255, 0.2);
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 25px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .dashboard-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 35px rgba(0, 229, 255, 0.2);
    }

    .stat-card {
      background: linear-gradient(135deg, var(--light-blue), var(--dark-blue));
      border: 1px solid rgba(0, 229, 255, 0.3);
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      transition: all 0.3s ease;
    }

    .stat-card:hover {
      transform: scale(1.05);
      box-shadow: 0 10px 25px rgba(0, 229, 255, 0.2);
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      margin: 10px 0;
      background: linear-gradient(135deg, var(--primary), #00b8cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .stat-icon {
      font-size: 2rem;
      margin-bottom: 10px;
      opacity: 0.8;
    }

    /* Enhanced Table Visibility */
    .table-custom {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid rgba(0, 229, 255, 0.3);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .table-custom th {
      background: linear-gradient(135deg, var(--primary), #0099cc);
      color: var(--dark-blue);
      font-weight: 700;
      padding: 18px 15px;
      border: none;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .table-custom td {
      padding: 16px 15px;
      border-color: rgba(0, 229, 255, 0.2);
      color: #ffffff;
      font-weight: 500;
      background: rgba(255, 255, 255, 0.05);
      font-size: 0.95rem;
    }

    .table-custom tbody tr:nth-child(even) td {
      background: rgba(255, 255, 255, 0.08);
    }

    .table-custom tbody tr:hover td {
      background: rgba(0, 229, 255, 0.15);
      transform: scale(1.01);
      transition: all 0.2s ease;
    }

    .table-custom .badge {
      font-size: 0.85rem;
      padding: 6px 12px;
      font-weight: 600;
    }

    .btn-glow {
      background: linear-gradient(135deg, var(--primary), #0099cc);
      border: none;
      border-radius: 8px;
      color: var(--dark-blue);
      font-weight: 600;
      padding: 10px 20px;
      transition: all 0.3s ease;
    }

    .btn-glow:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 229, 255, 0.4);
      color: var(--dark-blue);
    }

    .chart-container {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      padding: 20px;
      border: 1px solid rgba(0, 229, 255, 0.2);
    }

    .welcome-banner {
      background: linear-gradient(135deg, rgba(0, 229, 255, 0.1), rgba(0, 150, 255, 0.1));
      border: 1px solid rgba(0, 229, 255, 0.3);
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 30px;
      backdrop-filter: blur(10px);
    }

    .badge-custom {
      background: linear-gradient(135deg, var(--primary), #0099cc);
      color: var(--dark-blue);
      padding: 8px 15px;
      border-radius: 20px;
      font-weight: 600;
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="index.php">
        <i class="fas fa-robot me-2"></i>AI Career Guidance
      </a>
      <div class="navbar-nav ms-auto">
        <span class="navbar-text me-3">
          <i class="fas fa-user-shield me-2"></i>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>
        </span>
        <a class="btn btn-outline-light btn-sm" href="logout.php">
          <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
      </div>
    </div>
  </nav>

  <div class="container-fluid" style="margin-top: 76px;">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3 col-lg-2 sidebar d-md-block">
        <div class="position-sticky pt-3">
          <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link active" href="admin.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="admin_results.php">
                <i class="fas fa-chart-bar"></i> View Results
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="manage_users.php">
                <i class="fas fa-users"></i> Manage Users
              </a>
            </li>
            <li class="nav-item">
                 <a class="nav-link" href="manage_academic.php">
                 <i class="fas fa-graduation-cap"></i> Academic Backgrounds
             </a>
             </li>
              <li class="nav-item">
                  <a class="nav-link" href="manage_careers.php">
                      <i class="fas fa-briefcase"></i> Career Roles
                  </a>
              </li>


            <li class="nav-item">
              <a class="nav-link" href="reports.php">
                <i class="fas fa-file-alt"></i> Reports
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php">
                <i class="fas fa-home"></i> Back to Site
              </a>
            </li>
          </ul>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-md-9 col-lg-10 main-content">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
          <div class="row align-items-center">
            <div class="col-md-8">
              <h2 class="mb-2">Welcome back, Administrator! 👋</h2>
              <p class="mb-0 text-light">Here's what's happening with your career guidance system today.</p>
            </div>
            <div class="col-md-4 text-end">
              <span class="badge-custom">
                <i class="fas fa-calendar me-1"></i><?php echo date('F j, Y'); ?>
              </span>
            </div>
          </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
          <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
              <div class="stat-icon text-primary">
                <i class="fas fa-users"></i>
              </div>
              <div class="stat-number">
                <?php
                $user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'")->fetch_assoc()['count'];
                echo $user_count;
                ?>
              </div>
              <div class="text-light">Total Students</div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
              <div class="stat-icon text-success">
                <i class="fas fa-user-check"></i>
              </div>
              <div class="stat-number">
                <?php
                $profile_count = $conn->query("SELECT COUNT(*) as count FROM student_profiles")->fetch_assoc()['count'];
                echo $profile_count;
                ?>
              </div>
              <div class="text-light">Profiles Completed</div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
              <div class="stat-icon text-info">
                <i class="fas fa-chart-line"></i>
              </div>
              <div class="stat-number">
                <?php
                $suggestion_count = $conn->query("SELECT COUNT(*) as count FROM career_suggestions")->fetch_assoc()['count'];
                echo $suggestion_count;
                ?>
              </div>
              <div class="text-light">Career Suggestions</div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
              <div class="stat-icon text-warning">
                <i class="fas fa-envelope"></i>
              </div>
              <div class="stat-number">
                <?php
                $message_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages")->fetch_assoc()['count'];
                echo $message_count;
                ?>
              </div>
              <div class="text-light">Messages</div>
            </div>
          </div>
        </div>

        <!-- Charts and Recent Activity -->
        <div class="row">
          <!-- Recent Suggestions -->
          <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
              <h4 class="mb-4"><i class="fas fa-clock me-2"></i>Recent Career Suggestions</h4>
              <div class="table-responsive">
                <table class="table table-custom">
                  <thead>
                    <tr>
                      <th>Student</th>
                      <th>Academic Background</th>
                      <th>Career Role</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $recent_sql = "SELECT u.full_name, ab.background_name, cr.role_name, cs.suggested_at 
                                  FROM career_suggestions cs
                                  JOIN student_profiles sp ON cs.student_profile_id = sp.id
                                  JOIN users u ON sp.user_id = u.id
                                  JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id
                                  JOIN career_roles cr ON cs.career_role_id = cr.id
                                  ORDER BY cs.suggested_at DESC 
                                  LIMIT 6";
                    $recent_result = $conn->query($recent_sql);
                    
                    if ($recent_result->num_rows > 0) {
                        while($row = $recent_result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><strong>" . htmlspecialchars($row['full_name']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars(str_replace('_', ' ', $row['background_name'])) . "</td>";
                            echo "<td><span class='badge bg-info'>" . htmlspecialchars($row['role_name']) . "</span></td>";
                            echo "<td>" . date('M j, Y', strtotime($row['suggested_at'])) . "</td>";
                            echo "<td><a href='admin_results.php' class='btn btn-glow btn-sm'>View</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center py-4'>No career suggestions found yet</td></tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Quick Stats -->
          <div class="col-lg-4 mb-4">
            <div class="dashboard-card">
              <h4 class="mb-4"><i class="fas fa-chart-pie me-2"></i>Quick Stats</h4>
              
              <!-- Academic Background Distribution -->
              <div class="mb-4">
                <h6 class="text-light mb-3">Academic Backgrounds</h6>
                <?php
                $academic_sql = "SELECT ab.background_name, COUNT(*) as count 
                                FROM student_profiles sp 
                                JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id 
                                GROUP BY ab.background_name";
                $academic_result = $conn->query($academic_sql);
                
                while($row = $academic_result->fetch_assoc()) {
                    $percentage = ($row['count'] / max($profile_count, 1)) * 100;
                    echo '
                    <div class="mb-2">
                      <div class="d-flex justify-content-between mb-1">
                        <span class="text-light">' . htmlspecialchars(str_replace('_', ' ', $row['background_name'])) . '</span>
                        <span class="text-light">' . $row['count'] . '</span>
                      </div>
                      <div class="progress" style="height: 6px; background: rgba(255,255,255,0.1);">
                        <div class="progress-bar" style="width: ' . $percentage . '%; background: var(--primary);"></div>
                      </div>
                    </div>';
                }
                ?>
              </div>

              <!-- Popular Career Fields -->
              <div>
                <h6 class="text-light mb-3">Top Career Fields</h6>
                <?php
                $career_sql = "SELECT cr.role_name, COUNT(*) as count 
                              FROM career_suggestions cs 
                              JOIN career_roles cr ON cs.career_role_id = cr.id 
                              GROUP BY cr.role_name 
                              ORDER BY count DESC 
                              LIMIT 5";
                $career_result = $conn->query($career_sql);
                
                while($row = $career_result->fetch_assoc()) {
                    echo '
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded" style="background: rgba(255,255,255,0.05);">
                      <span class="text-light">' . htmlspecialchars($row['role_name']) . '</span>
                      <span class="badge bg-primary">' . $row['count'] . '</span>
                    </div>';
                }
                ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="row">
          <div class="col-12">
            <div class="dashboard-card text-center">
              <h4 class="mb-4">Quick Actions</h4>
              <div class="row">
                <div class="col-md-3 mb-3">
                  <a href="admin_results.php" class="btn btn-glow w-100 py-3">
                    <i class="fas fa-chart-bar fa-2x mb-2"></i><br>
                    View All Results
                  </a>
                </div>
                <div class="col-md-3 mb-3">
                  <a href="manage_users.php" class="btn btn-glow w-100 py-3">
                    <i class="fas fa-users fa-2x mb-2"></i><br>
                    Manage Users
                  </a>
                </div>
                <div class="col-md-3 mb-3">
                  <a href="reports.php" class="btn btn-glow w-100 py-3">
                    <i class="fas fa-file-pdf fa-2x mb-2"></i><br>
                    Generate Reports
                  </a>
                </div>
                <div class="col-md-3 mb-3">
                  <a href="settings.php" class="btn btn-glow w-100 py-3">
                    <i class="fas fa-cogs fa-2x mb-2"></i><br>
                    System Settings
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>