<?php

    include 'db.php';

    $token = $_GET['token'] ?? '';

    if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
        exit('Invalid verification link.<br><a href="index.php">Return to home</a>');
    }

    $stmt = mysqli_prepare($connection, 'SELECT id, is_active FROM users WHERE token = ?');
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        exit('Invalid verification link.<br><a href="index.php">Return to home</a>');
    }

    if ((int)$user['is_active'] === 1) {
        exit('You have already verified this email address.<br><a href="index.php">Return to home</a>');
    }

    $update = mysqli_prepare($connection, 'UPDATE users SET is_active = 1 WHERE id = ?');
    mysqli_stmt_bind_param($update, 'i', $user['id']);
    mysqli_stmt_execute($update);

    echo 'Thanks, your email address is now verified.<br><a href="index.php">Return to home</a>';

?>