<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'config.php';
require_once 'routes/web.php';

echo password_hash('admin', PASSWORD_DEFAULT);
echo '<hr>';
echo password_hash('user', PASSWORD_DEFAULT);

?>