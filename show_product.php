<?php
include 'config.php';
if(!isset($_GET['id'])){
    header("Location: index.php"); exit();
}
$product_id = $_GET['id'];
$product_res = $conn->query("SELECT * FROM products WHERE id=$product_id");
if($product_res->num_rows == 0){ echo "المنتج غير موجود"; exit(); }
$product = $product_res->fetch_assoc();
$specs_res = $conn->query("SELECT * FROM specs WHERE product_id=$product_id");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title><?php echo $product['name']; ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
<div class="logo">📱 متجر الهواتف</div>
<nav>
<div class="dropdown">
<button class="dropbtn">الأقسام ⬇️</button>
<div class="dropdown-content">
<a href="#">📱 الهواتف</a>
<a href="#">🎧 الإكسسوارات</a>
<a href="#">🔥 العروض</a>
</div>
</div>
<a href="admin/login.php">تسجيل الدخول</a>
</nav>
</header>

<main>
<div class="product-detail">
<img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="width:300px; border-radius:10px;">
<h2><?php echo $product['name']; ?> 📌</h2>
<p>السعر: <?php echo $product['price']; ?> د.ع</p>
<h3>📝 المواصفات:</h3>
<ul>
<?php
if($specs_res->num_rows > 0){
while($spec = $specs_res->fetch_assoc()){
echo "<li>".$spec['spec_name'].": ".$spec['spec_value']."</li>";
}
} else {
echo "<li>لا توجد مواصفات متاحة لهذا المنتج</li>";
}
?>
</ul>
</div>
</main>
</body>
</html>
