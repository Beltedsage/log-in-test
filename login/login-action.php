<?php

    include_once '../db.php';
    include_once '../user.php';

    $u = new User($connection);

    $u->set_email($_POST["email"]);
    $u->set_password($_POST["password"]);

    $u->authenticate();

    if ($u->is_logged_in()) {
        session_start();
        $_SESSION['user_email'] = $u->email;
        $_SESSION['user_id'] = $u->id;
        $_SESSION['user_token'] = $u->token;

        header("Location: ../index.php");
    } else {
        echo "Could not log in with these credentials";
    }

?>