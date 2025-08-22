<?php
session_start();
include '../config.php';
if(!isset($_SESSION['admin'])){header("Location: login.php"); exit();}

$product_id = $_GET['product_id'] ?? null;
if(!$product_id){header("Location: dashboard.php"); exit();}

if(isset($_POST['save'])){
    $spec_name = $_POST['spec_name'];
    $spec_value = $_POST['spec_value'];

    $stmt = $conn->prepare("SELECT * FROM specs WHERE product_id=? AND spec_name=?");
    $stmt->bind_param("is", $product_id, $spec_name);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $stmt = $conn->prepare("UPDATE specs SET spec_value=? WHERE product_id=? AND spec_name=?");
        $stmt->bind_param("sis", $spec_value, $product_id, $spec_name);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO specs (product_id, spec_name, spec_value) VALUES (?,?,?)");
        $stmt->bind_param("iss", $product_id, $spec_name, $spec_value);
        $stmt->execute();
    }
}

$specs_res = $conn->query("SELECT * FROM specs WHERE product_id=$product_id");
$product_res = $conn->query("SELECT name FROM products WHERE id=$product_id");
$product = $product_res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>المواصفات - <?php echo $product['name']; ?></title>
<link rel="stylesheet" href="../assets/style.css">
<link rel="stylesheet" href="../assets/notyf.min.css">
</head>
<body>
<div class="add-container">
<h2>📝 المواصفات للمنتج: <?php echo $product['name']; ?></h2>

<form method="post">
<input type="text" name="spec_name" placeholder="اسم المواصفة" required><br><br>
<input type="text" name="spec_value" placeholder="قيمة المواصفة" required><br><br>
<button type="submit" name="save">حفظ المواصفة</button>
</form>

<h3>📌 المواصفات الحالية</h3>
<table>
<tr><th>المواصفة</th><th>القيمة</th></tr>
<?php
if($specs_res->num_rows > 0){
    while($row = $specs_res->fetch_assoc()){
        echo "<tr><td>".$row['spec_name']."</td><td>".$row['spec_value']."</td></tr>";
    }
}else{
    echo "<tr><td colspan='2'>لا توجد مواصفات بعد</td></tr>";
}
?>
</table>
<br>
<a href="dashboard.php">🏠 العودة إلى لوحة التحكم</a>
</div>
</body>
</html>
