<?php
function checkUser()
{
    if (!defined('WEB_ROOT')) {
        define('WEB_ROOT', '/index.php');
    }

    if (!isset($_SESSION['user_id'])) {
        header('Location:' . WEB_ROOT . '/');
        exit;
    }

    if (isset($_GET['logout'])) {
        doLogout();
    }
}
?>