<?php
require_once 'config.php';

// Insert sample visitor data for the last 6 months
$today = date('Y-m-d');

echo "Inserting sample visitor data...\n";

// Generate data for last 6 months
for ($months = 5; $months >= 0; $months--) {
    $date = date('Y-m-d', strtotime("-$months months"));
    $numVisitors = rand(10, 50); // Random visitors per month
    
    for ($i = 0; $i < $numVisitors; $i++) {
        $randomDay = rand(1, 28); // Random day within the month
        $visitDate = date('Y-m', strtotime("-$months months")) . '-' . str_pad($randomDay, 2, '0', STR_PAD_LEFT);
        $ip = '192.168.1.' . rand(1, 255);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO visitor_stats (visit_date, ip_address, page_viewed) VALUES (?, ?, 'homepage')");
            $stmt->execute([$visitDate, $ip]);
        } catch (PDOException $e) {
            // Skip duplicates
        }
    }
    
    echo "Added data for " . date('M Y', strtotime("-$months months")) . "\n";
}

echo "\nSample data inserted successfully!\n";
echo "Reload the dashboard to see the graph.\n";
?>
