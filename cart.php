<?php
session_start();
include 'config.php';

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = []; // cart: [id => qty]

// إضافة منتج
if(isset($_GET['action']) && $_GET['action']==='add' && isset($_GET['id'])){
  $id = intval($_GET['id']);
  $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
  header("Location: cart.php?notif=add");
  exit;
}

// حذف منتج
if(isset($_GET['action']) && $_GET['action']==='remove' && isset($_GET['id'])){
  $id = intval($_GET['id']);
  unset($_SESSION['cart'][$id]);
  header("Location: cart.php?notif=remove");
  exit;
}

// تفريغ السلة
if(isset($_GET['action']) && $_GET['action']==='clear'){
  $_SESSION['cart'] = [];
  header("Location: cart.php?notif=clear");
  exit;
}

// تعديل كمية المنتج
if(isset($_GET['action']) && $_GET['action']==='update' && isset($_GET['id']) && isset($_GET['qty'])){
  $id = intval($_GET['id']);
  $qty = intval($_GET['qty']);
  if($qty > 0) $_SESSION['cart'][$id] = $qty;
  else unset($_SESSION['cart'][$id]);
  header("Location: cart.php");
  exit;
}

// قراءة تفاصيل المنتجات
$items = [];
$total = 0;
if($_SESSION['cart']){
  $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
  $q = $conn->query("SELECT id,name,price,image FROM products WHERE id IN ($ids)");
  while($row = $q->fetch_assoc()){
    $qty = $_SESSION['cart'][$row['id']];
    $row['qty'] = $qty;
    $row['sum'] = floatval($row['price']) * $qty;
    $items[] = $row;
    $total += $row['sum'];
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>السلة 🛒 - متجر الهواتف</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
<script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Cairo',sans-serif;background:#fff8f0;color:#333;transition:0.3s}
.dark body,.dark{background:#1e1e1e;color:#ddd}
header{background:#fc4f0f;color:#fff;padding:10px 15px;display:flex;align-items:center;justify-content:space-between}
header h1{margin:0;font-size:22px}
header nav{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
header nav .btn, .cart-btn{background:#fff;color:#ff7f50;border:none;border-radius:30px;padding:8px 14px;font-weight:700;cursor:pointer;text-decoration:none;transition:0.3s}
header nav .btn:hover,.cart-btn:hover{opacity:0.8}
.container{padding:20px;max-width:1200px;margin:auto}
h2{margin-bottom:15px;text-align:center;font-size:24px}
.table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,0.1);transition:0.3s}
.table th,.table td{border:1px solid #ff7b00ff;padding:12px;text-align:center;font-size:16px}
.table th{background:#ffe5d9}
.item-img{width:60px;height:60px;object-fit:contain;border-radius:8px}
.btn-sec{background:#999;color:#fff;border:none;border-radius:8px;padding:8px 12px;font-weight:600;cursor:pointer;transition:0.3s}
.btn-sec:hover{opacity:0.8}
.btn-main{background:#ff7f50;color:#fff;border:none;border-radius:8px;padding:10px 16px;font-weight:700;cursor:pointer;transition:0.3s}
.btn-main:hover{opacity:0.85}
.actions{display:flex;gap:10px;justify-content:center;margin-top:15px;flex-wrap:wrap}
.summary{text-align:center;font-weight:700;margin-top:15px;font-size:18px}
.dark .table{background:#2c2c2c}
.dark .table th,.dark .table td{border-color:#444}
.dark .btn-sec{background:#555;color:#fff}
.dark .btn-main{background:#ff7f50;color:#fff}
.cards-grid{display:none;gap:12px}
.cart-card{background:#fff;padding:15px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.15);display:flex;flex-direction:column;align-items:center;transition:0.3s;opacity:0;transform:translateY(20px);animation:fadeInUp 0.5s forwards;}
.cart-card:hover{transform:translateY(0) scale(1.02);box-shadow:0 4px 12px rgba(0,0,0,0.2)}
.cart-card img{width:100%;max-width:150px;height:auto;margin-bottom:10px;border-radius:6px}
.cart-card .info{display:flex;flex-direction:column;gap:4px;text-align:center;margin-bottom:10px;font-size:14px}
.cart-card .info span{font-weight:600}
.cart-card .actions{display:flex;gap:8px;justify-content:center;width:100%}
.quantity-control{display:flex;gap:5px;align-items:center}
.quantity-control button{background:#ff7f50;color:#fff;border:none;border-radius:6px;padding:4px 8px;cursor:pointer;font-weight:600;transition:0.3s}
.quantity-control button:hover{opacity:0.85}
.quantity-control input{width:40px;text-align:center;border-radius:6px;border:1px solid #ccc;padding:4px}
@keyframes fadeInUp{0%{opacity:0;transform:translateY(20px)}100%{opacity:1;transform:translateY(0)}}
.cart-card.fade-out{animation:fadeOutUp 0.3s forwards}
@keyframes fadeOutUp{0%{opacity:1;transform:translateY(0)}100%{opacity:0;transform:translateY(-20px)}}
@media (max-width:768px){.table{display:none}.cards-grid{display:grid;grid-template-columns:1fr 1fr}}
@media (max-width:480px){.cards-grid{grid-template-columns:1fr} header{flex-direction:column;align-items:center;gap:10px}}
</style>
<script>
const notyf = new Notyf({duration:2000, position:{x:'right',y:'top'}});
function toggleDark(){
  document.documentElement.classList.toggle('dark');
  localStorage.setItem('dark',document.documentElement.classList.contains('dark')?'1':'0')
}
function removeCard(id){
  const el = document.getElementById('card-'+id);
  el.classList.add('fade-out');
  setTimeout(()=>{ window.location.href = "cart.php?action=remove&id=" + id; },300);
}
function updateQty(id,delta){
  let input = document.getElementById('qty-'+id);
  let qty = parseInt(input.value)+delta;
  if(qty<1) qty=1;
  input.value = qty;
  window.location.href = "cart.php?action=update&id="+id+"&qty="+qty;
}
function checkout(){
  let items = [];
  <?php foreach($items as $it): ?>
    items.push("<?= htmlspecialchars($it['name']) ?> x <?= (int)$it['qty'] ?> = <?= number_format($it['sum'],2) ?> د.ع");
  <?php endforeach; ?>
  if(items.length===0){ notyf.error('السلة فارغة'); return; }
  let message = "مرحبا، أريد شراء المنتجات التالية:%0A" + items.join('%0A') + "%0Aالإجمالي: <?= number_format($total,2) ?> د.ع";
  window.open("https://wa.me/07852728436?text="+message,"_blank");
  notyf.success('جارٍ تحويلك إلى واتساب');
}
window.addEventListener('DOMContentLoaded',()=>{
  if(localStorage.getItem('dark')==='1'){ document.documentElement.classList.add('dark') }
  const params = new URLSearchParams(window.location.search);
  if(params.get('notif')==='add'){ notyf.success('تم إضافة المنتج'); }
  if(params.get('notif')==='remove'){ notyf.success('تم حذف المنتج'); }
  if(params.get('notif')==='clear'){ notyf.success('تم تفريغ السلة'); }
});
</script>
</head>
<body>
<header>
<h1>متجر الهواتف</h1>
<nav>
  <button class="btn" onclick="toggleDark()">🌙</button>
  <a class="cart-btn" href="index.php">🏠 الرئيسية</a>
</nav>
</header>

<main class="container">
<h2>🛒 السلة</h2>

<?php if(!$items): ?>
<p style="text-align:center;font-size:18px;margin-top:20px">السلة فارغة حالياً.</p>
<div class="actions"><a class="btn-main" href="index.php">العودة للعروض</a></div>
<?php else: ?>
<table class="table">
<tr><th>الصورة</th><th>المنتج</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th><th>إجراء</th></tr>
<?php foreach($items as $it): ?>
<tr>
<td><img class="item-img" src="<?= htmlspecialchars($it['image']) ?>" alt=""></td>
<td><?= htmlspecialchars($it['name']) ?></td>
<td><?= htmlspecialchars($it['price']) ?> د.ع</td>
<td>
<div class="quantity-control">
<button onclick="updateQty(<?= $it['id'] ?>,-1)">➖</button>
<input type="text" id="qty-<?= $it['id'] ?>" value="<?= (int)$it['qty'] ?>" readonly>
<button onclick="updateQty(<?= $it['id'] ?>,1)">➕</button>
</div>
</td>
<td><?= number_format($it['sum'],2) ?> د.ع</td>
<td><button class="btn-sec" onclick="removeCard(<?= $it['id'] ?>)">🗑️ حذف</button></td>
</tr>
<?php endforeach; ?>
</table>

<div class="cards-grid">
<?php foreach($items as $it): ?>
<div class="cart-card" id="card-<?= $it['id'] ?>">
<img src="<?= htmlspecialchars($it['image']) ?>" alt="">
<div class="info">
<span><?= htmlspecialchars($it['name']) ?></span>
<span>السعر: <?= htmlspecialchars($it['price']) ?> د.ع</span>
<span>الإجمالي: <?= number_format($it['sum'],2) ?> د.ع</span>
<div class="quantity-control">
<button onclick="updateQty(<?= $it['id'] ?>,-1)">➖</button>
<input type="text" id="qty-<?= $it['id'] ?>" value="<?= (int)$it['qty'] ?>" readonly>
<button onclick="updateQty(<?= $it['id'] ?>,1)">➕</button>
</div>
</div>
<div class="actions"><button class="btn-sec" onclick="removeCard(<?= $it['id'] ?>)">🗑️ حذف</button></div>
</div>
<?php endforeach; ?>
</div>

<div class="summary">الإجمالي: <?= number_format($total,2) ?> د.ع</div>
<div class="actions">
<button class="btn-sec" onclick="window.location.href='cart.php?action=clear'">تفريغ السلة</button>
<button class="btn-main" onclick="checkout()">🛒 إتمام الشراء</button>
</div>
<?php endif; ?>
</main>
</body>
</html>
