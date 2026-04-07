<?php
// auth/session.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php"); // Path depends on where it's included
        exit();
    }
}

// More robust path resolution for redirection
function protectPage() {
    if (!isset($_SESSION['user_id'])) {
        // Find root path
        $root = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
        // This is a bit tricky with local folder structures, 
        // using relative path for now assuming standard includes
        header("Location: /vishwakannadanaadi/index.php"); 
        exit();
    }
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function restrictToAdmin() {
    if (!isAdmin()) {
        header("Location: ../dashboard.php");
        exit();
    }
}
?>
