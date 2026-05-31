<?php
require_once 'auth_check.php';
require_once 'config.php';
check_admin();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_settings'])) {
        // In a real application, you would save these to a settings table
        $_SESSION['message'] = "System settings updated successfully";
        header("Location: settings.php");
        exit();
    }
    
    if (isset($_POST['backup_database'])) {
        // Simple backup simulation
        $backup_file = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $_SESSION['message'] = "Database backup created: " . $backup_file;
        header("Location: settings.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - AI Career Guidance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #00e5ff;
            --dark-blue: #001433;
        }
        body {
            background: linear-gradient(135deg, #001433 0%, #003366 100%);
            min-height: 100vh;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .dashboard-card {
            background: linear-gradient(135deg, rgba(0, 20, 60, 0.8), rgba(0, 40, 100, 0.6));
            border: 1px solid rgba(0, 229, 255, 0.2);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            backdrop-filter: blur(10px);
        }
        .btn-glow {
            background: linear-gradient(135deg, var(--primary), #0099cc);
            border: none;
            border-radius: 8px;
            color: var(--dark-blue);
            font-weight: 600;
        }
        .setting-group {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
    </style>
</head>
<body>
    <?php include 'admin_navbar.php'; ?>

    <div class="container-fluid" style="margin-top: 76px;">
        <div class="row">
            <?php include 'admin_sidebar.php'; ?>

            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-cogs me-2"></i>System Settings</h2>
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

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- AI Model Settings -->
                            <div class="dashboard-card">
                                <h4 class="mb-4"><i class="fas fa-robot me-2"></i>AI Model Settings</h4>
                                
                                <div class="setting-group">
                                    <label class="form-label">Confidence Threshold</label>
                                    <input type="range" class="form-range" min="0" max="100" value="75">
                                    <small class="text-muted">Adjust the minimum confidence level for career suggestions</small>
                                </div>

                                <div class="setting-group">
                                    <label class="form-label">Maximum Suggestions</label>
                                    <select class="form-select" name="max_suggestions">
                                        <option value="3">3 Suggestions</option>
                                        <option value="5" selected>5 Suggestions</option>
                                        <option value="10">10 Suggestions</option>
                                    </select>
                                </div>

                                <div class="setting-group">
                                    <label class="form-label">Model Version</label>
                                    <select class="form-select" name="model_version">
                                        <option value="1.0">Version 1.0 (Standard)</option>
                                        <option value="1.1" selected>Version 1.1 (Enhanced)</option>
                                        <option value="2.0">Version 2.0 (Beta)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Notification Settings -->
                            <div class="dashboard-card">
                                <h4 class="mb-4"><i class="fas fa-bell me-2"></i>Notification Settings</h4>
                                
                                <div class="setting-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="email_notifications" checked>
                                        <label class="form-check-label" for="email_notifications">Email Notifications</label>
                                    </div>
                                </div>

                                <div class="setting-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="new_user_alerts" checked>
                                        <label class="form-check-label" for="new_user_alerts">New User Alerts</label>
                                    </div>
                                </div>

                                <div class="setting-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="system_errors" checked>
                                        <label class="form-check-label" for="system_errors">System Error Reports</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <!-- System Maintenance -->
                            <div class="dashboard-card">
                                <h4 class="mb-4"><i class="fas fa-tools me-2"></i>System Maintenance</h4>
                                
                                <div class="setting-group">
                                    <label class="form-label">Database Backup</label>
                                    <div class="d-grid gap-2">
                                        <button type="submit" name="backup_database" class="btn btn-glow">
                                            <i class="fas fa-download me-2"></i>Create Backup
                                        </button>
                                    </div>
                                    <small class="text-muted">Last backup: Never</small>
                                </div>

                                <div class="setting-group">
                                    <label class="form-label">Cache Management</label>
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-warning">
                                            <i class="fas fa-broom me-2"></i>Clear Cache
                                        </button>
                                    </div>
                                </div>

                                <div class="setting-group">
                                    <label class="form-label">System Logs</label>
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-info">
                                            <i class="fas fa-file-alt me-2"></i>View Logs
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Settings -->
                            <div class="dashboard-card">
                                <h4 class="mb-4"><i class="fas fa-shield-alt me-2"></i>Security Settings</h4>
                                
                                <div class="setting-group">
                                    <label class="form-label">Session Timeout</label>
                                    <select class="form-select" name="session_timeout">
                                        <option value="30">30 minutes</option>
                                        <option value="60" selected>1 hour</option>
                                        <option value="120">2 hours</option>
                                        <option value="240">4 hours</option>
                                    </select>
                                </div>

                                <div class="setting-group">
                                    <label class="form-label">Password Policy</label>
                                    <select class="form-select" name="password_policy">
                                        <option value="low">Low (6+ characters)</option>
                                        <option value="medium" selected>Medium (8+ characters, mixed case)</option>
                                        <option value="high">High (12+ characters, special characters)</option>
                                    </select>
                                </div>

                                <div class="setting-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="two_factor" checked>
                                        <label class="form-check-label" for="two_factor">Two-Factor Authentication</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="dashboard-card text-center">
                                <button type="submit" name="update_settings" class="btn btn-glow btn-lg">
                                    <i class="fas fa-save me-2"></i>Save All Settings
                                </button>
                                <button type="reset" class="btn btn-outline-light btn-lg ms-3">
                                    <i class="fas fa-undo me-2"></i>Reset to Defaults
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- System Information -->
                <div class="dashboard-card">
                    <h4 class="mb-4"><i class="fas fa-info-circle me-2"></i>System Information</h4>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="setting-group text-center">
                                <i class="fas fa-database fa-2x text-primary mb-2"></i>
                                <h6>Database</h6>
                                <small>MySQL <?php echo $conn->server_info; ?></small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="setting-group text-center">
                                <i class="fas fa-server fa-2x text-success mb-2"></i>
                                <h6>PHP Version</h6>
                                <small><?php echo phpversion(); ?></small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="setting-group text-center">
                                <i class="fas fa-hdd fa-2x text-warning mb-2"></i>
                                <h6>Disk Usage</h6>
                                <small>1.2 GB / 10 GB</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="setting-group text-center">
                                <i class="fas fa-users fa-2x text-info mb-2"></i>
                                <h6>Active Users</h6>
                                <small>24 Online</small>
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