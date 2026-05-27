<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['customer_email'])) {
    $_SESSION['customer_email'] = 'unset';
}

?>