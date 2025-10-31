<?php
/**
 * Transactions API Endpoint
 * Handles transaction-related operations for Wina Bwangu application
 */

require_once '../config.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($method) {
        case 'GET':
            handleGetTransactions($pdo);
            break;
        case 'POST':
            handleCreateTransaction($pdo);
            break;
        default:
            sendErrorResponse('Method not allowed', 405);
    }
} catch (Exception $e) {
    sendErrorResponse($e->getMessage(), 500);
}

/**
 * Get transactions with optional filtering
 */
function handleGetTransactions($pdo) {
    try {
        // Single transaction by code
        if (!empty($_GET['code'])) {
            $code = $_GET['code'];
            $stmt = $pdo->prepare("
                SELECT 
                    t.transaction_id,
                    t.transaction_code,
                    b.booth_name,
                    b.location,
                    s.service_name,
                    t.transaction_amount,
                    t.revenue_generated,
                    t.tax_amount,
                    t.transaction_date
                FROM transactions t
                INNER JOIN booths b ON t.booth_id = b.booth_id
                INNER JOIN services s ON t.service_id = s.service_id
                WHERE t.transaction_code = ?
                LIMIT 1
            ");
            $stmt->execute([$code]);
            $tx = $stmt->fetch();
            if (!$tx) {
                sendErrorResponse('Transaction not found', 404);
            }
            sendSuccessResponse($tx);
        }

        $booth_id = $_GET['booth_id'] ?? null;
        $service_id = $_GET['service_id'] ?? null;
        $limit = $_GET['limit'] ?? 100;
        $offset = $_GET['offset'] ?? 0;
        
        $where_conditions = [];
        $params = [];
        
        if ($booth_id) {
            $where_conditions[] = "t.booth_id = ?";
            $params[] = validateInteger($booth_id, 'Booth ID');
        }
        
        if ($service_id) {
            $where_conditions[] = "t.service_id = ?";
            $params[] = validateInteger($service_id, 'Service ID');
        }
        
        $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

        // Validate and inline LIMIT/OFFSET to avoid MySQL limitation on binding them
        $limitInt = max(0, validateInteger($limit, 'Limit'));
        $offsetInt = max(0, validateInteger($offset, 'Offset'));

        $sql = "
            SELECT 
                t.transaction_id,
                t.transaction_code,
                b.booth_name,
                b.location,
                s.service_name,
                t.transaction_amount,
                t.revenue_generated,
                t.tax_amount,
                t.transaction_date
            FROM transactions t
            INNER JOIN booths b ON t.booth_id = b.booth_id
            INNER JOIN services s ON t.service_id = s.service_id
            $where_clause
            ORDER BY t.transaction_date DESC, t.transaction_id DESC
            LIMIT $limitInt OFFSET $offsetInt
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $transactions = $stmt->fetchAll();
        
        sendSuccessResponse($transactions);
    } catch (Exception $e) {
        sendErrorResponse("Failed to fetch transactions: " . $e->getMessage());
    }
}

/**
 * Create a new transaction
 */
function handleCreateTransaction($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            sendErrorResponse('Invalid JSON input');
        }
        
        $booth_id = validateInteger($input['booth_id'] ?? '', 'Booth ID');
        $service_id = validateInteger($input['service_id'] ?? '', 'Service ID');
        $transaction_amount = validateNumeric($input['transaction_amount'] ?? '', 'Transaction amount');
        
        // Validate booth exists
        $stmt = $pdo->prepare("SELECT booth_name FROM booths WHERE booth_id = ?");
        $stmt->execute([$booth_id]);
        if (!$stmt->fetch()) {
            sendErrorResponse('Invalid booth ID');
        }
        
        // Validate service exists and is available at the booth
        $stmt = $pdo->prepare("
            SELECT s.service_name, s.revenue_per_kwacha 
            FROM services s
            INNER JOIN booth_services bs ON s.service_id = bs.service_id
            WHERE s.service_id = ? AND bs.booth_id = ?
        ");
        $stmt->execute([$service_id, $booth_id]);
        $service_data = $stmt->fetch();
        
        if (!$service_data) {
            sendErrorResponse('Service not available at this booth');
        }
        
        // Check monthly limit
        $stmt = $pdo->prepare("
            SELECT 
                s.monthly_limit,
                COALESCE(SUM(t.transaction_amount), 0) as used_amount
            FROM services s
            LEFT JOIN transactions t ON s.service_id = t.service_id 
                AND YEAR(t.transaction_date) = YEAR(CURDATE()) 
                AND MONTH(t.transaction_date) = MONTH(CURDATE())
            WHERE s.service_id = ?
            GROUP BY s.service_id, s.monthly_limit
        ");
        $stmt->execute([$service_id]);
        $limit_data = $stmt->fetch();
        
        if ($limit_data && ($limit_data['used_amount'] + $transaction_amount) > $limit_data['monthly_limit']) {
            sendErrorResponse('Transaction would exceed monthly limit for this service');
        }
        
        // Generate transaction code
        $transaction_code = generateTransactionCode($pdo);
        
        // Calculate revenue and tax
        $revenue_generated = $transaction_amount * $service_data['revenue_per_kwacha'];
        $tax_amount = $revenue_generated * TAX_RATE;
        
        // Get user ID from session if available (and validate it exists)
        session_start();
        $user_id = $_SESSION['user_id'] ?? null;
        if (!empty($user_id)) {
            $check = $pdo->prepare("SELECT user_id FROM users WHERE user_id = ? LIMIT 1");
            $check->execute([$user_id]);
            if (!$check->fetch()) {
                // Session contains a user that no longer exists (e.g., after reseed); fall back to NULL
                $user_id = null;
            }
        }
        
        // Insert transaction
        $stmt = $pdo->prepare("
            INSERT INTO transactions (
                transaction_code, 
                booth_id, 
                service_id, 
                user_id,
                transaction_amount, 
                revenue_generated, 
                tax_amount
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $transaction_code,
            $booth_id,
            $service_id,
            $user_id,
            $transaction_amount,
            $revenue_generated,
            $tax_amount
        ]);
        
        $transaction_id = $pdo->lastInsertId();
        
        sendSuccessResponse([
            'transaction_id' => $transaction_id,
            'transaction_code' => $transaction_code,
            'booth_name' => $booth_id, // Will be resolved on frontend
            'service_name' => $service_data['service_name'],
            'transaction_amount' => $transaction_amount,
            'revenue_generated' => $revenue_generated,
            'tax_amount' => $tax_amount
        ], 'Transaction created successfully');
        
    } catch (Exception $e) {
        sendErrorResponse("Failed to create transaction: " . $e->getMessage());
    }
}
?>
