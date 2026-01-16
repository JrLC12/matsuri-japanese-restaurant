<?php
ob_start();

// --- Define root path (go up from includes to project root)
$projectRoot = realpath(__DIR__ . '/..');

// --- Autoload Composer (Dotenv etc.)
require_once $projectRoot . '/vendor/autoload.php';

use Dotenv\Dotenv;

// --- Load .env safely
$dotenv = Dotenv::createImmutable($projectRoot . '/config');
$dotenv->safeLoad();

// --- Timezone ---
date_default_timezone_set($_ENV['TIMEZONE'] ?? 'Asia/Manila');

// --- Date variables (optional helpers) ---
$today_date1 = date("Y-m-d H:i:s");
$today_date2 = date("Y-m-d");
$today_year = date("Y");

// --- DB credentials from .env ---
$dbHost = $_ENV['DB_HOST'] ?? 'localhost';
$dbUser = $_ENV['DB_USER'] ?? 'root';
$dbPass = $_ENV['DB_PASS'] ?? '';
$dbName = $_ENV['DB_NAME'] ?? 'test';

// --- PDO Connection ---
try {
    $conn = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("PDO Connection failed: " . $e->getMessage());
}

// --- MySQLi Connection (optional) ---
$link = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if (!$link) {
    die("MySQLi Connection failed: " . mysqli_connect_error());
}

?>