<?php
// Debug test script
require_once dirname(__DIR__) . '/src/config/EnvLoader.php';
require_once dirname(__DIR__) . '/src/config/Database.php';
require_once dirname(__DIR__) . '/src/data/DataRepository.php';

try {
    echo "Testing Database Connection...\n";
    $db = Database::getInstance();
    echo "Driver: " . $db->getDriver() . "\n";
    
    echo "\nTesting Members Query...\n";
    $repo = new DataRepository();
    $members = $repo->getMembers();
    
    echo "Members count: " . count($members) . "\n";
    if (!empty($members)) {
        echo "First member: " . json_encode($members[0]) . "\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>
