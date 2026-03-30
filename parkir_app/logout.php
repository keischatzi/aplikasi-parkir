<?php
require_once 'helpers/session.php';
require_login();

logout();
header('Location: login.php');
exit();
?>
