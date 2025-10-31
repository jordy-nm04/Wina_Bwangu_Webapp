<?php
/**
 * Data Population Script for Wina Bwangu
 * Populates the database with sample transaction data
 */

require_once 'config.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "Starting data population...\n";
    
    // Clear existing transactions
    $pdo->exec("DELETE FROM transactions");
    echo "Cleared existing transactions.\n";
    
    // Get booth and service mappings
    $booth_map = [];
    $service_map = [];
    
    $stmt = $pdo->prepare("SELECT booth_id, booth_name FROM booths");
    $stmt->execute();
    while ($row = $stmt->fetch()) {
        $booth_map[$row['booth_name']] = $row['booth_id'];
    }
    
    $stmt = $pdo->prepare("SELECT service_id, service_name FROM services");
    $stmt->execute();
    while ($row = $stmt->fetch()) {
        $service_map[$row['service_name']] = $row['service_id'];
    }
    
    // Sample transaction data based on case study patterns
    $sample_transactions = [
        // Wina1 transactions (Lusaka CBD) - All services available
        ['Wina1', 'Airtel Money', 250.00],
        ['Wina1', 'MTN Money', 180.00],
        ['Wina1', 'Zamtel Money', 320.00],
        ['Wina1', 'Zanaco', 450.00],
        ['Wina1', 'FNB', 280.00],
        ['Wina1', 'Airtel Money', 150.00],
        ['Wina1', 'MTN Money', 220.00],
        ['Wina1', 'Zamtel Money', 190.00],
        ['Wina1', 'Zanaco', 380.00],
        ['Wina1', 'FNB', 160.00],
        ['Wina1', 'Airtel Money', 290.00],
        ['Wina1', 'MTN Money', 340.00],
        ['Wina1', 'Zamtel Money', 210.00],
        ['Wina1', 'Zanaco', 520.00],
        ['Wina1', 'FNB', 195.00],
        
        // Wina2 transactions (Libala) - All services available
        ['Wina2', 'Airtel Money', 175.00],
        ['Wina2', 'MTN Money', 310.00],
        ['Wina2', 'Zamtel Money', 240.00],
        ['Wina2', 'Zanaco', 390.00],
        ['Wina2', 'FNB', 225.00],
        ['Wina2', 'Airtel Money', 260.00],
        ['Wina2', 'MTN Money', 180.00],
        ['Wina2', 'Zamtel Money', 350.00],
        ['Wina2', 'Zanaco', 420.00],
        ['Wina2', 'FNB', 170.00],
        
        // Wina3 transactions (Kabwata) - All services available
        ['Wina3', 'Airtel Money', 200.00],
        ['Wina3', 'MTN Money', 280.00],
        ['Wina3', 'Zamtel Money', 160.00],
        ['Wina3', 'Zanaco', 480.00],
        ['Wina3', 'FNB', 230.00],
        ['Wina3', 'Airtel Money', 320.00],
        ['Wina3', 'MTN Money', 190.00],
        ['Wina3', 'Zamtel Money', 270.00],
        ['Wina3', 'Zanaco', 360.00],
        ['Wina3', 'FNB', 205.00],
        
        // Wina4 transactions (Mandevu) - Only Airtel, MTN, Zamtel
        ['Wina4', 'Airtel Money', 240.00],
        ['Wina4', 'MTN Money', 290.00],
        ['Wina4', 'Zamtel Money', 180.00],
        ['Wina4', 'Airtel Money', 330.00],
        ['Wina4', 'MTN Money', 210.00],
        ['Wina4', 'Zamtel Money', 260.00],
        ['Wina4', 'Airtel Money', 190.00],
        ['Wina4', 'MTN Money', 370.00],
        ['Wina4', 'Zamtel Money', 220.00],
        ['Wina4', 'Airtel Money', 280.00],
        
        // Wina5 transactions (Woodlands) - All services available
        ['Wina5', 'Airtel Money', 310.00],
        ['Wina5', 'MTN Money', 250.00],
        ['Wina5', 'Zamtel Money', 380.00],
        ['Wina5', 'Zanaco', 440.00],
        ['Wina5', 'FNB', 270.00],
        ['Wina5', 'Airtel Money', 200.00],
        ['Wina5', 'MTN Money', 360.00],
        ['Wina5', 'Zamtel Money', 230.00],
        ['Wina5', 'Zanaco', 390.00],
        ['Wina5', 'FNB', 185.00],
        
        // Wina6 transactions (Matero East) - All services available
        ['Wina6', 'Airtel Money', 275.00],
        ['Wina6', 'MTN Money', 340.00],
        ['Wina6', 'Zamtel Money', 210.00],
        ['Wina6', 'Zanaco', 460.00],
        ['Wina6', 'FNB', 295.00],
        ['Wina6', 'Airtel Money', 180.00],
        ['Wina6', 'MTN Money', 250.00],
        ['Wina6', 'Zamtel Money', 320.00],
        ['Wina6', 'Zanaco', 380.00],
        ['Wina6', 'FNB', 220.00],
    ];
    
    // Generate more transactions to reach approximately 308
    $additional_transactions = [];
    $booth_names = ['Wina1', 'Wina2', 'Wina3', 'Wina4', 'Wina5', 'Wina6'];
    $service_names = [
        'Wina1' => ['Airtel Money', 'MTN Money', 'Zamtel Money', 'Zanaco', 'FNB'],
        'Wina2' => ['Airtel Money', 'MTN Money', 'Zamtel Money', 'Zanaco', 'FNB'],
        'Wina3' => ['Airtel Money', 'MTN Money', 'Zamtel Money', 'Zanaco', 'FNB'],
        'Wina4' => ['Airtel Money', 'MTN Money', 'Zamtel Money'],
        'Wina5' => ['Airtel Money', 'MTN Money', 'Zamtel Money', 'Zanaco', 'FNB'],
        'Wina6' => ['Airtel Money', 'MTN Money', 'Zamtel Money', 'Zanaco', 'FNB']
    ];
    
    // Generate additional transactions to reach 308 total
    $current_count = count($sample_transactions);
    $target_count = 308;
    
    for ($i = $current_count; $i < $target_count; $i++) {
        $booth = $booth_names[array_rand($booth_names)];
        $available_services = $service_names[$booth];
        $service = $available_services[array_rand($available_services)];
        
        // Generate random transaction amounts between 100 and 500
        $amount = mt_rand(10000, 50000) / 100; // Random amount between 100.00 and 500.00
        
        $additional_transactions[] = [$booth, $service, $amount];
    }
    
    // Combine sample and additional transactions
    $all_transactions = array_merge($sample_transactions, $additional_transactions);
    
    // Insert transactions
    $insert_stmt = $pdo->prepare("
        INSERT INTO transactions (
            transaction_code, 
            booth_id, 
            service_id, 
            transaction_amount, 
            revenue_generated, 
            tax_amount,
            transaction_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    $transaction_number = 1;
    $inserted_count = 0;
    
    foreach ($all_transactions as $transaction) {
        $booth_name = $transaction[0];
        $service_name = $transaction[1];
        $transaction_amount = $transaction[2];
        
        // Generate transaction code
        $transaction_code = TRANSACTION_CODE_PREFIX . str_pad($transaction_number, TRANSACTION_CODE_LENGTH, '0', STR_PAD_LEFT);
        
        // Get booth and service IDs
        $booth_id = $booth_map[$booth_name];
        $service_id = $service_map[$service_name];
        
        // Get revenue rate
        $stmt = $pdo->prepare("SELECT revenue_per_kwacha FROM services WHERE service_id = ?");
        $stmt->execute([$service_id]);
        $revenue_rate = $stmt->fetchColumn();
        
        // Calculate revenue and tax
        $revenue_generated = $transaction_amount * $revenue_rate;
        $tax_amount = $revenue_generated * TAX_RATE;
        
        // Generate random date in February 2021
        $random_day = mt_rand(1, 28);
        $transaction_date = "2021-02-" . str_pad($random_day, 2, '0', STR_PAD_LEFT) . " " . 
                           mt_rand(8, 18) . ":" . str_pad(mt_rand(0, 59), 2, '0', STR_PAD_LEFT) . ":00";
        
        try {
            $insert_stmt->execute([
                $transaction_code,
                $booth_id,
                $service_id,
                $transaction_amount,
                $revenue_generated,
                $tax_amount,
                $transaction_date
            ]);
            
            $inserted_count++;
            $transaction_number++;
            
            if ($inserted_count % 50 == 0) {
                echo "Inserted $inserted_count transactions...\n";
            }
            
        } catch (Exception $e) {
            echo "Error inserting transaction $transaction_code: " . $e->getMessage() . "\n";
        }
    }
    
    echo "Data population completed successfully!\n";
    echo "Total transactions inserted: $inserted_count\n";
    
    // Display summary statistics
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_transactions,
            SUM(transaction_amount) as total_amount,
            SUM(revenue_generated) as total_revenue,
            SUM(tax_amount) as total_tax
        FROM transactions
    ");
    $stmt->execute();
    $summary = $stmt->fetch();
    
    echo "\nSummary Statistics:\n";
    echo "Total Transactions: " . $summary['total_transactions'] . "\n";
    echo "Total Transaction Amount: ZMW " . number_format($summary['total_amount'], 2) . "\n";
    echo "Total Revenue Generated: ZMW " . number_format($summary['total_revenue'], 2) . "\n";
    echo "Total Tax Amount: ZMW " . number_format($summary['total_tax'], 2) . "\n";
    
} catch (Exception $e) {
    echo "Error during data population: " . $e->getMessage() . "\n";
    exit(1);
}
?>
