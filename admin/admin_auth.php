<?php
session_start();

if (!isset($_SESSION['admin_user_id']) || (int)$_SESSION['admin_user_id'] <= 0) {
    header("Location: index.php");
    exit;
}
