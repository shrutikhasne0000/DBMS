<?php include 'header.php'; include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT * FROM menu_items WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(!$row){
    echo "<p style='color:red;'>Food item not found.</p>";
    echo "<p><a class='action-link' href='index.php'>← Back to Menu</a></p>";
    include 'footer.php';
    exit;
}

if(isset($_POST['update'])){
    $item_name = $conn->real_escape_string($_POST['item_name']);
    $category = $conn->real_escape_string($_POST['category']);
    $price = $conn->real_escape_string($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);
    $in_stock = isset($_POST['in_stock']) ? 1 : 0;
    
    $sql = "UPDATE menu_items SET item_name='$item_name', category='$category', price='$price', description='$description', in_stock='$in_stock' WHERE id=$id";
    
    if(mysqli_query($conn, $sql)){
        // Log the operation
        $logFile = 'food_operations_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] UPDATE - Item ID: $id, Name: $item_name\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        
        echo "<p style='color:green; font-weight:bold;'>✓ Food Item Updated Successfully!</p>";
        echo "<p><a class='action-link' href='index.php'>← Back to Menu</a></p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>🍔 Edit Food Item (ID: <?php echo htmlspecialchars($id); ?>)</h2>
<form method="post">
    Item Name: <input type="text" name="item_name" value="<?php echo htmlspecialchars($row['item_name']); ?>" required><br><br>
    Category: <select name="category" required>
        <option value="Appetizers" <?php echo $row['category'] == 'Appetizers' ? 'selected' : ''; ?>>Appetizers</option>
        <option value="Main Course" <?php echo $row['category'] == 'Main Course' ? 'selected' : ''; ?>>Main Course</option>
        <option value="Desserts" <?php echo $row['category'] == 'Desserts' ? 'selected' : ''; ?>>Desserts</option>
        <option value="Beverages" <?php echo $row['category'] == 'Beverages' ? 'selected' : ''; ?>>Beverages</option>
        <option value="Soups" <?php echo $row['category'] == 'Soups' ? 'selected' : ''; ?>>Soups</option>
        <option value="Salads" <?php echo $row['category'] == 'Salads' ? 'selected' : ''; ?>>Salads</option>
    </select><br><br>
    Price (₹): <input type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($row['price']); ?>" required><br><br>
    Description: <textarea name="description" rows="4" required><?php echo htmlspecialchars($row['description']); ?></textarea><br><br>
    <label><input type="checkbox" name="in_stock" <?php echo $row['in_stock'] ? 'checked' : ''; ?>> Item Available in Stock</label><br><br>
    <input type="submit" name="update" value="Update">
    <a class='action-link' href='index.php' style='margin-left:10px;'>Cancel</a>
</form>

<?php include 'footer.php'; ?>
