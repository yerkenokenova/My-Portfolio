<?php
session_start();

function authorizePageAccess() {
    // Define allowed pages for each role
    $accessControl = [
        'admin' => ['dashboard.php','viewBook.php', 'addBook.php', 'updateBook.php', 'deleteBook'],
        'author' => ['viewBook.php']
    ];

    if (!isset($_SESSION['user']) || !isset($_SESSION['role'])) {
        // Not logged in
        header("Location: authenticate.php");
        exit();
    }

    $role = $_SESSION['role'];
    $currentPage = basename($_SERVER['PHP_SELF']); // e.g., dashboard.php

    if (!isset($accessControl[$role])) {
        echo "Access denied: undefined role.";
        exit();
    }

    if (!in_array($currentPage, $accessControl[$role])) {
        echo "Access denied: you do not have permission to access $currentPage.";
        exit();
    }
}
