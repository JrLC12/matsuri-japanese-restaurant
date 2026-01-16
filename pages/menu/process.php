<?php

require_once '../../global-library/config.php';
require_once '../../include/functions.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {

    case 'add_template':
        add_template();
        break;

    default:
        header('Location: index.php');
        exit();
}
