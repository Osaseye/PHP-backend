<?php
// Simple MySQL Command Line Interface Wrapper
// Uses mysql CLI tool directly when extensions aren't available

class Database
{
    private static $instance = null;
    private $host;
    private $user;
    private $password;
    private $database;
    
    private function __construct()
    {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->user = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASSWORD') ?: '';
        $this->database = getenv('DB_NAME') ?: 'group_assignment_db';

        $this->testConnection();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    private function testConnection()
    {
        $cmd = $this->buildMysqlCommand('SELECT 1 as test');
        $output = @shell_exec($cmd . ' 2>&1');
        
        if ($output === null || (strpos($output, '1') === false && strpos($output, 'test') === false)) {
            throw new Exception('Database connection failed.');
        }
    }

    private function buildMysqlCommand($sql, $parseableFormat = false)
    {
        $cmd = '"C:\\xampp\\mysql\\bin\\mysql.exe"';
        $cmd .= ' -h ' . escapeshellarg($this->host);
        $cmd .= ' -u ' . escapeshellarg($this->user);
        
        if (!empty($this->password)) {
            $cmd .= ' -p' . escapeshellarg($this->password);
        }
        
        if ($parseableFormat) {
            // -N skips column headers, -B uses batch mode (tab-separated)
            $cmd .= ' -N -B';
        }
        
        $cmd .= ' ' . escapeshellarg($this->database);
        $cmd .= ' -e ' . escapeshellarg($sql);
        
        return $cmd;
    }

    public function queryAll($sql)
    {
        // Normalize SQL (remove extra spaces and newlines)
        $sqlNormalized = preg_replace('/\s+/', ' ', $sql);
        
        // Get column names from the SELECT clause
        $columns = $this->extractColumns($sqlNormalized);
        
        // Execute query in parseable format
        $cmd = $this->buildMysqlCommand($sqlNormalized, true);       
        $output = @shell_exec($cmd . ' 2>&1');
        
        if ($output === null || strpos($output, 'ERROR') !== false) {
            throw new Exception('Query failed: ' . trim($output));
        }
        
        return $this->parseTabSeparated($columns, $output);
    }

    public function queryRow($sql)
    {
        $rows = $this->queryAll($sql);
        return isset($rows[0]) ? $rows[0] : null;
    }

    public function query($sql)
    {
        //Generic query execution
        $cmd = $this->buildMysqlCommand($sql);
        $output = @shell_exec($cmd . ' 2>&1');
        
        if (strpos($output, 'ERROR') !== false) {
            throw new Exception('Query failed: ' . $output);
        }
        
        return $output;
    }

    private function parseTabSeparated($columns, $output)
    {
        if (empty(trim($output))) return [];
        
        // Use "\n" instead of PHP_EOL for Windows compatibility with MySQL CLI output
        $lines = array_filter(explode("\n", $output), function($line) {
            return !empty(trim($line));
        });
        
        $rows = [];
        
        foreach ($lines as $line) {
            $line = trim($line); // Remove any \r or extra whitespace
            if (empty($line)) continue;
            
            $values = explode("\t", $line);
            $row = [];
            
            foreach ($columns as $index => $colName) {
                $row[$colName] = isset($values[$index]) ? trim($values[$index]) : null;
            }
            
            $rows[] = $row;
        }
        
        return $rows;
    }

    private function extractColumns($sql)
    {
        // Extract column names from SELECT statement
        if (!preg_match('/SELECT\s+(.*?)\s+FROM/i', $sql, $matches)) {
            return [];
        }
        
        $selectPart = $matches[1];
        $parts = array_map('trim', explode(',', $selectPart));
        
        $columns = [];
        foreach ($parts as $part) {
            // Handle "column as alias" or just "column"
            if (stripos($part, ' as ') !== false) {
                list($col, $alias) = explode(' as ', trim($part), 2);
                $columns[] = trim($alias);
            } else {
                // Get the column name after any table prefix
                $col = trim($part);
                if (strpos($col, '.') !== false) {
                    $col = explode('.', $col)[1];
                }
                
                // Handle functions like COUNT(), SUM(), etc.
                if (preg_match('/^(\w+)\s*\(/i', $col, $match)) {
                    $columns[] = strtolower($match[1]) . '_result';
                } else {
                    $columns[] = $col;
                }
            }
        }
        
        return $columns;
    }

    public function escape($string)
    {
        return addslashes($string);
    }

    public function lastInsertId()
    {
        $result = $this->queryRow('SELECT LAST_INSERT_ID() as id');
        return isset($result['id']) ? intval($result['id']) : 0;
    }

    public function affectedRows()
    {
        return 0;
    }

    public function close()
    {
        // CLI connection doesn't need explicit closure
    }

    public function getConnection()
    {
        return $this;
    }

    public function getDriver()
    {
        return 'cli';
    }
    
    public function prepare($sql)
    {
        throw new Exception('Prepared statements not supported');
    }
}
?>
