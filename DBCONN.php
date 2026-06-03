<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "user";

$conn = mysqli_connect($host, $user, $pass, $db);

if ($conn -> connect_error){
    die("Connection Failed: " . $conn -> connect_error);
}
?>