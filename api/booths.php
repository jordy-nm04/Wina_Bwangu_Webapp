<?php
/**
 * Booths API Endpoint
 * Handles booth-related operations for Wina Bwangu application
 */

require_once '../config.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($method) {
        case 'GET':
            handleGetBooths($pdo);
            break;
        case 'POST':
            handleCreateBooth($pdo);
            break;
        default:
            sendErrorResponse('Method not allowed', 405);
    }
} catch (Exception $e) {
    sendErrorResponse($e->getMessage(), 500);
}

/**
 * Get all booths
 */
function handleGetBooths($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                b.booth_id,
                b.booth_name,
                b.location,
                GROUP_CONCAT(s.service_name ORDER BY s.service_name SEPARATOR ', ') as available_services
            FROM booths b
            LEFT JOIN booth_services bs ON b.booth_id = bs.booth_id
            LEFT JOIN services s ON bs.service_id = s.service_id
            GROUP BY b.booth_id, b.booth_name, b.location
            ORDER BY b.booth_name
        ");
        $stmt->execute();
        $booths = $stmt->fetchAll();
        
        sendSuccessResponse($booths);
    } catch (Exception $e) {
        sendErrorResponse("Failed to fetch booths: " . $e->getMessage());
    }
}

/**
 * Create a new booth
 */
function handleCreateBooth($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            sendErrorResponse('Invalid JSON input');
        }
        
        $booth_name = validateRequired($input['booth_name'] ?? '', 'Booth name');
        $location = validateRequired($input['location'] ?? '', 'Location');
        
        // Check if booth already exists
        $stmt = $pdo->prepare("SELECT booth_id FROM booths WHERE booth_name = ?");
        $stmt->execute([$booth_name]);
        if ($stmt->fetch()) {
            sendErrorResponse('Booth with this name already exists');
        }
        
        $stmt = $pdo->prepare("INSERT INTO booths (booth_name, location) VALUES (?, ?)");
        $stmt->execute([$booth_name, $location]);
        
        $booth_id = $pdo->lastInsertId();
        
        sendSuccessResponse([
            'booth_id' => $booth_id,
            'booth_name' => $booth_name,
            'location' => $location
        ], 'Booth created successfully');
        
    } catch (Exception $e) {
        sendErrorResponse("Failed to create booth: " . $e->getMessage());
    }
}
?>
