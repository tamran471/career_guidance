<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'auth_check.php';
require_once 'config.php';
check_admin();

// Handle career role actions
if (isset($_POST['add_role'])) {
    $role_name = trim($_POST['role_name']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $skills_required = trim($_POST['skills_required']);
    $salary_range = trim($_POST['salary_range']);
    $career_field_id = intval($_POST['career_field_id']);
    
    if (!empty($role_name) && !empty($category)) {
        $stmt = $conn->prepare("INSERT INTO career_roles (role_name, description, career_field_id, average_salary, job_outlook) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $role_name, $description, $career_field_id, $salary_range, $category);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Career role added successfully";
        } else {
            $_SESSION['error'] = "Error adding career role: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Role name and category are required";
    }
}

if (isset($_GET['delete_role'])) {
    $id = intval($_GET['delete_role']);
    
    // Check if role exists
    $check_stmt = $conn->prepare("SELECT role_name FROM career_roles WHERE id = ?");
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("DELETE FROM career_roles WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Career role deleted successfully";
        } else {
            $_SESSION['error'] = "Error deleting career role: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Career role not found";
    }
    header("Location: manage_careers.php");
    exit();
}

// Get all career roles with career field information
$roles = $conn->query("
    SELECT cr.*, cf.field_name 
    FROM career_roles cr 
    LEFT JOIN career_fields cf ON cr.career_field_id = cf.id 
    ORDER BY cf.field_name, cr.role_name
");

// Get career fields for dropdown
$career_fields = $conn->query("SELECT id, field_name FROM career_fields ORDER BY field_name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Career Roles - AI Career Guidance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #00e5ff;
            --dark-blue: #001433;
            --light-blue: #0a2a5a;
        }

        body {
            background: linear-gradient(135deg, #001433 0%, #003366 100%);
            background-attachment: fixed;
            min-height: 100vh;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(0, 20, 60, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--primary);
        }

        .sidebar {
            background: rgba(0, 20, 60, 0.9);
            min-height: calc(100vh - 76px);
            border-right: 1px solid rgba(0, 229, 255, 0.2);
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
        }

        .table-custom {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(0, 229, 255, 0.3);
        }

        .table-custom th {
            background: linear-gradient(135deg, var(--primary), #0099cc);
            color: var(--dark-blue);
            font-weight: 700;
            padding: 15px;
        }

        .table-custom td {
            padding: 15px;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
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
                            <a class="nav-link" href="admin.php">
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
                            <a class="nav-link" href="reports.php">
                                <i class="fas fa-file-alt"></i> Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_academic.php">
                                <i class="fas fa-graduation-cap"></i> Academic Backgrounds
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="manage_careers.php">
                                <i class="fas fa-briefcase"></i> Career Roles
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-briefcase me-2"></i>Manage Career Roles</h2>
                    <a href="admin.php" class="btn btn-glow">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>

                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-4">
                        <div class="dashboard-card">
                            <h4 class="mb-4">Add New Career Role</h4>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Role Name</label>
                                    <input type="text" class="form-control" name="role_name" placeholder="e.g., Software Engineer" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Career Field</label>
                                    <select class="form-select" name="career_field_id" required>
                                        <option value="">Select Career Field</option>
                                        <?php while($field = $career_fields->fetch_assoc()): ?>
                                            <option value="<?php echo $field['id']; ?>"><?php echo htmlspecialchars($field['field_name']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Job Outlook</label>
                                    <select class="form-select" name="category" required>
                                        <option value="">Select Job Outlook</option>
                                        <option value="Excellent">Excellent</option>
                                        <option value="Good">Good</option>
                                        <option value="Average">Average</option>
                                        <option value="Poor">Poor</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3" placeholder="Describe this career role..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Average Salary</label>
                                    <input type="text" class="form-control" name="salary_range" placeholder="e.g., $95,000">
                                </div>
                                <button type="submit" name="add_role" class="btn btn-glow w-100">
                                    <i class="fas fa-plus me-2"></i>Add Career Role
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="dashboard-card">
                            <h4 class="mb-4">Existing Career Roles</h4>
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Role Name</th>
                                            <th>Career Field</th>
                                            <th>Description</th>
                                            <th>Salary</th>
                                            <th>Outlook</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($roles && $roles->num_rows > 0): ?>
                                            <?php while($role = $roles->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $role['id']; ?></td>
                                                <td><strong><?php echo htmlspecialchars($role['role_name']); ?></strong></td>
                                                <td>
                                                    <span class="badge bg-primary"><?php echo htmlspecialchars($role['field_name']); ?></span>
                                                </td>
                                                <td><?php echo htmlspecialchars(substr($role['description'], 0, 50)); ?><?php echo strlen($role['description']) > 50 ? '...' : ''; ?></td>
                                                <td><?php echo htmlspecialchars($role['average_salary']); ?></td>
                                                <td>
                                                    <span class="badge 
                                                        <?php 
                                                        if ($role['job_outlook'] == 'Excellent') echo 'bg-success';
                                                        elseif ($role['job_outlook'] == 'Good') echo 'bg-info';
                                                        elseif ($role['job_outlook'] == 'Average') echo 'bg-warning';
                                                        else echo 'bg-danger';
                                                        ?>
                                                    ">
                                                        <?php echo htmlspecialchars($role['job_outlook']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="?delete_role=<?php echo $role['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this career role?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    <?php 
                                                    if (!$roles) {
                                                        echo "Error loading career roles: " . $conn->error;
                                                    } else {
                                                        echo "No career roles found. Add your first one!";
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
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