<?php

declare(strict_types=1);

define('APP_ACCESS', true);

// ======================== SESSION & TIMEZONE ========================
ini_set('session.gc_maxlifetime', '3600');
session_start();
$sid = session_id();
date_default_timezone_set("Europe/Belgrade");

// ======================== AUTOLOAD & ENV ========================
require __DIR__ . "/vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// ======================== CORS HEADERS ========================
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Allow-Credentials: true');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ======================== IMPORTS ========================
use Core\Router;
use Helpers\Logger;
use Rules\Input;

// ======================== DATABASE CONNECTION ========================
try {
    $database = Database::getInstance();
    $db = $database->connect();
} catch (Exception $e) {
    Logger::error('Database connection failed in index.php', [
        'error' => $e->getMessage(),
        'file' => __FILE__,
        'line' => __LINE__
    ]);
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Greška pri konekciji na bazu podataka'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ======================== INPUT HANDLING ========================
try {
    $data = Input::all();
    //session_write_close();
} catch (Exception $e) {
    Logger::error('Failed to parse input in index.php', [
        'error' => $e->getMessage(),
        'file' => __FILE__,
        'line' => __LINE__
    ]);
    
    http_response_code(400);
    echo json_encode([
        'error' => 'Nevalidan format podataka'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ======================== LOG ROTATION ========================
Logger::rotateLog('errors.log', 10);
Logger::rotateLog('security.log', 10);
Logger::rotateLog('audit.log', 50);

// ======================== ROUTING ========================
try {
    $router = new Router($db, $data, $sid);
    $router->route();
} catch (Exception $e) {
    Logger::error('Routing error in index.php', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
        'file' => __FILE__,
        'line' => __LINE__
    ]);
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Greška pri obradi zahteva'
    ], JSON_UNESCAPED_UNICODE);
}
?>