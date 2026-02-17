<?php
// Environment loader - loads .env files
class EnvLoader
{
    private static $loaded = false;

    public static function load($path = null)
    {
        if (self::$loaded) return;

        if ($path === null) {
            $path = dirname(dirname(__DIR__)) . '/.env';
        }

        if (!file_exists($path)) {
            // Try parent .env if not found
            $path = dirname(dirname(dirname(__DIR__))) . '/.env';
        }

        if (file_exists($path)) {
            self::parseEnvFile($path);
            self::$loaded = true;
        }
    }

    private static function parseEnvFile($path)
    {
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            // Skip comments
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            // Parse key=value
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);

                // Remove quotes
                if ((strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
                    (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)) {
                    $value = substr($value, 1, -1);
                }

                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
}

// Load environment variables
EnvLoader::load();
?>
