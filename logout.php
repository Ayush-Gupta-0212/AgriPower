<?php
session_start();
require_once 'config.php';

if (isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    
    $stmt = $conn->prepare("DELETE FROM remember_tokens WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    
    setcookie('remember_token', '', time() - 3600, '/', '', true, true);
}

$_SESSION = array();

session_destroy();

header("Location: login.php");
exit();
?> 