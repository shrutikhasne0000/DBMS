<?php
include 'header.php';
include 'db.php';

// Function to log operations
function logOperation($operation, $itemId, $itemName) {
    $logFile = 'food_operations_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] $operation - Item ID: $itemId, Item Name: $itemName\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}
?>

<style>
.page-header {
    background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 8px 25px rgba(255, 107, 53, 0.25);
    animation: slideInUp 0.6s ease-out;
}

.page-header h2 {
    color: white;
    font-size: 36px;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.quick-actions {
    display: flex;
    gap: 15px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.quick-actions a {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
    border: 2px solid rgba(255, 255, 255, 0.4);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.quick-actions a:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
    animation: slideInUp 0.6s ease-out 0.2s both;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.3);
}

.stat-card h3 {
    margin: 0 0 10px 0;
    font-size: 14px;
    opacity: 0.9;
    border: none;
    padding: 0;
}

.stat-card .number {
    font-size: 36px;
    font-weight: 900;
    margin: 0;
}

.table-wrapper {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    animation: slideInUp 0.6s ease-out 0.3s both;
}

.table-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 10px;
}

.no-items {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    animation: slideInUp 0.6s ease-out;
}

.no-items p {
    color: white;
    font-size: 18px;
    margin: 10px 0;
}

.log-section {
    margin-top: 50px;
    animation: slideInUp 0.6s ease-out 0.4s both;
}

.log-title {
    color: #764ba2;
    font-size: 22px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.log-container {
    background: linear-gradient(135deg, #f9f9ff 0%, #fff9f3 100%);
    border: 2px solid #e0d5ff;
    padding: 20px;
    border-radius: 12px;
    max-height: 350px;
    overflow-y: auto;
    font-family: 'Courier New', monospace;
    font-size: 13px;
    line-height: 1.6;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
}

.clear-log-btn {
    margin-top: 15px;
}

.clear-log-btn a {
    color: #667eea;
    font-size: 13px;
    text-decoration: none;
    padding: 8px 15px;
    border: 1px solid #667eea;
    border-radius: 5px;
    transition: all 0.3s ease;
    display: inline-block;
}

.clear-log-btn a:hover {
    background: #667eea;
    color: white;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}
</style>

<div class="page-header">
    <h2>🍽️ Online Food Order System</h2>
    <p style="margin: 10px 0 0 0; font-size: 16px; opacity: 0.95;">Manage your restaurant menu with ease and style</p>
    <div class="quick-actions">
        <a href="add.php">➕ Add New Food Item</a>
    </div>
</div>

<?php
// Fetch all food items from database
$result = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY id DESC");

if(!$result){
    echo "<p style='color:red;'>Error fetching records: " . mysqli_error($conn) . "</p>";
} else {
    $count = mysqli_num_rows($result);
    
    if($count == 0){
        echo "<p style='text-align:center;'>No food items in menu yet. <a class='action-link' href='add.php'>Add a food item</a></p>";
    } else {
        echo "<p><strong>Total Menu Items: $count</strong></p>";
        
        echo "<table>";
        echo "<tr>";
        echo "<th>ID</th><th>Item Name</th><th>Category</th><th>Price (₹)</th><th>Description</th><th>In Stock</th><th>Actions</th>";
        echo "</tr>";
        
        while($row = mysqli_fetch_assoc($result)){
            $stock_status = $row['in_stock'] ? "<span style='color:green;'>✓ Yes</span>" : "<span style='color:red;'>✗ No</span>";
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
            echo "<td>₹ " . htmlspecialchars($row['price']) . "</td>";
            echo "<td>" . htmlspecialchars(substr($row['description'], 0, 40)) . "...</td>";
            echo "<td>" . $stock_status . "</td>";
            echo "<td>";
            echo "<a class='action-link' href='edit.php?id=" . $row['id'] . "'> Edit</a> | ";
            echo "<a class='action-link' href='delete.php?id=" . $row['id'] . "' onclick=\"return confirm('Delete this item?');\"> Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
}
?>

<hr>

<h3>Food Operations Log</h3>
<p><small>All insert, update, and delete operations performed on the menu:</small></p>

<?php
// Display operations log
$logFile = 'food_operations_log.txt';
if(file_exists($logFile)){
    $logContent = file_get_contents($logFile);
    $logLines = array_reverse(explode("\n", trim($logContent)));
    
    echo "<div style='border:1px solid #ccc; padding:10px; background:#f5f5f5; max-height:300px; overflow-y:auto; font-family:monospace; font-size:12px;'>";
    
    if(count($logLines) > 0 && $logLines[0] != ""){
        foreach($logLines as $line){
            if($line != ""){
                echo htmlspecialchars($line) . "<br>";
            }
        }
    } else {
        echo "<em>No operations logged yet.</em>";
    }
    
    echo "</div>";
    
    echo "<p><a href='#' onclick=\"if(confirm('Clear all logs?')){ fetch('clear_log.php'); location.reload(); } return false;\" style='font-size:12px; color:#666;'>Clear Log</a></p>";
} else {
    echo "<div style='border:1px solid #ccc; padding:10px; background:#f5f5f5;'>";
    echo "<em>No operations logged yet.</em>";
    echo "</div>";
}
?>

<p style='text-align:center; font-size:12px; color:#999; margin-top:20px;'>
    Last updated: <?php echo date('Y-m-d H:i:s'); ?>
</p>

<?php include 'footer.php'; ?>
