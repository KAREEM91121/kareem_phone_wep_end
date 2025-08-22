<?php
include("../config.php");
if(!isset($_SESSION['admin'])){header("Location: ../login.php"); exit();}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
<style>
body {font-family:'Tahoma',sans-serif; background:#fafafa; padding:20px;}
h1 {text-align:center; color:orange;}
nav {text-align:center; margin-bottom:20px;}
nav a {margin:0 10px; padding:10px 15px; background:orange; color:#fff; border-radius:5px; text-decoration:none;}
table {width:100%; border-collapse:collapse; background:#fff; margin-top:20px;}
th,td {border:1px solid #ddd; padding:10px; text-align:center; vertical-align:top;}
th {background:#eee;}
.action a {margin:0 5px; text-decoration:none; padding:5px 10px; border-radius:5px;}
.edit {background:green; color:#fff;}
.delete {background:red; color:#fff;}
img.product-img {width:60px; height:auto;}
</style>
</head>
<body>
<h1>📋 لوحة تحكم المتجر</h1>
<nav>
  <a href="add_product.php"> إضافة منتج</a>
  <a href="../index.php">🏠 الرئيسية</a>
  <a href="logout.php">🚪 تسجيل خروج</a>
  <a href="slider_admin.php"> صور العروض</a>
</nav>

<table>
<tr>
  <th>ID</th>
  <th>الصورة</th>
  <th>الاسم</th>
  <th>القسم</th>
  <th>السعر</th>
  <th>المواصفات</th>
  <th>الإجراءات</th>
</tr>
<?php while($row = $products->fetch_assoc()): 
      $specs = $row['specs'] ? json_decode($row['specs'], true) : [];
?>
<tr>
  <td><?= $row['id']; ?></td>
  <td>
    <?php if(!empty($row['image'])): ?>
      <img class="product-img" src="<?= $row['image']; ?>" alt="<?= $row['name']; ?>">
    <?php else: ?>
      لا توجد صورة
    <?php endif; ?>
  </td>
  <td><?= $row['name']; ?></td>
  <td><?= $row['section']; ?></td>
  <td><?= number_format($row['price']); ?> د.ع</td>
  <td style="text-align:left">
      <?php if($specs): ?>
        <ul style="padding-left:15px;">
        <?php foreach($specs as $key=>$val): ?>
            <li><strong><?= $key ?>:</strong> <?= $val ?></li>
        <?php endforeach; ?>
        </ul>
      <?php else: ?>
        لا توجد مواصفات
      <?php endif; ?>
  </td>
  <td class="action">
    <a class="edit" href="edit_product.php?id=<?= $row['id']; ?>">تعديل</a>
    <a class="delete" href="delete_product.php?id=<?= $row['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟');">حذف</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
