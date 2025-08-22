<?php
include 'config.php';
$query = $_GET['query'] ?? '';
$section = $_GET['section'] ?? 'الهواتف';
$sql = "SELECT * FROM products WHERE section='$section'";
if($query!='') $sql.=" AND name LIKE '%".$conn->real_escape_string($query)."%'";
$res=$conn->query($sql);
if($res->num_rows):
while($p=$res->fetch_assoc()):
?>
<div class="card">
<img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
<h3><?= htmlspecialchars($p['name']) ?></h3>
<div class="price"><?= htmlspecialchars($p['price']) ?> د.ع</div>
<div class="row-btns">
<a class="spec" href="specs.php?id=<?= $p['id'] ?>">عرض المواصفات</a>
<a class="add" href="javascript:void(0)" onclick="addToCart(<?= $p['id'] ?>)">أضف للسلة 🛒</a>
</div>
</div>
<?php
endwhile;
else:
echo "<p>لا توجد نتائج مطابقة.</p>";
endif;
?>
