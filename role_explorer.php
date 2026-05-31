 

        <?php
require_once 'auth_check.php';
require_once 'config.php';
require_once 'adzuna_config.php'; // Add Adzuna config
check_student();

$role_name = $_GET['role'] ?? 'Software Developer';
$user_id = $_SESSION['user_id'];

// Get role details from database
$role_sql = "SELECT cr.*, cf.field_name, cf.description as field_description, 
                    cf.growth_prospects, cf.average_salary_range
             FROM career_roles cr
             JOIN career_fields cf ON cr.career_field_id = cf.id
             WHERE cr.role_name LIKE ? OR cr.description LIKE ?
             LIMIT 1";
$stmt = $conn->prepare($role_sql);
$search_term = "%$role_name%";
$stmt->bind_param("ss", $search_term, $search_term);
$stmt->execute();
$role_result = $stmt->get_result();
$role_data = $role_result->fetch_assoc();

// If no exact match found, get similar roles
if (!$role_data) {
    $fallback_sql = "SELECT * FROM career_roles WHERE role_name LIKE ? LIMIT 1";
    $fallback_stmt = $conn->prepare($fallback_sql);
    $fallback_term = "%" . explode(' ', $role_name)[0] . "%";
    $fallback_stmt->bind_param("s", $fallback_term);
    $fallback_stmt->execute();
    $role_data = $fallback_stmt->get_result()->fetch_assoc();
}

// Get student's skills and interests for personalized recommendations
$student_sql = "SELECT 
                GROUP_CONCAT(DISTINCT s.skill_name) as skills,
                GROUP_CONCAT(DISTINCT i.interest_name) as interests,
                ab.background_name as academic_background
                FROM student_profiles sp
                LEFT JOIN student_skills ss ON sp.id = ss.student_profile_id
                LEFT JOIN skills s ON ss.skill_id = s.id
                LEFT JOIN student_interests si ON sp.id = si.student_profile_id
                LEFT JOIN interests i ON si.interest_id = i.id
                LEFT JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id
                WHERE sp.user_id = ?
                GROUP BY sp.id";
$student_stmt = $conn->prepare($student_sql);
$student_stmt->bind_param("i", $user_id);
$student_stmt->execute();
$student_data = $student_stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore <?php echo htmlspecialchars($role_name); ?> - AI Career Guidance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: linear-gradient(135deg, #001432, #003366);
        color: white !important;
        min-height: 100vh;
    }
    .navbar { background: rgba(0,20,60,0.95); }
    .role-header {
        background: rgba(0,40,80,0.9);
        border-radius: 15px;
        padding: 30px;
        margin: 100px auto 30px;
        max-width: 1200px;
        border-left: 5px solid #00e5ff;
        color: white !important;
    }
    .info-card {
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid rgba(0,229,255,0.3);
        color: white !important;
    }
    .skill-badge {
        background: #00e5ff;
        color: #001433 !important;
        padding: 8px 15px;
        border-radius: 20px;
        margin: 5px;
        display: inline-block;
    }
    .btn-explore {
        background: linear-gradient(45deg, #00e5ff, #007bff);
        color: white !important;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        margin: 10px 5px;
    }
    .roadmap-step {
        background: rgba(0,229,255,0.1);
        border-radius: 10px;
        padding: 15px;
        margin: 10px 0;
        border-left: 4px solid #00e5ff;
        color: white !important;
    }
    .job-search-section {
        background: rgba(40,167,69,0.1);
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
        border: 1px solid #28a745;
        color: white !important;
    }
    .loading-spinner {
        display: none;
        text-align: center;
        padding: 20px;
        color: white !important;
    }
    .job-card {
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
        padding: 15px;
        margin: 10px 0;
        border-left: 3px solid #28a745;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        color: white !important;
    }
    .job-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    .salary-badge {
        background: #28a745;
        color: white !important;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        margin-left: 5px;
    }
    
    /* Text color overrides */
    * {
        color: white !important;
    }
    h1, h2, h3, h4, h5, h6, p, span, div, li, ul, ol {
        color: white !important;
    }
    .text-muted {
        color: rgba(255,255,255,0.7) !important;
    }
    .skill-badge, .badge:not(.bg-secondary) {
        color: #001433 !important;
    }
    a.text-info {
        color: #00e5ff !important;
    }
    .roadmap-step h6,
    .roadmap-step p,
    .roadmap-step small {
        color: white !important;
    }
    .roadmap-step .text-muted {
        color: rgba(255,255,255,0.7) !important;
    }
    
    /* Specific overrides for roadmap content */
    .info-card h4,
    .info-card h5,
    .info-card h6,
    .info-card p,
    .info-card li,
    .info-card ul {
        color: white !important;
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
                    <li class="nav-item"><a class="nav-link" href="student.php">Student</a></li>
                    <li class="nav-item"><a class="nav-link" href="career.php">Career</a></li>
                    <li class="nav-item"><a class="nav-link active" href="role_explorer.php">Role Explorer</a></li>
                    <li class="nav-item"><a class="nav-link" href="job_search.php">Job Search</a></li>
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

    <!-- Role Header -->
    <div class="container">
        <div class="role-header">
            <div class="row">
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold"><?php echo htmlspecialchars($role_data['role_name'] ?? $role_name); ?></h1>
                    <p class="lead"><?php echo htmlspecialchars($role_data['field_name'] ?? 'Technology Field'); ?></p>
                    <p class="mb-3"><?php echo htmlspecialchars($role_data['description'] ?? 'A promising career path in technology with great growth opportunities.'); ?></p>
                    
                    <div class="d-flex flex-wrap gap-3 mb-3">
                        <span class="badge bg-success fs-6">
                            <i class="fas fa-money-bill-wave"></i> 
                            <?php echo htmlspecialchars($role_data['average_salary'] ?? 'PKR 80,000 - 150,000'); ?>
                        </span>
                        <span class="badge bg-info fs-6">
                            <i class="fas fa-chart-line"></i> 
                            <?php echo htmlspecialchars($role_data['job_outlook'] ?? $role_data['growth_prospects'] ?? 'Excellent'); ?> Outlook
                        </span>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-explore" onclick="searchJobsForRole()">
                        <i class="fas fa-search"></i> Find Jobs
                    </button>
                    <button class="btn btn-explore" onclick="getLearningResources()">
                        <i class="fas fa-graduation-cap"></i> Learn Skills
                    </button>
                </div>
            </div>
        </div>

        <!-- Live Job Search Section -->
        <div class="job-search-section" id="jobSearchSection" style="display: none;">
            <h4><i class="fas fa-search"></i> Live Jobs for <?php echo htmlspecialchars($role_data['role_name'] ?? $role_name); ?></h4>
            <p>Real-time job opportunities from Adzuna API:</p>
            
            <div class="loading-spinner" id="jobLoading">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Searching for live jobs...</p>
            </div>
            
            <div id="jobResults" class="mt-3"></div>
        </div>

        <!-- Main Content -->
        <div class="row mt-4">
            <!-- Left Column -->
            <div class="col-md-8">
                <!-- Role Description -->
                <div class="info-card">
                    <h4><i class="fas fa-info-circle"></i> Role Overview</h4>
                    <p><?php echo htmlspecialchars($role_data['description'] ?? getDefaultDescription($role_name)); ?></p>
                    
                    <h5 class="mt-4">Key Responsibilities:</h5>
                    <ul>
                        <?php foreach (getRoleResponsibilities($role_name) as $responsibility): ?>
                            <li><?php echo $responsibility; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Career Roadmap -->
                <div class="info-card">
                    <h4><i class="fas fa-road"></i> Career Roadmap</h4>
                    <?php foreach (getCareerRoadmap($role_name) as $step): ?>
                        <div class="roadmap-step">
                            <h6><?php echo $step['title']; ?></h6>
                            <p class="mb-1"><?php echo $step['duration']; ?></p>
                            <small class="text-muted"><?php echo $step['description']; ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-4">
                <!-- Required Skills -->
                <div class="info-card">
                    <h4><i class="fas fa-tools"></i> Required Skills</h4>
                    <?php foreach (getRequiredSkills($role_name) as $skill): ?>
                        <span class="skill-badge"><?php echo $skill; ?></span>
                    <?php endforeach; ?>
                </div>

                <!-- Learning Resources -->
                <div class="info-card">
                    <h4><i class="fas fa-book"></i> Learning Resources</h4>
                    <?php foreach (getLearningResources($role_name) as $resource): ?>
                        <div class="mb-2">
                            <strong><?php echo $resource['title']; ?>:</strong>
                            <br>
                            <a href="<?php echo $resource['link']; ?>" target="_blank" class="text-info">
                                <?php echo $resource['platform']; ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Job Search -->
                <div class="info-card">
                    <h4><i class="fas fa-briefcase"></i> Job Search Tips</h4>
                    <ul>
                        <li>Build a strong portfolio with projects</li>
                        <li>Contribute to open-source projects</li>
                        <li>Network on LinkedIn with professionals</li>
                        <li>Prepare for technical interviews</li>
                        <li>Attend local tech meetups and events</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row mt-4 mb-5">
            <div class="col-12 text-center">
                <button class="btn btn-explore btn-lg" onclick="searchJobsForRole()">
                    <i class="fas fa-search"></i> Search Jobs for <?php echo htmlspecialchars($role_data['role_name'] ?? $role_name); ?>
                </button>
                <a href="career.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-arrow-left"></i> Back to Career Suggestions
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function searchJobsForRole() {
            const roleName = "<?php echo $role_name; ?>";
            
            // Show job search section
            document.getElementById('jobSearchSection').style.display = 'block';
            
            // Scroll to job search section
            document.getElementById('jobSearchSection').scrollIntoView({ 
                behavior: 'smooth' 
            });
            
            // Show loading spinner
            document.getElementById('jobLoading').style.display = 'block';
            document.getElementById('jobResults').innerHTML = '';

            // Create form data for API call
            const formData = new FormData();
            formData.append('keywords', roleName);
            formData.append('location', '');
            formData.append('country', 'gb');
            formData.append('category', 'it-jobs');

            // Call Adzuna API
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
                            <h4>No jobs found for "${roleName}"</h4>
                            <p class="text-muted">Try searching with different keywords or check back later.</p>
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

        function getLearningResources() {
            const roleName = "<?php echo $role_name; ?>";
            // Scroll to learning resources section
            const learningSection = document.querySelector('.info-card h4 i.fa-book').closest('.info-card');
            learningSection.scrollIntoView({ behavior: 'smooth' });
            
            // Highlight learning resources
            learningSection.style.animation = 'pulse 2s';
            setTimeout(() => {
                learningSection.style.animation = '';
            }, 2000);
        }

        // Add pulse animation for highlighting
        const style = document.createElement('style');
        style.textContent = `
            @keyframes pulse {
                0% { box-shadow: 0 0 0 0 rgba(0, 229, 255, 0.7); }
                70% { box-shadow: 0 0 0 10px rgba(0, 229, 255, 0); }
                100% { box-shadow: 0 0 0 0 rgba(0, 229, 255, 0); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>

<?php
// Helper functions to provide role-specific data
function getDefaultDescription($role_name) {
    $descriptions = [
        'Software Developer' => 'Software developers design, code, test, and maintain software applications. They work across various platforms and technologies to create solutions that meet user needs.',
        'Data Scientist' => 'Data scientists analyze and interpret complex data to help organizations make better decisions. They use statistical methods and machine learning algorithms.',
        'Machine Learning Engineer' => 'ML engineers build and deploy machine learning models that can learn from data and make predictions or decisions without being explicitly programmed.',
        'Cloud DevOps Engineer' => 'DevOps engineers bridge the gap between development and operations, implementing CI/CD pipelines and managing cloud infrastructure.',
        'Cybersecurity Specialist' => 'Cybersecurity professionals protect computer systems and networks from digital attacks and unauthorized access.',
        'UI/UX Designer' => 'UI/UX designers create user-friendly interfaces and experiences that are both functional and aesthetically pleasing.',
    ];
    
    return $descriptions[$role_name] ?? 'A rewarding career path in the technology industry with excellent growth potential and competitive compensation.';
}

function getRoleResponsibilities($role_name) {
    $responsibilities = [
        'Software Developer' => [
            'Designing and implementing software solutions',
            'Writing clean, efficient, and maintainable code',
            'Testing and debugging applications',
            'Collaborating with cross-functional teams',
            'Participating in code reviews',
            'Staying updated with emerging technologies'
        ],
        'Data Scientist' => [
            'Analyzing and interpreting complex datasets',
            'Building predictive models using machine learning',
            'Creating data visualizations and reports',
            'Cleaning and preprocessing data',
            'Communicating insights to stakeholders',
            'Developing data-driven strategies'
        ],
        'Machine Learning Engineer' => [
            'Designing and implementing ML models',
            'Training and optimizing algorithms',
            'Deploying models to production',
            'Monitoring model performance',
            'Processing and analyzing large datasets',
            'Collaborating with data scientists and engineers'
        ],
        'Cloud DevOps Engineer' => [
            'Managing cloud infrastructure (AWS/Azure/GCP)',
            'Implementing CI/CD pipelines',
            'Automating deployment processes',
            'Monitoring system performance',
            'Ensuring system security and compliance',
            'Troubleshooting production issues'
        ]
    ];
    
    return $responsibilities[$role_name] ?? [
        'Problem-solving and critical thinking',
        'Collaborating with team members',
        'Continuous learning and skill development',
        'Meeting project deadlines',
        'Communicating effectively with stakeholders'
    ];
}

function getCareerRoadmap($role_name) {
    $roadmaps = [
        'Software Developer' => [
            ['title' => 'Learn Fundamentals', 'duration' => '3-6 months', 'description' => 'Programming basics, algorithms, data structures'],
            ['title' => 'Build Projects', 'duration' => '6-12 months', 'description' => 'Create portfolio projects, contribute to open source'],
            ['title' => 'Junior Developer', 'duration' => '1-2 years', 'description' => 'Entry-level position, team collaboration'],
            ['title' => 'Mid-Level Developer', 'duration' => '2-4 years', 'description' => 'Technical leadership, complex projects'],
            ['title' => 'Senior Developer', 'duration' => '4+ years', 'description' => 'Architecture decisions, mentoring']
        ],
        'Data Scientist' => [
            ['title' => 'Learn Statistics & Python', 'duration' => '3-6 months', 'description' => 'Basic statistics, Python programming, data analysis'],
            ['title' => 'Master ML Algorithms', 'duration' => '6-12 months', 'description' => 'Machine learning, data visualization, SQL'],
            ['title' => 'Build Portfolio', 'duration' => '6-12 months', 'description' => 'Kaggle competitions, personal projects'],
            ['title' => 'Junior Data Scientist', 'duration' => '1-2 years', 'description' => 'Real-world data analysis, business problems'],
            ['title' => 'Senior Data Scientist', 'duration' => '3+ years', 'description' => 'Advanced modeling, team leadership']
        ]
    ];
    
    return $roadmaps[$role_name] ?? [
        ['title' => 'Foundation Building', 'duration' => '3-6 months', 'description' => 'Learn core concepts and fundamentals'],
        ['title' => 'Skill Development', 'duration' => '6-12 months', 'description' => 'Practice and build practical skills'],
        ['title' => 'Entry Level Position', 'duration' => '1-2 years', 'description' => 'Gain real-world experience'],
        ['title' => 'Career Advancement', 'duration' => '2-4 years', 'description' => 'Specialize and take on more responsibility'],
        ['title' => 'Senior Level', 'duration' => '4+ years', 'description' => 'Leadership and strategic contributions']
    ];
}

function getRequiredSkills($role_name) {
    $skills = [
        'Software Developer' => ['Python', 'JavaScript', 'SQL', 'Git', 'Algorithms', 'Data Structures', 'OOP', 'Testing'],
        'Data Scientist' => ['Python', 'R', 'SQL', 'Statistics', 'Machine Learning', 'Data Visualization', 'Pandas', 'NumPy'],
        'Machine Learning Engineer' => ['Python', 'TensorFlow', 'PyTorch', 'ML Algorithms', 'Data Preprocessing', 'Deep Learning', 'Cloud Platforms'],
        'Cloud DevOps Engineer' => ['AWS/Azure/GCP', 'Docker', 'Kubernetes', 'CI/CD', 'Linux', 'Networking', 'Scripting', 'Monitoring'],
        'Cybersecurity Specialist' => ['Network Security', 'Ethical Hacking', 'Cryptography', 'Security Tools', 'Risk Assessment', 'Incident Response'],
        'UI/UX Designer' => ['Figma', 'User Research', 'Wireframing', 'Prototyping', 'Design Systems', 'Usability Testing']
    ];
    
    return $skills[$role_name] ?? ['Problem Solving', 'Communication', 'Teamwork', 'Continuous Learning', 'Adaptability'];
}

function getLearningResources($role_name) {
    $resources = [
        'Software Developer' => [
            ['title' => 'CS50 Introduction to Computer Science', 'platform' => 'Harvard edX', 'link' => 'https://www.edx.org/cs50'],
            ['title' => 'freeCodeCamp Curriculum', 'platform' => 'freeCodeCamp', 'link' => 'https://www.freecodecamp.org/'],
            ['title' => 'The Odin Project', 'platform' => 'Odin Project', 'link' => 'https://www.theodinproject.com/']
        ],
        'Data Scientist' => [
            ['title' => 'Data Science Specialization', 'platform' => 'Coursera', 'link' => 'https://www.coursera.org/specializations/jhu-data-science'],
            ['title' => 'Kaggle Learn', 'platform' => 'Kaggle', 'link' => 'https://www.kaggle.com/learn'],
            ['title' => 'Fast.ai Practical Deep Learning', 'platform' => 'Fast.ai', 'link' => 'https://course.fast.ai/']
        ]
    ];
    
    return $resources[$role_name] ?? [
        ['title' => 'LinkedIn Learning', 'platform' => 'LinkedIn', 'link' => 'https://www.linkedin.com/learning/'],
        ['title' => 'Coursera Career Paths', 'platform' => 'Coursera', 'link' => 'https://www.coursera.org/'],
        ['title' => 'Udemy Professional Courses', 'platform' => 'Udemy', 'link' => 'https://www.udemy.com/']
    ];
}
?>