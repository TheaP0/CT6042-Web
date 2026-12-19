<?php
    //For this assignment I used XAMPP control panel to run the website & phpMyAdmin(db).
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mywebsite";

    //Connects to database on phpMyAdmin
    $conn = new mysqli($host, $username, $password, $dbname);

    //Error handling if connection fails
    if ($conn->connect_error) {
        echo "Connection failed: " . $conn->connect_error;
    }
?>