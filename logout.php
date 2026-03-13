<?php
/**
 * Logout Handler
 */

require_once 'php/config.php';
require_once 'php/auth.php';

session_start();

$auth = new Auth();
$auth->logout();

header('Location: index.php');
exit();
?>