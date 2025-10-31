<?php
/**
 * Services API Endpoint
 * Handles service-related operations for Wina Bwangu application
 */

require_once '../config.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($method) {
        case 'GET':
            $booth_id = $_GET['booth_id'] ?? null;
            if ($booth_id) {
                handleGetServicesByBooth($pdo, $booth_id);
            } else {
                handleGetAllServices($pdo);
            }
            break;
        default:
            sendErrorResponse('Method not allowed', 405);
    }
} catch (Exception $e) {
    sendErrorResponse($e->getMessage(), 500);
}

/**
 * Get all services
 */
function handleGetAllServices($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                s.service_id,
                s.service_name,
                s.monthly_limit,
                s.revenue_per_kwacha
            FROM services s
            ORDER BY s.service_name
        ");
        $stmt->execute();
        $services = $stmt->fetchAll();
        
        sendSuccessResponse($services);
    } catch (Exception $e) {
        sendErrorResponse("Failed to fetch services: " . $e->getMessage());
    }
}

/**
 * Get services available at a specific booth
 */
function handleGetServicesByBooth($pdo, $booth_id) {
    try {
        $booth_id = validateInteger($booth_id, 'Booth ID');
        
        $stmt = $pdo->prepare("
            SELECT 
                s.service_id,
                s.service_name,
                s.monthly_limit,
                s.revenue_per_kwacha
            FROM services s
            INNER JOIN booth_services bs ON s.service_id = bs.service_id
            WHERE bs.booth_id = ?
            ORDER BY s.service_name
        ");
        $stmt->execute([$booth_id]);
        $services = $stmt->fetchAll();
        
        sendSuccessResponse($services);
    } catch (Exception $e) {
        sendErrorResponse("Failed to fetch services for booth: " . $e->getMessage());
    }
}
?>
