<?php
// Debug script to test MySQL CLI output parsing

$cmd = '"C:\\xampp\\mysql\\bin\\mysql.exe" -u root group_assignment_db -N -B -e "SELECT id, matric_number, name FROM members LIMIT 3;"';

echo "Running command:\n$cmd\n\n";

$output = shell_exec($cmd . ' 2>&1');

echo "Raw output (length: " . strlen($output) . "):\n";
var_dump($output);

echo "\n\nLines:\n";
$lines = explode(PHP_EOL, trim($output));
foreach ($lines as $i => $line) {
    echo "Line $i: [" . $line . "]\n";
    $parts = explode("\t", $line);
    echo "  Parts: " . json_encode($parts) . "\n";
}
?>
