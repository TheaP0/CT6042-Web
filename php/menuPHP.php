<?php
    session_start();
    header('Content-Type: application/json');

    //Use of session cookies to check if the user has logged in. If there is none, then the user is redirected to login page
    if (!isset($_SESSION["user_id"])) {
        echo json_encode([
            "success" => false,
            "message" => "Not logged in."
        ]);
        exit();
    }

    //If the user is logged in, their admin status will also be collected.
    echo json_encode([
        "success" => true,
        "username" => $_SESSION["username"],
        "is_admin" => $_SESSION["is_admin"] ?? 0
    ]);
?>