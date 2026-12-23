<?php
$errorLogFile = __DIR__ . '/errors.txt';
if (file_exists($errorLogFile)) {
    file_put_contents($errorLogFile, '');
} else {
    touch($errorLogFile);
}
ini_set('log_errors', 1);
ini_set('error_log', $errorLogFile);
error_reporting(E_ALL);
ini_set('display_errors', 0);
$conn=new mysqli('localhost','skcinvfu_skc','skc123','skcinvfu_db');
?>