<?php
/**
 * Database Configuration for Wina Bwangu Mobile Money Booth Application
 * Zambian fintech company operating mobile money booths in Lusaka
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'wina_bwangu');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('TAX_RATE', 0.15); // 15% tax rate on revenue
define('TRANSACTION_CODE_PREFIX', 'WB');
define('TRANSACTION_CODE_LENGTH', 7);

// Error reporting for development (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone setting for Zambia
date_default_timezone_set('Africa/Lusaka');

/**
 * Database connection class
 */
class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $charset = DB_CHARSET;
    private $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
            throw new Exception("Database connection failed");
        }
        
        return $this->conn;
    }
}

/**
 * Response helper functions
 */
function sendJsonResponse($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function sendErrorResponse($message, $status_code = 400) {
    sendJsonResponse(['error' => $message], $status_code);
}

function sendSuccessResponse($data = null, $message = 'Success') {
    $response = ['success' => true, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    sendJsonResponse($response);
}

/**
 * Validation helper functions
 */
function validateRequired($value, $field_name) {
    if (empty($value)) {
        throw new Exception("$field_name is required");
    }
    return $value;
}

function validateNumeric($value, $field_name) {
    if (!is_numeric($value) || $value < 0) {
        throw new Exception("$field_name must be a positive number");
    }
    return floatval($value);
}

function validateInteger($value, $field_name) {
    if (!is_numeric($value) || !is_int($value + 0) || $value < 0) {
        throw new Exception("$field_name must be a positive integer");
    }
    return intval($value);
}

/**
 * Transaction code generation
 */
function generateTransactionCode($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT MAX(transaction_code) as max_code FROM transactions");
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result['max_code']) {
            $last_number = intval(substr($result['max_code'], strlen(TRANSACTION_CODE_PREFIX)));
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        return TRANSACTION_CODE_PREFIX . str_pad($new_number, TRANSACTION_CODE_LENGTH, '0', STR_PAD_LEFT);
    } catch (Exception $e) {
        throw new Exception("Failed to generate transaction code: " . $e->getMessage());
    }
}

/**
 * CORS headers for API endpoints
 */
function setCorsHeaders() {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

// Set CORS headers for API requests
setCorsHeaders();
?>
