<?php

require_once __DIR__ . "/functions.php";

$pageTitle = isset($pageTitle) ? $pageTitle : "Home";
$extraHead = isset($extraHead) ? $extraHead : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/style.css">
    <?php echo $extraHead; ?>
</head>
<body>
<header class="topbar">
    <div class="container">
        <a class="brand" href="index.php"><?php echo APP_NAME; ?></a>
        <nav>
            <a href="index.php">Home</a>
            <a href="leaderboard.php">Leaderboard</a>
        </nav>
    </div>
</header>
<main class="container">
