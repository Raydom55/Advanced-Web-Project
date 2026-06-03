<?php
session_start(); //START OR RESUME SESSION
require "DBCONN.php";  //FILE CONNECTING PHP AND MYSQL
if($_SERVER["REQUEST_METHOD"] == "POST"){  //CHECKS HOW PAGE WAS ACCESSED
    $Email = $_POST['Email']  ?? ''; //INPUT ON THE LOGIN PAGE
    $Password = $_POST['Password']  ?? ''; //INPUT ON THE LOGIN PAGE EVEN PASSWORD IS IN PLAIN TEXT AT THIS POINT

    $stmt = $conn->prepare ("SELECT id, Password FROM users WHERE Email = ?"); //CREATING PREPARED SQL STATEMENT......'?' IS PLACEHOLDER
    $stmt->bind_param("s", $Email); //'S'IS STRING......BINDES $Email TO SQL PLACEHOLDER
    $stmt->execute(); //EXECUTES THE PREPARED SQL STATEMENT

    $result = $stmt->get_result(); // RETRIEVE QUERY RESULTS

    if ($result -> num_rows === 1){ //IF EXACTLY ONE IS FOUND.....ENSURES UNIQUE EmailS
        $user = $result->fetch_assoc();

        if (password_verify($Password, $user['Password'])){ //TAKES INPUT PASSWORD AND COMPARES IT TO THE HASHED ONE IN THE DB
            session_regenerate_id(true);  //NEW SESSION ID ATER NEW LOGIN
            $_SESSION['user_id'] = $user['id']; // STORES USER ID IN SESSION
            header("location: WELCOME_PAGE.php");  // REDIRECTS
            exit; // STOPS SCRIPT EXECUTION IMMEDIATELY
        }
        else {
            echo "<p style=color:red>Invalid Password</p>"; //WRONG PASSWORD SHOWS THIS MESSAGE
        }
        
    }
    else {
        echo "<p style=color:red>Invalid Email</p>"; //WRONG Email SHOWS THIS MESSAGE
    }
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>LOGIN</title>
        <link rel="stylesheet" href="LOGIN.css">
    </head>
    <body>
    <div class = "login-card">
        <h2>Welcome Back</h2>

        <form method = "post" id = "LoginForm">
            <div class = "form-group">
                <label for = "email">Email</label>
                <input type = "text" id = "email" name = "Email" placeholder="Enter Email" required><br>
                <small class = "error" id = "EmailError"></small>
            </div>
            <div class = "password-group">
                <label for = "password">Password</label>
                <input type = "password" id = "password" name = "Password" placeholder="Enter Password" required>
                <small class = "error" id = "PasswordError"></small>

                <label class = "show-Password">
                    <input type = "checkbox" id = "show_password" onclick = "togglePassword('password', this)">
                    <span>Show Password</span>
                </label>
            </div>
            <div id = "StrengthChecker"></div>
            <button type = "submit">Login</button>
        </form><br>
        <p style = "color: #ffffff;">
        YOU NEW HERE?
        <a href = "REGISTER.php" style = "text-align: center; color: #ffffff;" >REGISTER NOW</a><br>
        </p>
        <!--<p style = "color: #ffffff;">
        FORGOT PASSWORD/EMAIL?
        <a href = "FORGOT_PASSWORD.php" style = "text-align:center; color: #ffffff;">CLICK HERE</a>
        </p>-->
    </div>
    <script src = "LOGIN.js"></script>
</body>
</html>