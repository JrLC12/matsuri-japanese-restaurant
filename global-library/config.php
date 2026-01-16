<?php

// Check if the CSRF token is already set in the session
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));  // Generate a CSRF token if not set
}
date_default_timezone_set('Asia/Manila');

$today_date1 = date("Y-m-d H:i:s");
$today_date2 = date("Y-m-d");
$today_date3 = date("M d, Y");
$today_month = date("m");
$today_year = date("Y");
$today_time = date("H:i");
$today_current_time = date("H:i A");

// Function to determine root paths
$homeDir = rtrim(dirname($_SERVER['DOCUMENT_ROOT']), '/') . '/'; // /home/username/
$docRoot = $_SERVER['DOCUMENT_ROOT']; // Server root
$srvRoot = dirname(__DIR__); // Root ng buong project
$webRoot = str_replace($docRoot, '', $srvRoot); // Para sa relative URL path

define('DOC_ROOT', $docRoot);
define('WEB_ROOT', $webRoot);
define('SRV_ROOT', $srvRoot);
define('HOME_ROOT', $homeDir);
// Security function
function sanitization_input($strinput)
{
    $blacklist = ["%", "*", "'", '"', "/", "\\", "=", "--", "#", "UNION", "SELECT", "SHUTDOWN", "DROP", "UPDATE"];
    $iuser = str_ireplace($blacklist, "", $strinput);
    return htmlspecialchars(trim(stripslashes($iuser)));
}
$userId = $_SESSION['user_id'] ?? "";

$_SESSION['user_id'] = null;
?>