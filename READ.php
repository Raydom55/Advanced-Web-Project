<?php
session_start();
include "DBCONN.php";
if(!isset($_SESSION['user_id'])){
    header("Location: LOGIN.php");
    exit;
}

// RETRIEVE ALL ITEMS WITH DETAILS USING JOIN
$sql = "SELECT 
            items.id,
            items.user_id,
            items.item_name,
            items.item_description, 
            users.username, 
            items.created_at
        FROM items
        JOIN users ON items.user_id = users.id
        ORDER BY items.created_at DESC";

$results = $conn -> query($sql);

echo "<h2>ALL ITEMS</h2>";
    
while ($row = $results->fetch_assoc()){ // LOOP THROUGH EACH ITEM AND DISPLAY DETAILS
    echo"<b>{$row['item_name']}</b> ({$row['username']})<br>";
    echo"{$row['item_description']}<br>";
    echo"<i>Posted on {$row['created_at']}</i><hr>";

    // ONLY SHOW EDIT/DELETE OPTIONS IF THE LOGGED IN USER IS THE OWNER OF THE ITEM
    if(isset($_SESSION['user_id']) && $_SESSION['user_id']== $row ['user_id']){
        echo "<a href ='UPDATE.php? id = {$row['id']}'> EDIT </a><br>";
        echo "<a href ='DELETE.php? id = {$row['id']}'> DELETE </a><br>";
        echo "<a href ='CREATE.php? id ={$row['id']}'>POST NEW ITEM</a><br>";
        echo "<hr>";
    }
}
?>