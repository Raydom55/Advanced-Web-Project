<?php
    session_start(); //START OR RESUME SESSION
    require "DBCONN.php";
    $error = "";

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $Username = trim($_POST["Username"]) ?? '';
        $Email = trim($_POST["Email"]) ?? '';
        $Password = trim($_POST["Password"]) ?? '';
        $Confirm = trim($_POST["Confirm_Password"]) ?? '';

        if(empty($Username) || empty($Email) || empty($Password) || empty($Confirm)){
            $error = "ALL FIELDS ARE REQUIRED";
        }

        if(strlen($Password) < 6){
            $error = "Password MUST BE AT LEAST 6 CHARACTERS";
        }

        if($Confirm !== $Password){
            $error = "PasswordS DO NOT MATCH";
        }
        else{

        $check = $conn -> prepare("SELECT id FROM users WHERE Username = ? OR Email = ?" );
        $check -> bind_param("ss", $Username, $Email);
        $check -> execute();
        $result = $check -> get_result();

        if($result -> num_rows > 0){
            $error = "USERNAME OR Email ALREADY EXISTS";
        }
        else{
            $stmt = $conn -> prepare ("INSERT INTO users (Username, Email, Password) VALUES (?, ?, ?)");
            $stmt -> bind_param("sss", $Username, $Email, password_hash($Password, PASSWORD_DEFAULT));
            if($stmt->execute()){
                header("location: LOGIN.php");
                exit();
            }
            else{
                $error = "REGISTRATION FAILED. PLEASE TRY AGAIN.";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>REGISTER</title>
        <link rel = "stylesheet" href = "LOGIN.css">
    </head>
    <body>
        <div class = "login-card">
            <h2>CREATE ACCOUNT</h2>
            <?php if ($error): ?>
                <p style = "color:red; text-align:center;">
                    <?= $error ?></p>
            <?php endif; ?>

            <form method = "post" id = "Login_Form">
                <div class = "form-group">
                    <label for = "Username">Username</label> <input type = "text" name = "Username" placeholder = "USERNAME" required>
                </div>

                <div class = "form-group">
                    <label for = "email">Email</label>
                    <input type = "text" id = "email" name = "Email" placeholder="Enter Email" required><br>
                    <small class = "error" id = "EmailError"></small>
                </div>
                
                <div class = "Password-group">
                    <label for = "password">Password</label>
                    <input type = "password" id = "password" name = "Password" placeholder = "Password" required>
                    <small class = "error" id = "PasswordError"></small>

                    <label class = "show-Password">
                        <input type = "checkbox" id = "show_Password" onclick = "togglePassword('password', this)"> 
                        <span>Show Password</span>
                    </label>
                </div>
                <div id = "StrengthChecker"></div>

                <div class = "Password-group">
                    <label for = "Confirm_Password">Confirm Password</label>
                    <input type = "password" id = "Confirm_Password" name = "Confirm_Password" placeholder = "Confirm Password" required>

                    <label class = "show-Password">
                        <input type = "checkbox" id = "show_Confirm_Password" onclick = "togglePassword('Confirm_Password', this)"> 
                        <span> Show Password</span>
                    </label>
                </div>
                

                <button type = "submit">REGISTER</button> 
            </form>
            <p style = "color:darkgray">ALREADY HAVE AN ACCOUNT?
                <a href = "LOGIN.php" style = "text-align:center">LOGIN</a>
        </div>
    </body>
    <script src = "LOGIN.js"></script>
</html>