<?php
ob_start();

require_once 'global-library/config.php';
require_once 'global-library/functions.php';

$_SESSION['iwebkey'] = 'mnl78hd@#Lo0i1!l1yudx';
$_SESSION['iprojectcaption'] = 'MATECH';
$_SESSION['iyear_develope'] = '2022';
$_SESSION['ideveloper'] = 'M-Tech Solutions Philippines Corp.';

if (isset($_SESSION['user_id'])) {
  $userId = $_SESSION['user_id'];

  $content = 'home.php';
  require_once 'include/template.php';

} else {
  $content = 'home.php';
  require_once 'include/template.php';

}
?>