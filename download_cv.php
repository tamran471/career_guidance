<?php
require_once 'auth_check.php';
require_once 'config.php';
check_student();

$user_id = $_SESSION['user_id'];

// Fetch CV from database
$sql = "SELECT cv_filename, cv_data FROM student_profiles WHERE user_id = ? AND cv_filename IS NOT NULL";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $filename = $row['cv_filename'];
    $filedata = $row['cv_data'];
    
    // Set headers for download
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . strlen($filedata));
    
    echo $filedata;
    exit();
} else {
    $_SESSION['error'] = "CV not found.";
    header("Location: career.php");
    exit();
}
?>
