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
    <title>Admin Results - AI Career Guidance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('images/photo3.jpg');
            background-size: cover;
            min-height: 100vh;
            color: white;
        }
        .navbar { background: rgba(0,20,60,0.9); }
        .content-box {
            background: rgba(0,20,60,0.85);
            border-radius: 15px;
            padding: 30px;
            margin: 120px auto 50px;
            max-width: 1200px;
        }
        .table-custom {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .table-custom th {
            background: rgba(0,229,255,0.3);
            color: #00e5ff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">AI Career Guidance</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin.php">Admin Dashboard</a>
                <a class="nav-link active" href="admin_results.php">View Results</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container content-box">
        <h2 class="text-center mb-4" style="color:#00e5ff;">Career Guidance Results</h2>
        
        <!-- Career Suggestions -->
        <div class="mb-5">
            <h4>Career Suggestions</h4>
            <div class="table-responsive">
                <table class="table table-custom table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Career Role</th>
                            <th>Match Score</th>
                            <th>Suggested At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $suggestions_sql = "SELECT u.username, u.full_name, cr.role_name, cs.match_score, cs.suggested_at 
                                           FROM career_suggestions cs
                                           JOIN student_profiles sp ON cs.student_profile_id = sp.id
                                           JOIN users u ON sp.user_id = u.id
                                           JOIN career_roles cr ON cs.career_role_id = cr.id
                                           ORDER BY cs.suggested_at DESC";
                        $suggestions_result = $conn->query($suggestions_sql);
                        
                        if ($suggestions_result->num_rows > 0) {
                            while($row = $suggestions_result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['full_name']) . " (" . htmlspecialchars($row['username']) . ")</td>";
                                echo "<td>" . htmlspecialchars($row['role_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['match_score']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['suggested_at']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No career suggestions found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Student Profiles -->
        <div class="mb-5">
            <h4>Student Profiles</h4>
            <div class="table-responsive">
                <table class="table table-custom table-striped">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Academic Background</th>
                            <th>CV File</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $profiles_sql = "SELECT u.username, u.full_name, ab.background_name, sp.cv_filename, sp.updated_at
                                        FROM student_profiles sp
                                        JOIN users u ON sp.user_id = u.id
                                        JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id
                                        ORDER BY sp.updated_at DESC";
                        $profiles_result = $conn->query($profiles_sql);
                        
                        if ($profiles_result->num_rows > 0) {
                            while($row = $profiles_result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['background_name']) . "</td>";
                                echo "<td>" . ($row['cv_filename'] ? htmlspecialchars($row['cv_filename']) : 'No CV') . "</td>";
                                echo "<td>" . htmlspecialchars($row['updated_at']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No student profiles found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Contact Messages -->
        <div>
            <h4>Contact Messages</h4>
            <div class="table-responsive">
                <table class="table table-custom table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Submitted At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contacts_sql = "SELECT name, email, message, submitted_at FROM contact_messages ORDER BY submitted_at DESC";
                        $contacts_result = $conn->query($contacts_sql);
                        
                        if ($contacts_result->num_rows > 0) {
                            while($row = $contacts_result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars(substr($row['message'], 0, 50)) . "...</td>";
                                echo "<td>" . htmlspecialchars($row['submitted_at']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No contact messages found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>