<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="sign-up.php">SIGN IN</a>
</body>
</html> -->

<?php
    include_once 'db.php';
    include_once 'user.php';

    session_start();

    $logged_in = isset($_SESSION['user_email']);
    if (isset($_SESSION['user'])) {
        $logged_in = true;
        $user = unserialize($_SESSION['user']);
    }

?>

<html>
    <head></head>

    <body>
        <!-- hello world -->
<?php if ($logged_in): ?>
    <!-- <?php include 'email.php'?> -->
    <p>
        Hello <?= htmlspecialchars($_SESSION['user_email']); ?>
        <br>
        DEBUG: token: <?= htmlspecialchars($_SESSION['user_id']); ?>
    </p>
    <p>
        <a href="login/log-out.php">Log out</a>
    </p>

    <p>
        <a href="email.php">Email</a>
    </p>
<?php else: ?>
        <p>
            <a href="login/login.html">Log In</a>
        </p>

        <p>
            <a href="sign-up.html">Sign up for an account</a>
        </p>
<?php endif ?>
    </body>
</html>