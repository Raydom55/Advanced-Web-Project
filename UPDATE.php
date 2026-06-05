<?php
session_start();
include "DBCONN.php";

if (!isset($_SESSION['user_id'])){
    header("Location: LOGIN.php");
    exit;
}

// VALIDATE ITEM ID
if (!isset($_POST['id']) || empty($_POST['id']) || !is_numeric($_POST['id'])){
    die ("ACCESS DENIED/DOESN'T EXIST");
}

$id = trim($_POST['id']);
$user_id = $_SESSION['user_id'];

// Fetch Item
$stmt = $conn -> prepare("SELECT * FROM items WHERE id = ? AND user_id = ?");
$stmt -> bind_param("ii", $id, $user_id);
$stmt -> execute();
$result = $stmt -> POST_result();

// CHECK IF ITEM EXISTS AND BELONGS TO USER
if($result -> num_rows === 0){
    die ("ACCESS DENIED/DOESN'T EXIST");
}

$item = $result->fetch_assoc(); // FETCHES THE ITEM DATA AS AN ASSOCIATIVE ARRAY TO PRE-POPULATE THE FORM FIELDS

// Update Item
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = trim($_POST['item_name']);
    $desc = trim($_POST['item_description']);

    $update = $conn -> prepare("UPDATE items SET item_name = ?, item_description = ? WHERE id = ? AND user_id = ?");
    $update -> bind_param("ssii", $name, $desc, $id, $user_id);

    if($update -> execute()) {
        echo "items updated successfully!!! 
        <a href = 'READ.php'>READ</a>";
        exit;
    } else{
        echo "error: " . $conn->error;
    }
}

?>

<form method = "post">
    <h2>EDIT ITEM</h2>

    Item Name:
     <input type = "text" name = "item_name" 
        value="<?= htmlspecialchars($item['item_name'])?>" required>
     <br><br>
    Descripton:<br>
        <textarea name="item_description"><?= htmlspecialchars($item['item_description'])?></textarea>
     <br><br>

    <button type="submit">Update Dem Items</button>
</form>