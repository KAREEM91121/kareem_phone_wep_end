<?php
include "config.php";
$stmt = $db->prepare("SELECT * FROM sections WHERE name = 'المستعمل'");
$stmt->execute();
$section = $stmt->fetch();
$stmt = $db->prepare("SELECT * FROM products WHERE section_id = ?");
$stmt->execute([$section['id']]);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>♻️ المستعمل</title>
<style>
body{font-family:Tahoma,sans-serif;background:#f5f5f5;margin:0;padding:0;direction:rtl;text-align:right;}
nav{background:orange;padding:15px;text-align:center;position:relative;}
nav button{padding:5px 10px;background:orange;color:#fff;border:none;border-radius:5px;cursor:pointer;}
#sectionsDropdown{display:none;position:absolute;top:45px;right:10px;background:white;box-shadow:0 2px 6px rgba(0,0,0,0.2);border-radius:5px;padding:10px;z-index:10;}
#sectionsDropdown a{display:block;color:black;margin:5px 0;text-decoration:none;}
.products{display:flex;flex-wrap:wrap;gap:15px;padding:20px;}
.product{background:white;padding:15px;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,0.1);width:200px;}
</style>
</head>
<body>
<nav>
<button onclick="toggleSections()">📂 الأقسام</button>
<div id="sectionsDropdown">
<a href="index.php">🔥 العروض</a>
<a href="phones.php">📱 الهواتف</a>
<a href="accessories.php">🎧 الإكسسوارات</a>
<a href="computers.php">💻 الحاسبات</a>
<a href="used.php">♻️ المستعمل</a>
<a href="admin.php">⚙️ لوحة التحكم</a>
</div>
</nav>

<h1>♻️ المستعمل</h1>
<div class="products">
<?php foreach($products as $p): ?>
<div class="product">
<h3><?= $p['name'] ?></h3>
<p><?= $p['description'] ?></p>
<p>السعر: <?= $p['price'] ?>$</p>
</div>
<?php endforeach; ?>
</div>

<script>
function toggleSections(){
    let x=document.getElementById("sectionsDropdown");
    if(x.style.display==="none") x.style.display="block";
    else x.style.display="none";
}
</script>
</body>
</html>
