<?php
    session_start();
    require_once 'config.php';

    if (isset($_POST['register'])) {
        $username = $_POST['Username'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['Email'];
        $age = $_POST['Age'];
        $password = password_hash($_POST['Password'],PASSWORD_DEFAULT);
        $role = $_POST['role'];

        // Check if the email already exists
        // Register the user
        $check_email_query = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check_email_query);
        if (!$result) {
            die("Error checking email: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($result) > 0) {
            $_SESSION['register_error'] = "Email already exists.";
            $_SESSION['active_form'] = "register";
        header("Location: ../index.php");
        exit();
        } else {
            // Insert the new user into the database
            $insert_query = "INSERT INTO users (username, first_name, last_name, email, age, password, role) VALUES ('$username', '$first_name', '$last_name', '$email', '$age', '$password', '$role')";
            if (!mysqli_query($conn, $insert_query)) {
                die("Error inserting data: " . mysqli_error($conn));
            }
        unset($_SESSION['login_error']);
            $_SESSION['active_form'] = 'login';
            $_SESSION['register_success'] = "Registration successful!";
        header("Location: ../index.php");
        exit();
    }
}
            // Login the user
if (isset($_POST['login'])) {
    $email = $_POST['Email'];
    $password = $_POST['Password'];

    
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result); 
        
    if (password_verify($password, $user['password'])) {

        
        if (password_verify($password, $user['password'])) {
            $_SESSION['name'] = $user['first_name']; 
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;

            if ($user['role'] == 'admin') {
                header("Location: ../admin_pages/admin_page.php");
            } else {
                header("Location: ../pages/user_page.php");
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid email or password.";
            $_SESSION['active_form'] = "login";
            header("Location: ../index.php");
            exit();
        }
        // Check if the query was successful
    } else {
        $_SESSION['login_error'] = "Invalid email or password.";
        $_SESSION['active_form'] = "login";
        header("Location: ../index.php");
        exit();
    }
}
}
?>