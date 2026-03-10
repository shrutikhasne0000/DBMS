<?php
include 'header.php';
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $aadhar = $_POST['aadhar'];
    $address = $_POST['address'];

    $sql = "UPDATE students SET name='$name', dob='$dob', aadhar='$aadhar', address='$address' WHERE id=$id";
    if(mysqli_query($conn,$sql)){
        echo "<p>Record updated successfully.</p>";
    } else {
        echo "<p style='color:red;'>Update failed: " . mysqli_error($conn) . "</p>";
    }
}

$result = mysqli_query($conn,"SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<h2>Update Student</h2>
<form method="post">
Name: <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>"><br><br>
DOB: <input type="date" name="dob" value="<?php echo $row['dob']; ?>"><br><br>
Aadhar: <input type="text" name="aadhar" value="<?php echo htmlspecialchars($row['aadhar']); ?>"><br><br>
Address: <input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>"><br><br>
<input type="submit" name="update" value="Update">
</form>

<?php include 'footer.php'; ?>
