<?php
    session_start();
    // Check if the user is already logged in
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        if ($_SESSION['role'] === 'admin') {
            header("Location: pages/admin_page.php");
        } else {
            header("Location: pages/user_page.php");
        }
        exit();
    }
    $errors = [
        'login' => $_SESSION['login_error'] ?? '',
        'register' => $_SESSION['register_error'] ?? '',
    ];
    $success = $_SESSION['register_success'] ?? '';
    $active_form = $_SESSION['active_form'] ?? 'login';
    session_unset();

    function showSuccess($success) {
        return !empty($success) ? "<div class='success-msg'>$success</div>" : '';
    }
    function showError($error) {
        return !empty($error) ? "<div class='error-msg'>$error</div>" : '';
    }
    function isActiveForm($formName, $active_form) {
        return $formName === $active_form ? 'active' : '';
    }
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatoble" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <input type="radio" id="login" name="form-toggle" <?php echo ($active_form === 'login') ? 'checked' : ''; ?>>
            <input type="radio" id="register" name="form-toggle" <?php echo ($active_form === 'register') ? 'checked' : ''; ?>>
            
        <!--Login Form-->
        <div class="box form-box <?php echo isActiveForm('login', $active_form); ?>" id="login-form">
            <header>Login</header>
            <?php
                echo showSuccess($success);
                echo showError($errors['login']);
            ?>
            <form action="php/login_register.php" method="post">
                <div class="field input">
                    <label for="Email">Email</label>
                    <input type="text" name="Email" id="Email" autocomplete="on" required>
                </div>
                <div class="field input">
                    <label for="Password">Password</label>
                    <input type="password" name="Password" id="Password" autocomplete="on" required>
                </div>
                <div class="field">
                    <input type="submit" class="btn" name = "login" value="login">
                </div>
                <div class="links">
                    <p>Don't have account? <label for="register" class="login-register">Sign up</label></p>
                </div>
            </form>
        </div>
    
        <!--Register Form-->
        <div class="box form-box <?php echo isActiveForm('register', $active_form); ?>" id="register-form">
            <header>Sign Up</header>
            <?php echo showError($errors['register']); ?>
            <form action="php/login_register.php" method="post">
                <div class="field input">
                    <label for="Username">Username<span class="asterisk">*</span></label>
                    <input type="text" name="Username" id="username" required>
                </div>
                <div class="field input">
                    <label for="First Name">First Name<span class="asterisk">*</span></label>
                    <input type="text" name="first_name" id="First Name" required>
                </div>
                <div class="field input">
                    <label for="Last Name">Last Name</span></label>
                    <input type="text" name="last_name" id="Last Name">
                </div>
                <div class="field input">
                    <label for="Email">Email<span class="asterisk">*</span></label>
                    <input type="text" name="Email" id="Email" autocomplete="off" required>
                </div>
                <div class="field input">
                    <label for="Age">Age</label>
                    <input type="text" name="Age" id="Age" autocomplete="off">
                </div>
                <div class="field input">
                    <label for="Password">Password<span class="asterisk">*</span></label>
                    <input type="password" name="Password" id="Password" autocomplete="off" required>
                </div>
                <div class="field input" input>
                    <label for ="role">Role<span class="asterisk">*</span></label>
                    <select name="role" id="role" required>
                    <option value="---Select Role---">--Select Role--</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                </div>
                <div class="field">
                    <input type="submit" class="btn" name="register" value="Register" required>
                </div>
                <div class="links">
                    Already have an account? <label for="login" class="login-register">Login</label>
                </div>
        </div>
    </div>
</body>
</html>


<?php
    unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['active_form']);
?>