<?php
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set JSON response header
header('Content-Type: application/json; charset=utf-8');

// Load environment variables
require_once dirname(__DIR__) . '/src/config/EnvLoader.php';
EnvLoader::load();

// CORS Headers - Allow requests from configured origins
$allowed_origins = [
    'http://localhost:3000',
    'http://localhost:5173', // Vite dev server
    'http://127.0.0.1:3000',
    'http://127.0.0.1:5173',
];

// Check if origin is in .env CORS_ORIGINS
$cors_env = getenv('CORS_ORIGINS');
if ($cors_env) {
    $env_origins = array_map('trim', explode(',', $cors_env));
    $allowed_origins = array_merge($allowed_origins, $env_origins);
}

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowed_origins)) {
    header('Access-Control-Allow-Origin: ' . $origin);
} else {
    // Log for debugging
    error_log("CORS blocked: Origin '$origin' not in allowed list");
}

header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Define the document root
define('BASE_DIR', dirname(__DIR__));

// Include Database and DataRepository
require_once BASE_DIR . '/src/config/Database.php';
require_once BASE_DIR . '/src/data/DataRepository.php';

// Initialize repository
$repo = new DataRepository();

// Parse the request path
$request_method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];

// Extract the path after /public/
// Handle URLs like /PHP%20class/PROJECT/public/api/members
if (strpos($request_uri, '/public/') !== false) {
    $request_path = substr($request_uri, strpos($request_uri, '/public/') + 7);
    $request_path = '/' . $request_path;
} else if (strpos($request_uri, '/public') !== false) {
    $request_path = substr($request_uri, strpos($request_uri, '/public') + 7);
    $request_path = '/' . ltrim($request_path, '/');
} else {
    $request_path = parse_url($request_uri, PHP_URL_PATH);
}

// Remove query string if present
$request_path = explode('?', $request_path)[0];

// Response helper function
function sendResponse($success, $data = [], $message = '', $status_code = 200)
{
    http_response_code($status_code);
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ]);
    exit;
}

// Route handling
try {
    // Members endpoint
    if (preg_match('/^\/api\/members\/?$/', $request_path)) {
        if ($request_method === 'GET') {
            $members = $repo->getMembers();
            sendResponse(true, $members, 'Members retrieved successfully', 200);
        }
    }

    // Payroll endpoint
    elseif (preg_match('/^\/api\/payroll\/?$/', $request_path)) {
        if ($request_method === 'GET') {
            // Check for search query
            $search = $_GET['search'] ?? null;
            
            if ($search) {
                $results = $repo->searchPayroll($search);
                sendResponse(true, $results, 'Search results retrieved successfully', 200);
            } else {
                $payroll = $repo->getPayroll();
                sendResponse(true, $payroll, 'Payroll data retrieved successfully', 200);
            }
        }
    }

    // Single employee payroll endpoint
    elseif (preg_match('/^\/api\/payroll\/(\d+)\/?$/', $request_path, $matches)) {
        if ($request_method === 'GET') {
            $employee_id = $matches[1];
            $employee = $repo->getEmployeePayroll($employee_id);
            
            if ($employee) {
                sendResponse(true, [$employee], 'Employee payroll retrieved successfully', 200);
            } else {
                sendResponse(false, [], 'Employee not found', 404);
            }
        }
    }

    // GPA endpoint
    elseif (preg_match('/^\/api\/gpa\/?$/', $request_path)) {
        if ($request_method === 'GET') {
            $gpa = $repo->getGPA();
            sendResponse(true, $gpa, 'GPA data retrieved successfully', 200);
        }
    }

    // Personal details endpoint
    elseif (preg_match('/^\/api\/personal\/?$/', $request_path)) {
        if ($request_method === 'GET') {
            $personal = $repo->getPersonalDetails();
            sendResponse(true, $personal, 'Personal details retrieved successfully', 200);
        }
    }

    // ===== UPDATE ENDPOINTS (PUT) =====

    // Update member endpoint
    elseif (preg_match('/^\/api\/members\/(\d+)\/?$/', $request_path, $matches)) {
        if ($request_method === 'PUT') {
            $member_id = intval($matches[1]);
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['name'])) {
                sendResponse(false, [], 'Required field: name', 400);
            }
            
            $repo->updateMember($member_id, $input);
            sendResponse(true, ['id' => $member_id], 'Member updated successfully', 200);
        }
    }

    // Update employee payroll endpoint
    elseif (preg_match('/^\/api\/payroll\/(\d+)\/?$/', $request_path, $matches)) {
        if ($request_method === 'PUT') {
            $employee_id = intval($matches[1]);
            $input = json_decode(file_get_contents('php://input'), true);
            
            $repo->updateEmployee($employee_id, $input);
            sendResponse(true, ['id' => $employee_id], 'Employee updated successfully', 200);
        } elseif ($request_method === 'GET') {
            $employee_id = $matches[1];
            $employee = $repo->getEmployeePayroll($employee_id);
            
            if ($employee) {
                sendResponse(true, [$employee], 'Employee payroll retrieved successfully', 200);
            } else {
                sendResponse(false, [], 'Employee not found', 404);
            }
        }
    }

    // Update GPA endpoint
    elseif (preg_match('/^\/api\/gpa\/(\d+)\/?$/', $request_path, $matches)) {
        if ($request_method === 'PUT') {
            $member_id = intval($matches[1]);
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['gpa'])) {
                sendResponse(false, [], 'Required field: gpa', 400);
            }
            
            $repo->updateGPA($member_id, $input['gpa']);
            sendResponse(true, ['member_id' => $member_id], 'GPA updated successfully', 200);
        }
    }

    // Update personal details endpoint
    elseif (preg_match('/^\/api\/personal\/(\d+)\/?$/', $request_path, $matches)) {
        if ($request_method === 'PUT') {
            $member_id = intval($matches[1]);
            $input = json_decode(file_get_contents('php://input'), true);
            
            $repo->updatePersonalDetails($member_id, $input);
            sendResponse(true, ['member_id' => $member_id], 'Personal details updated successfully', 200);
        }
    }

    // Get member with details (for editing)
    elseif (preg_match('/^\/api\/members\/(\d+)\/details\/?$/', $request_path, $matches)) {
        if ($request_method === 'GET') {
            $member_id = intval($matches[1]);
            $member = $repo->getMemberWithDetails($member_id);
            
            if ($member) {
                sendResponse(true, [$member], 'Member details retrieved successfully', 200);
            } else {
                sendResponse(false, [], 'Member not found', 404);
            }
        }
    }

    // Health check endpoint
    elseif (preg_match('/^\/\/?$/', $request_path) || preg_match('/^\/api\/?$/', $request_path)) {
        sendResponse(true, ['status' => 'API is running'], 'Welcome to Group Assignment API', 200);
    }

    // 404 - Route not found
    else {
        sendResponse(false, [], 'Endpoint not found', 404);
    }
} catch (Exception $e) {
    error_log('API Error: ' . $e->getMessage());
    sendResponse(false, ['error' => $e->getMessage()], 'Internal server error', 500);
}
?>

