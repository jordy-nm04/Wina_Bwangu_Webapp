<?php
/**
 * Dashboard API Endpoint
 * Provides dashboard data for Wina Bwangu application
 */

require_once '../config.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    if ($method !== 'GET') {
        sendErrorResponse('Method not allowed', 405);
    }
    
    handleGetDashboardData($pdo);
    
} catch (Exception $e) {
    sendErrorResponse($e->getMessage(), 500);
}

/**
 * Get comprehensive dashboard data
 */
function handleGetDashboardData($pdo) {
    try {
        // Get service totals and remaining limits
        $stmt = $pdo->prepare("SELECT * FROM dashboard_service_totals ORDER BY service_name");
        $stmt->execute();
        $service_totals = $stmt->fetchAll();
        
        // Get booth revenue data
        $stmt = $pdo->prepare("SELECT * FROM dashboard_booth_revenue ORDER BY total_revenue DESC");
        $stmt->execute();
        $booth_revenue = $stmt->fetchAll();
        
        // Get service frequency by booth
        $stmt = $pdo->prepare("SELECT * FROM dashboard_service_frequency ORDER BY booth_name, service_name");
        $stmt->execute();
        $service_frequency = $stmt->fetchAll();
        
        // Get company totals
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_transactions,
                SUM(transaction_amount) as total_capital_required,
                SUM(revenue_generated) as total_revenue_generated,
                SUM(tax_amount) as total_tax_amount
            FROM transactions 
            WHERE YEAR(transaction_date) = YEAR(CURDATE()) 
            AND MONTH(transaction_date) = MONTH(CURDATE())
        ");
        $stmt->execute();
        $company_totals = $stmt->fetch();
        
        // Get revenue by service for pie chart
        $stmt = $pdo->prepare("
            SELECT 
                s.service_name,
                SUM(t.revenue_generated) as total_revenue
            FROM services s
            LEFT JOIN transactions t ON s.service_id = t.service_id 
                AND YEAR(t.transaction_date) = YEAR(CURDATE()) 
                AND MONTH(t.transaction_date) = MONTH(CURDATE())
            GROUP BY s.service_id, s.service_name
            ORDER BY total_revenue DESC
        ");
        $stmt->execute();
        $revenue_by_service = $stmt->fetchAll();
        
        // Get recent transactions
        $stmt = $pdo->prepare("
            SELECT 
                t.transaction_code,
                b.booth_name,
                s.service_name,
                t.transaction_amount,
                t.revenue_generated,
                t.transaction_date
            FROM transactions t
            INNER JOIN booths b ON t.booth_id = b.booth_id
            INNER JOIN services s ON t.service_id = s.service_id
            ORDER BY t.transaction_date DESC
            LIMIT 10
        ");
        $stmt->execute();
        $recent_transactions = $stmt->fetchAll();
        
        // Get monthly transaction trends (last 6 months)
        $stmt = $pdo->prepare("
            SELECT 
                DATE_FORMAT(transaction_date, '%Y-%m') as month,
                COUNT(*) as transaction_count,
                SUM(transaction_amount) as total_amount,
                SUM(revenue_generated) as total_revenue
            FROM transactions 
            WHERE transaction_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(transaction_date, '%Y-%m')
            ORDER BY month DESC
        ");
        $stmt->execute();
        $monthly_trends = $stmt->fetchAll();
        
        $dashboard_data = [
            'service_totals' => $service_totals,
            'booth_revenue' => $booth_revenue,
            'service_frequency' => $service_frequency,
            'company_totals' => $company_totals,
            'revenue_by_service' => $revenue_by_service,
            'recent_transactions' => $recent_transactions,
            'monthly_trends' => $monthly_trends,
            'current_month' => date('F Y'),
            'tax_rate' => TAX_RATE * 100 // Convert to percentage for display
        ];
        
        sendSuccessResponse($dashboard_data);
        
    } catch (Exception $e) {
        sendErrorResponse("Failed to fetch dashboard data: " . $e->getMessage());
    }
}
?>
