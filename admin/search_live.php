<?php
include 'config.php';

if(!isset($_GET['q'])) exit;

$q = $conn->real_escape_string($_GET['q']);

// البحث في اسم المنتج أو الوصف ضمن قسم الهواتف
$sql = "SELECT * FROM products WHERE section='phones' AND (name LIKE '%$q%' OR description LIKE '%$q%') ORDER BY id DESC";
$res = $conn->query($sql);

if(!$res){
    echo "<p style='color:red;'>SQL Error: ".$conn->error."</p>";
    exit;
}

if($res->num_rows):
    while($p=$res->fetch_assoc()): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <div class="price"><?= htmlspecialchars($p['price']) ?> د.ع</div>
            <div class="row-btns">
                <a class="spec" href="specs.php?id=<?= $p['id'] ?>">عرض المواصفات</a>
            </div>
        </div>
    <?php
    endwhile;
else:
    echo "<p>لا توجد نتائج مطابقة.</p>";
endif;
?>
