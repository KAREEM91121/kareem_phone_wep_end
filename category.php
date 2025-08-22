<?php
include 'config.php';
if(!isset($_GET['id'])) { header("Location:index.php"); exit; }
$category_id = $_GET['id'];
$res = $conn->query("SELECT name FROM categories WHERE id=$category_id");
$cat = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title><?php echo $cat['name']; ?> - كريم فون</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/script.js"></script>
</head>
<body>
<header>
    <h1>كريم فون</h1>
    <nav>
        <div class="dropdown">
            <button class="dropbtn">الأقسام</button>
            <div class="dropdown-content">
                <?php
                $cats = $conn->query("SELECT * FROM categories");
                while($row = $cats->fetch_assoc()){
                    echo "<a href='category.php?id=".$row['id']."'>".$row['name']."</a>";
                }
                ?>
            </div>
        </div>
        <a href="cart.php">السلة</a>
        <?php if(isset($_SESSION['username'])): ?>
            <a href="logout.php">تسجيل خروج</a>
        <?php else: ?>
            <a href="login.php">تسجيل دخول</a>
        <?php endif; ?>
    </nav>
</header>

<main>
<h2 style="text-align:center; margin-top:20px;"><?php echo $cat['name']; ?></h2>
<div class="products">
<?php
$products = $conn->query("SELECT * FROM products WHERE category_id=$category_id");
while($p = $products->fetch_assoc()){
    echo "<div class='product-card'>
            <img src='images/".$p['image']."' alt='".$p['name']."'>
            <h3>".$p['name']."</h3>
            <p>السعر: ".$p['price']."$</p>
            <a href='specs.php?id=".$p['id']."'>عرض المواصفات</a>
            <button onclick='addToCart(".$p['id'].")'>إضافة للسلة</button>
          </div>";
}
?>
</div>
</main>
</body>
</html>
