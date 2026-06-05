<?php
session_start();
require_once "DBCONN.php";

if (!isset($_SESSION['user_id'])){
    header("Location: LOGIN.php");
    exit;
}

// VALIDATE ITEM ID
if (!isset($_POST['id'])||empty($_POST['id'])||!is_numeric($_POST['id'])){
    die ("Invalid Item ID");
}

$id = (int) trim($_POST['id']); // TRIMS WHITESPACE AND CASTS TO INTEGER TO ENSURE VALID ID
$user_id = (int) $_SESSION['user_id'];

// PREPARE AND EXECUTE DELETE STATEMENT WITH USER ID AND ITEM ID TO ENSURE USERS CAN ONLY DELETE THEIR OWN ITEMS
$stmt = $conn -> prepare("DELETE FROM items WHERE user_id = ? AND id = ?");
$stmt -> bind_param("ii", $user_id, $id);

if ($stmt -> execute()){ // CHECKS IF EXECUTION WAS SUCCESSFUL
    if($stmt -> affected_rows > 0 ){ // CHECKS IF ANY ROWS WERE DELETED...IF GREATER THAN 0 THEN ITEM WAS DELETED
        echo "ITEM DELETED SUCCESSFULLY!
        <a href = 'READ.php'>READ</a>";
    }
    else{
        echo "Item Not Found / Not permitted to Delete";
    }
}
else{
    echo "Error deleting item";
}

$stmt -> close(); // CLOSES THE STATEMENT TO FREE UP RESOURCES
$conn -> close(); // CLOSES THE DATABASE CONNECTION TO FREE UP RESOURCES
?>