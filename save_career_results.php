<?php
require_once 'auth_check.php';
require_once 'config.php';
check_student();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $user_id = $_SESSION['user_id'];
    
    if ($input && isset($input['results'])) {
        try {
            // Begin transaction
            $conn->begin_transaction();
            
            // Get student profile ID
            $profile_sql = "SELECT id FROM student_profiles WHERE user_id = ?";
            $profile_stmt = $conn->prepare($profile_sql);
            $profile_stmt->bind_param("i", $user_id);
            $profile_stmt->execute();
            $profile_result = $profile_stmt->get_result();
            
            if ($profile_result->num_rows > 0) {
                $profile_id = $profile_result->fetch_assoc()['id'];
                
                // Clear previous suggestions
                $clear_sql = "DELETE FROM career_suggestions WHERE student_profile_id = ?";
                $clear_stmt = $conn->prepare($clear_sql);
                $clear_stmt->bind_param("i", $profile_id);
                $clear_stmt->execute();
                
                // Save new suggestions
                $saved_count = 0;
                foreach ($input['results'] as $result) {
                    // Try to find matching career role
                    $career_titles = $result['profile']['careers'];
                    $role_id = null;
                    
                    // Search for each career title until we find a match
                    foreach ($career_titles as $career_title) {
                        $role_sql = "SELECT id FROM career_roles WHERE role_name LIKE ? LIMIT 1";
                        $role_stmt = $conn->prepare($role_sql);
                        $search_term = '%' . $career_title . '%';
                        $role_stmt->bind_param("s", $search_term);
                        $role_stmt->execute();
                        $role_result = $role_stmt->get_result();
                        
                        if ($role_result->num_rows > 0) {
                            $role_id = $role_result->fetch_assoc()['id'];
                            break;
                        }
                    }
                    
                    // If no exact match found, try to find similar role
                    if (!$role_id) {
                        $fallback_sql = "SELECT id FROM career_roles WHERE role_name LIKE ? OR description LIKE ? LIMIT 1";
                        $fallback_stmt = $conn->prepare($fallback_sql);
                        $search_term = '%' . $result['profile']['title'] . '%';
                        $fallback_stmt->bind_param("ss", $search_term, $search_term);
                        $fallback_stmt->execute();
                        $fallback_result = $fallback_stmt->get_result();
                        
                        if ($fallback_result->num_rows > 0) {
                            $role_id = $fallback_result->fetch_assoc()['id'];
                        }
                    }
                    
                    // Insert suggestion if role found
                    if ($role_id) {
                        $insert_sql = "INSERT INTO career_suggestions 
                                      (student_profile_id, career_role_id, match_score, match_reasons, suggested_at) 
                                      VALUES (?, ?, ?, ?, NOW())";
                        $insert_stmt = $conn->prepare($insert_sql);
                        $reasons_json = json_encode([
                            'reasons' => $result['reasons'],
                            'matched_skills' => $result['matchedSkills'] ?? [],
                            'matched_interests' => $result['matchedInterests'] ?? [],
                            'academic_background' => $result['academicBackground'] ?? ''
                        ]);
                        $match_score = min(100, $result['score'] * 10); // Convert to percentage
                        $insert_stmt->bind_param("iids", $profile_id, $role_id, $match_score, $reasons_json);
                        $insert_stmt->execute();
                        $saved_count++;
                    }
                }
                
                $conn->commit();
                
                // Log the activity
                $log_sql = "INSERT INTO system_logs (user_id, action, description) VALUES (?, 'career_suggestions_saved', ?)";
                $log_stmt = $conn->prepare($log_sql);
                $log_description = "Saved $saved_count career suggestions for user $user_id";
                $log_stmt->bind_param("is", $user_id, $log_description);
                $log_stmt->execute();
                
                echo json_encode([
                    'success' => true, 
                    'message' => "Successfully saved $saved_count career suggestions",
                    'saved_count' => $saved_count
                ]);
            } else {
                throw new Exception("Student profile not found. Please complete the questionnaire first.");
            }
        } catch (Exception $e) {
            $conn->rollback();
            error_log("Error saving career results: " . $e->getMessage());
            echo json_encode([
                'success' => false, 
                'error' => $e->getMessage(),
                'debug' => $input['results'] ?? 'No results data'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false, 
            'error' => 'Invalid input data',
            'received_data' => $input
        ]);
    }
} else {
    echo json_encode([
        'success' => false, 
        'error' => 'Invalid request method'
    ]);
}
?>