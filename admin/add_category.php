<?php
include '../config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){ header("Location: ../login.php"); exit; }

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s",$name);
    $stmt->execute();
    echo "<p style='text-align:center; color:green;'>تم إضافة القسم بنجاح</p>";
}
?>
<h2 style="text-align:center;">إضافة قسم جديد</h2>
<form method="POST" style="max-width:400px; margin:auto;">
<input type="text" name="name" placeholder="اسم القسم" required><br><br>
<button type="submit" name="add">إضافة</button>
</form>
