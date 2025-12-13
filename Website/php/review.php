<?php
session_start();
require_once 'config.php';
 if (isset($_POST['review'])) { 
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $review_text = $_POST['review_text'];
 }
    // Insert the review into the database
    $insert_query = "INSERT INTO reviews (user_id, product_id, rating, review_text) VALUES ('$user_id', '$product_id', '$rating', '$review_text')";
    if (!mysqli_query($conn, $insert_query)) {
        die("Error inserting review: " . mysqli_error($conn));
    }

    $_SESSION['review_success'] = "Review submitted successfully!";
    header("Location: ../product_page.php?id=$product_id");
    exit();
 