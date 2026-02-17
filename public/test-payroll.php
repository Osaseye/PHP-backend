<?php
// Debug payroll query
require_once dirname(__DIR__) . '/src/config/EnvLoader.php';
require_once dirname(__DIR__) . '/src/config/Database.php';
require_once dirname(__DIR__) . '/src/data/DataRepository.php';

try {
    echo "Testing Payroll Query...\n";
    $repo = new DataRepository();
    $payroll = $repo->getPayroll();
    
    echo "Payroll count: " . count($payroll) . "\n";
    if (!empty($payroll)) {
        echo "First employee: " . json_encode($payroll[0]) . "\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
