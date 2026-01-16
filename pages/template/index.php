<?php
require_once '../../../global-library/config.php';
require_once '../../../global-library/functions.php';

$view = isset($_GET['view']) ? $_GET['view'] : 'list';

switch ($view) {
    case 'list':
        $content = 'list.php';
        break;

    default:
        $content = 'list.php';
        break;
}

require '../../include/template.php';
