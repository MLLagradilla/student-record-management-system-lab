<?php
// Usage: $pageTitle = '...'; $active = 'records'|'add'; require 'header.php';
$pageTitle = $pageTitle ?? 'Student Record Management System';
$active    = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | Student Record Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-inner">
            <a class="brand" href="index.php">Student Record Management System</a>
            <div class="nav-links">
                <a href="index.php" class="<?= $active === 'records' ? 'active' : '' ?>">View Records</a>
                <a href="create.php" class="<?= $active === 'add' ? 'active' : '' ?>">Add New</a>
            </div>
        </div>
    </nav>
    <main class="container">
