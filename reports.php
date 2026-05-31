<?php
require_once 'auth_check.php';
require_once 'config.php';
check_admin();

// Generate report data
$total_students = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'")->fetch_assoc()['count'];
$total_profiles = $conn->query("SELECT COUNT(*) as count FROM student_profiles")->fetch_assoc()['count'];
$total_suggestions = $conn->query("SELECT COUNT(*) as count FROM career_suggestions")->fetch_assoc()['count'];

// Academic background distribution
$academic_stats = $conn->query("
    SELECT ab.background_name, COUNT(*) as count 
    FROM student_profiles sp 
    JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id 
    GROUP BY ab.background_name
");

// Top career suggestions
$career_stats = $conn->query("
    SELECT cr.role_name, COUNT(*) as count 
    FROM career_suggestions cs 
    JOIN career_roles cr ON cs.career_role_id = cr.id 
    GROUP BY cr.role_name 
    ORDER BY count DESC 
    LIMIT 10
");

// Monthly growth
$monthly_growth = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
    FROM users 
    WHERE role = 'student' 
    GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
    ORDER BY month DESC 
    LIMIT 6
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - AI Career Guidance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .report-card {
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
                    <h2><i class="fas fa-chart-bar me-2"></i>System Reports</h2>
                    <div>
                        <button class="btn btn-glow me-2" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Print Report
                        </button>
                        <a href="admin.php" class="btn btn-glow">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="report-card text-center">
                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                            <h3><?php echo $total_students; ?></h3>
                            <p class="mb-0">Total Students</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card text-center">
                            <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                            <h3><?php echo $total_profiles; ?></h3>
                            <p class="mb-0">Profiles Completed</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card text-center">
                            <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                            <h3><?php echo $total_suggestions; ?></h3>
                            <p class="mb-0">Career Suggestions</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card text-center">
                            <i class="fas fa-percentage fa-3x text-warning mb-3"></i>
                            <h3><?php echo $total_profiles > 0 ? round(($total_profiles / $total_students) * 100, 1) : 0; ?>%</h3>
                            <p class="mb-0">Completion Rate</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="dashboard-card">
                            <h4 class="mb-4">Academic Background Distribution</h4>
                            <canvas id="academicChart" height="250"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="dashboard-card">
                            <h4 class="mb-4">Top Career Suggestions</h4>
                            <canvas id="careerChart" height="250"></canvas>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h4 class="mb-4">User Growth (Last 6 Months)</h4>
                            <canvas id="growthChart" height="100"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Data Tables -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="dashboard-card">
                            <h4 class="mb-4">Academic Background Details</h4>
                            <div class="table-responsive">
                                <table class="table table-dark table-striped">
                                    <thead>
                                        <tr>
                                            <th>Background</th>
                                            <th>Students</th>
                                            <th>Percentage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $academic_stats->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars(str_replace('_', ' ', $row['background_name'])); ?></td>
                                            <td><?php echo $row['count']; ?></td>
                                            <td><?php echo round(($row['count'] / max($total_profiles, 1)) * 100, 1); ?>%</td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="dashboard-card">
                            <h4 class="mb-4">Top Career Roles</h4>
                            <div class="table-responsive">
                                <table class="table table-dark table-striped">
                                    <thead>
                                        <tr>
                                            <th>Career Role</th>
                                            <th>Suggestions</th>
                                            <th>Percentage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $career_stats->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['role_name']); ?></td>
                                            <td><?php echo $row['count']; ?></td>
                                            <td><?php echo round(($row['count'] / max($total_suggestions, 1)) * 100, 1); ?>%</td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Academic Background Chart
        const academicCtx = document.getElementById('academicChart').getContext('2d');
        new Chart(academicCtx, {
            type: 'doughnut',
            data: {
                labels: [<?php
                    $academic_stats->data_seek(0);
                    $labels = [];
                    while($row = $academic_stats->fetch_assoc()) {
                        $labels[] = "'" . str_replace('_', ' ', $row['background_name']) . "'";
                    }
                    echo implode(', ', $labels);
                ?>],
                datasets: [{
                    data: [<?php
                        $academic_stats->data_seek(0);
                        $data = [];
                        while($row = $academic_stats->fetch_assoc()) {
                            $data[] = $row['count'];
                        }
                        echo implode(', ', $data);
                    ?>],
                    backgroundColor: [
                        '#00e5ff', '#0099cc', '#0066cc', '#003366', '#001433',
                        '#00d4aa', '#ffbe0b', '#ff6b6b', '#9b59b6', '#34495e'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: 'white' }
                    }
                }
            }
        });

        // Career Suggestions Chart
        const careerCtx = document.getElementById('careerChart').getContext('2d');
        new Chart(careerCtx, {
            type: 'bar',
            data: {
                labels: [<?php
                    $career_stats->data_seek(0);
                    $labels = [];
                    while($row = $career_stats->fetch_assoc()) {
                        $labels[] = "'" . $row['role_name'] . "'";
                    }
                    echo implode(', ', $labels);
                ?>],
                datasets: [{
                    label: 'Number of Suggestions',
                    data: [<?php
                        $career_stats->data_seek(0);
                        $data = [];
                        while($row = $career_stats->fetch_assoc()) {
                            $data[] = $row['count'];
                        }
                        echo implode(', ', $data);
                    ?>],
                    backgroundColor: '#00e5ff'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, ticks: { color: 'white' } },
                    x: { ticks: { color: 'white' } }
                }
            }
        });

        // Growth Chart
        const growthCtx = document.getElementById('growthChart').getContext('2d');
        new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: [<?php
                    $monthly_growth->data_seek(0);
                    $labels = [];
                    while($row = $monthly_growth->fetch_assoc()) {
                        $labels[] = "'" . $row['month'] . "'";
                    }
                    echo implode(', ', $labels);
                ?>],
                datasets: [{
                    label: 'New Students',
                    data: [<?php
                        $monthly_growth->data_seek(0);
                        $data = [];
                        while($row = $monthly_growth->fetch_assoc()) {
                            $data[] = $row['count'];
                        }
                        echo implode(', ', $data);
                    ?>],
                    borderColor: '#00e5ff',
                    backgroundColor: 'rgba(0, 229, 255, 0.1)',
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { ticks: { color: 'white' } },
                    x: { ticks: { color: 'white' } }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>