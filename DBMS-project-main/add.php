<?php include 'header.php'; include 'db.php';

if(isset($_POST['save'])){
    $item_name = $conn->real_escape_string($_POST['item_name']);
    $category = $conn->real_escape_string($_POST['category']);
    $price = $conn->real_escape_string($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);
    $in_stock = isset($_POST['in_stock']) ? 1 : 0;
    
    $sql = "INSERT INTO menu_items(item_name, category, price, description, in_stock) VALUES('$item_name', '$category', '$price', '$description', '$in_stock')";
    
    if(mysqli_query($conn, $sql)){
        $newId = $conn->insert_id;
        
        // Log the operation
        $logFile = 'food_operations_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] INSERT - Item ID: $newId, Name: $item_name\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        
        echo "<p style='color:green; font-weight:bold;'>✓ Food Item Added Successfully!</p>";
        echo "<p><a class='action-link' href='index.php'>← Back to Menu</a></p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>🍕 Add New Food Item</h2>
<form method="post">
    Item Name: <input type="text" name="item_name" placeholder="e.g., Butter Chicken" required><br><br>
    Category: <select name="category" required>
        <option value="">-- Select Category --</option>
        <option value="Appetizers">Appetizers</option>
        <option value="Main Course">Main Course</option>
        <option value="Desserts">Desserts</option>
        <option value="Beverages">Beverages</option>
        <option value="Soups">Soups</option>
        <option value="Salads">Salads</option>
    </select><br><br>
    Price (₹): <input type="number" name="price" step="0.01" placeholder="100.00" required><br><br>
    Description: <textarea name="description" rows="4" placeholder="Describe the food item..." required></textarea><br><br>
    <label><input type="checkbox" name="in_stock" checked> Item Available in Stock</label><br><br>
    <input type="submit" name="save" value="Save">
    <a class='action-link' href='index.php' style='margin-left:10px;'>Cancel</a>
</form>

<?php include 'footer.php'; ?>
