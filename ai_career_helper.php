<?php
require_once 'auth_check.php';
require_once 'config.php';
check_student();

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? 'career_advice';

// Get student profile data
$profile_sql = "SELECT sp.*, ab.background_name, 
                GROUP_CONCAT(DISTINCT s.skill_name) as skills,
                GROUP_CONCAT(DISTINCT i.interest_name) as interests
                FROM student_profiles sp
                LEFT JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id
                LEFT JOIN student_skills ss ON sp.id = ss.student_profile_id
                LEFT JOIN skills s ON ss.skill_id = s.id
                LEFT JOIN student_interests si ON sp.id = si.student_profile_id
                LEFT JOIN interests i ON si.interest_id = i.id
                WHERE sp.user_id = ?
                GROUP BY sp.id";
$stmt = $conn->prepare($profile_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

if ($action === 'career_advice') {
    // AI Career Advice based on profile
    $advice = generateAICareerAdvice($profile);
    echo json_encode(['advice' => $advice]);
} elseif ($action === 'learning_path') {
    // AI Learning Path
    $learning_path = generateLearningPath($profile);
    echo json_encode(['learning_path' => $learning_path]);
}

function generateAICareerAdvice($profile) {
    $background = $profile['background_name'] ?? '';
    $skills = $profile['skills'] ? explode(',', $profile['skills']) : [];
    $interests = $profile['interests'] ? explode(',', $profile['interests']) : [];
    
    $advice = "Based on your {$background} background, ";
    
    if (count($skills) > 0) {
        $advice .= "strong skills in " . implode(', ', array_slice($skills, 0, 3)) . ", ";
    }
    
    if (count($interests) > 0) {
        $advice .= "and interests in " . implode(', ', array_slice($interests, 0, 3)) . ", ";
    }
    
    $advice .= "I recommend focusing on roles that combine your technical abilities with your passions. Consider building projects that showcase both your coding skills and creative problem-solving abilities.";
    
    return $advice;
}

function generateLearningPath($profile) {
    $skills = $profile['skills'] ? explode(',', $profile['skills']) : [];
    $interests = $profile['interests'] ? explode(',', $profile['interests']) : [];
    
    $path = "Your personalized learning path:\n\n";
    
    if (in_array('Programming_Python', $skills) || in_array('Machine_Learning', $interests)) {
        $path .= "• Master Python for Data Science\n";
        $path .= "• Learn ML libraries (scikit-learn, TensorFlow)\n";
        $path .= "• Build data analysis projects\n";
    }
    
    if (in_array('Web_Development', $skills) || in_array('Web_Apps', $interests)) {
        $path .= "• Advanced JavaScript frameworks (React, Vue)\n";
        $path .= "• Backend development (Node.js, Django)\n";
        $path .= "• Database management (MySQL, MongoDB)\n";
    }
    
    if (in_array('Cloud_Computing', $skills) || in_array('Cloud', $interests)) {
        $path .= "• AWS/Azure certification preparation\n";
        $path .= "• DevOps tools (Docker, Kubernetes)\n";
        $path .= "• Infrastructure as Code (Terraform)\n";
    }
    
    $path .= "\nFocus on building a strong portfolio with real-world projects!";
    
    return nl2br($path);
}
?>