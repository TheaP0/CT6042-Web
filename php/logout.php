<?php

    session_start();

    //XAMPP control panel -> error logs
    error_log("Logout: session ID = " . session_id());
    error_log("Logout: user ID before clearing = " . ($_SESSION["user_id"] ?? "none"));
    error_log("Logout: admin flag before clearing = " . ($_SESSION["is_admin"] ?? "none"));

    $_SESSION = [];

    //Vulnerability - Session not destroyed when logout
    //session_destroy();

    header("Location: ../loginHTML.html");
    exit;

?>