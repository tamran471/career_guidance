<?php
session_start();
require_once 'config.php';
require_once 'adzuna_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $keywords = $_POST['keywords'] ?? 'developer';
    $location = $_POST['location'] ?? '';
    $country = $_POST['country'] ?? 'gb';
    $category = $_POST['category'] ?? '';

    $jobs = searchAdzunaJobs($keywords, $location, $country, $category);
    
    echo json_encode([
        'success' => true,
        'jobs' => $jobs,
        'count' => count($jobs)
    ]);

} catch (Exception $e) {
    error_log("Job search error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error searching jobs. Please try again.'
    ]);
}
?>