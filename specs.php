<?php
include 'config.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
if(!$res->num_rows){ die("المنتج غير موجود"); }
$p = $res->fetch_assoc();

// تجهيز الصور
$imgs = [];
if(!empty($p['images'])){ $imgs = array_filter(array_map('trim', explode(',', $p['images']))); }
if(empty($imgs) && !empty($p['image'])){ $imgs = [$p['image']]; }
if(empty($imgs)){ $imgs = ["https://via.placeholder.com/600x400?text=No+Image"]; }

$desc = !empty($p['description']) ? $p['description'] : "لا توجد تفاصيل متاحة لهذا المنتج حالياً.";

// تحميل المواصفات من العمود specs (JSON)
$specs = [];
if(!empty($p['specs'])){
    $specs = json_decode($p['specs'], true);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>مواصفات - <?= htmlspecialchars($p['name']) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
*{box-sizing:border-box} body{margin:0;font-family:'Cairo',sans-serif;background:#fff8f0;color:#333}
.dark body,.dark{background:#1e1e1e;color:#ddd}
header{background:#ff7f50;color:#fff;padding:10px 16px}
nav{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.nav-center{margin-inline:auto;text-align:center}
.nav-center h1{margin:0}
nav .btn, .cart{background:#fff;color:#ff7f50;border:none;border-radius:8px;padding:8px 12px;cursor:pointer;text-decoration:none;font-weight:700}
.container{padding:18px;display:grid;gap:16px;justify-items:center}
.box{background:#fff;border:1px solid #eee;border-radius:14px;padding:16px;max-width:820px;width:100%}
.dark .box{background:#2c2c2c;border-color:#3a3a3a}
.title{margin:6px 0 12px;text-align:center}
.slider{position:relative;max-width:700px;width:100%;overflow:hidden;border-radius:12px}
.slide{display:none}
.slide.active{display:block}
.slide img{width:100%;height:360px;object-fit:contain;background:#f7f7f7}
.ctrl{position:absolute;top:50%;transform:translateY(-50%);background:rgba(0,0,0,.5);color:#fff;border:none;border-radius:8px;padding:6px 10px;cursor:pointer}
.prev{left:10px}.next{right:10px}
.actions{display:flex;gap:10px;justify-content:center;margin-top:14px;flex-wrap:wrap}
.btn-main{background:#ff7f50;color:#fff;border:none;border-radius:10px;padding:10px 14px;font-weight:700;text-decoration:none;cursor:pointer}
.btn-sec{background:#999;color:#fff;border:none;border-radius:10px;padding:10px 14px;font-weight:700;text-decoration:none;cursor:pointer}
.price{color:#ff7f50;font-weight:700;text-align:center;font-size:18px;margin-top:6px}

/* تنسيق المواصفات */
.specs{margin-top:16px;background:#fff3e0;border:1px solid #ffd8b1;border-radius:10px;padding:14px;max-width:800px;width:100%}
.specs h3{text-align:center;color:#ff7f50;margin-bottom:10px}
.specs ul{list-style:none;padding:0}
.specs li{padding:6px 0;border-bottom:1px solid #ffe0c4}
.specs li:last-child{border-bottom:none}
</style>
<script>
function toggleDark(){document.documentElement.classList.toggle('dark');localStorage.setItem('dark',document.documentElement.classList.contains('dark')?'1':'0')}
window.addEventListener('DOMContentLoaded',()=>{if(localStorage.getItem('dark')==='1'){document.documentElement.classList.add('dark')}})
</script>
</head>
<body>
<header>
  <nav>
    <div class="nav-center"><h1>كريم فون</h1></div>
    <button class="btn" onclick="toggleDark()">وضع داكن 🌙</button>
    <a class="cart" href="cart.php">🛒 السلة</a>
  </nav>
</header>

<main class="container">
  <div class="box">
    <h2 class="title"><?= htmlspecialchars($p['name']) ?></h2>

    <div class="slider" id="slider">
      <?php foreach($imgs as $i=>$src): ?>
        <div class="slide<?= $i===0?' active':'' ?>"><img src="<?= htmlspecialchars($src) ?>" alt="صورة المنتج"></div>
      <?php endforeach; ?>
      <?php if(count($imgs)>1): ?>
        <button class="ctrl prev" onclick="move(-1)">&#10094;</button>
        <button class="ctrl next" onclick="move(1)">&#10095;</button>
      <?php endif; ?>
    </div>

    <div class="price"><?= htmlspecialchars($p['price']) ?> د.ع</div>
    <p><?= nl2br(htmlspecialchars($desc)) ?></p>

    <!-- عرض المواصفات -->
    <?php if(!empty($specs)): ?>
    <div class="specs">
      <h3>📋 المواصفات</h3>
      <ul>
        <?php foreach($specs as $key => $value): ?>
          <li><strong><?= htmlspecialchars($key) ?>:</strong> <?= htmlspecialchars($value) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <div class="actions">
      <a class="btn-main" href="cart.php?action=add&id=<?= $p['id'] ?>">إضافة إلى السلة</a>
      <a class="btn-sec" href="javascript:history.back()">الرجوع</a>
    </div>
  </div>
</main>

<script>
let idx=0;
const slides=[...document.querySelectorAll('.slide')];
function show(n){slides.forEach(s=>s.classList.remove('active'));slides[n].classList.add('active')}
function move(d){idx=(idx+d+slides.length)%slides.length;show(idx)}
</script>
</body>
</html>
