<?php 
session_start();
include "DBCONN.php";
if(!isset($_SESSION['user_id'])){   // CHECKS IF USER IS LOGGED IN
    header("Location: LOGIN.php");
    exit;
}
if($_SERVER["REQUEST_METHOD"] === "POST"){   // CHECKS HOW PAGE WAS ACCESSED
    $name = trim($_POST['item_name'] ??'');
    $desc = trim($_POST['item_description'] ??'');  //TRIMS WHITESPACE FROM START AND END OF INPUT...USER INPUT....NO INPUT = EMPTY STRING
    $user_id = $_SESSION['user_id'];

    if(empty($name)||empty($desc)){  //CHECKS IF EITHER FIELD IS EMPTY...IF SO SHOWS ERROR MESSAGE
        echo "<p style = 'color:red'>All fields required</p>";
    }
    else{
        $stmt = $conn -> prepare("INSERT INTO items(user_id, item_name, item_description) VALUES (?, ?, ?)"); // PREPARES SQL STATEMENT WITH PLACEHOLDERS
        
        $stmt -> bind_param("iss", $user_id, $name, $desc);  // BINDS VARIABLES TO PLACEHOLDERS... 'I' FOR INTEGER, 'S' FOR STRING...ORDER MATTERS

        if($stmt -> execute()){  // EXECUTES THE PREPARED STATEMENT AND CHECKS IF IT WAS SUCCESSFUL
            echo "<p style = 'color:green'>Added Successfully</p>";
            header("Location: VIEW_ITEMS.php"); // REDIRECTS TO VIEW ITEMS PAGE AFTER SUCCESSFUL POST
            exit; // STOPS SCRIPT EXECUTION IMMEDIATELY AFTER REDIRECT
        }
        else{
            echo "<p style = 'color:red'>Failed to Run</p>";
        }

    $stmt -> close(); // CLOSES THE STATEMENT TO FREE UP RESOURCES
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>WELCOME</title>
        <link rel = "stylesheet" href = "LOGIN.css">
    </head>
    <body>
        <nav class = "menu">
            <button id = "menu-toggle">☰</button>
            <ul id = "menu-list">
                <li><a href="#">HOME</a></li>
                <li><a href="#">WISHES</a></li>
                <li><a href="#">PRODUCTS</a></li>
                <li><a href="#">SUPPORT</a></li>
                <li><a href="#">HOT AND NEW</a></li>
                <li><a href="#">DEALS</a></li>
            </ul>
            
        </nav>
        <script src="LOGIN.js"></script>
    </body>
    <footer>
        <a href="LOGOUT.php">Logout</a>
    </footer>
</html>