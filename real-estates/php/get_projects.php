<?php
require_once 'db_connection.php';

header('Content-Type: application/json');

try {
    $stmt = $db->prepare("
        SELECT name, title, description, configuration, area, price, features, images 
        FROM projects 
        WHERE status = 'active'
        ORDER BY id ASC
    ");
    $stmt->execute();
    
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Process features from string to array
    foreach ($projects as &$project) {
        $project['features'] = !empty($project['features']) ? 
            explode(',', $project['features']) : [];
        $project['images'] = !empty($project['images']) ? 
            json_decode($project['images'], true) : [];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $projects
    ]);
    
} catch(PDOException $exception) {
    error_log("Projects fetch error: " . $exception->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch projects',
        'data' => []
    ]);
}
?>