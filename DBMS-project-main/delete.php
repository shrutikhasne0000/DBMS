<?php
include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id > 0){
    // Get food item name before deleting
    $result = mysqli_query($conn, "SELECT item_name FROM menu_items WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
    $name = $row ? $row['item_name'] : 'Unknown';
    
    // Delete the record
    if(mysqli_query($conn, "DELETE FROM menu_items WHERE id=$id")){
        // Log the operation
        $logFile = 'food_operations_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] DELETE - Item ID: $id, Name: $name\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
}

header("Location: index.php");
?>
