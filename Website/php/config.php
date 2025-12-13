<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "users_db";

    $conn = new mysqli($host, $user, $password, $db);
    if ($conn->connect_error) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>