<?php
include 'config.php';
// جلب كل صور السلايدر
$banners = $conn->query("SELECT image FROM slider_images ORDER BY id DESC");
// جلب منتجات العروض
$offers  = $conn->query("SELECT * FROM products WHERE section='العروض' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>العروض 🔥 - متجر الهواتف</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Tajawal:wght@400;700&display=swap');
*{box-sizing:border-box;}
body{margin:0;font-family:'Tajawal','Cairo',sans-serif;background:#fff8f0;color:#333;transition:.3s;text-align:center;}
.dark body{background:#1e1e1e;color:#ddd;}

/* سلايدر */
.banner-slider{position:relative;overflow:hidden;border-radius:30px;margin-bottom:20px;height:250px;}
.banner-slider img{width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;opacity:0;transition:opacity 1s ease;}
.banner-slider img.active{opacity:1;}
.banner-dots{position:absolute;bottom:15px;width:100%;text-align:center;z-index:100;}
.banner-dots span{display:inline-block;width:12px;height:12px;margin:0 4px;background:rgba(255,255,255,0.6);border-radius:50%;cursor:pointer;transition:0.3s;}
.banner-dots span.active{background:#ff5500;}

/* المنتجات */
h2{margin:18px 0 8px;}
.products{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;}
.card{background:#fff;border:1px solid #eee;border-radius:30px;padding:10px;text-align:center;transition:.3s;}
.card:hover{transform:translateY(-4px); box-shadow:0 0 20px #ff9900ff;}
.card img{width:100%;height:180px;object-fit:contain;background:#f7f7f7;border-radius:30px;}
.card h3{margin:10px 0 4px;font-size:18px;}
.price{color:#e60000;font-weight:700;font-size:18px;}
.row-btns{display:flex;gap:8px;justify-content:center;margin-top:8px;flex-wrap:wrap;}
.row-btns a{border:none;border-radius:30px;padding:6px 10px;font-weight:700;cursor:pointer;text-decoration:none;transition:0.3s;}
.spec{background:#4CAF50;color:#fff;}
.spec:hover{background:#45a049;transform:scale(1.05);}

/* Desktop nav */
.desktop-nav nav{display:flex;align-items:center;justify-content:space-between;background:#ff5500;color:#fff;padding:10px 16px;}
.desktop-nav .nav-center img{height:40px;}
.desktop-nav .btn{background:#fff;color:#ff5500;border:none;border-radius:30px;padding:8px 16px;font-weight:700;cursor:pointer;transition:0.3s ease;}
.desktop-nav .btn:hover{background:#ff5500;color:#fff;transform: scale(1.05);box-shadow:0 0 20px #ff9900ff;}
.desktop-nav .cart{background:#fff;color:#ff5500;border:none;border-radius:30px;padding:8px 16px;font-weight:700;cursor:pointer;transition:0.3s ease;}
.desktop-nav .cart:hover{background:#ff5500;color:#fff;transform: scale(1.05);box-shadow:0 0 20px #ff9900ff;}
.dropdown{position:relative;}
.dropdown-content{display:none;position:absolute;right:0;top:110%;background:#fff;border-radius:30px;min-width:160px;box-shadow:0 0 20px #ff9900ff;overflow:hidden;z-index:999;}
.dropdown-content a{display:block;padding:6px 10px;text-decoration:none;color:#333;transition:0.3s;}
.dropdown-content a:hover{background:#ff5500;color:#fff;}
.dropdown:hover .dropdown-content{display:block;}

/* Auth button */
.auth-buttons{position:absolute;top:15px;right:120px;}
.auth-buttons .btn{background:white;color:orange;padding:8px 8px;margin:5px;border-radius:30px;font-weight:bold;text-decoration:none;transition:0.3s;}
.auth-buttons .btn:hover{background:darkorange;transform:scale(1.05);}

/* Mobile bottom nav */
.mobile-nav{display:none;position:fixed;bottom:0;left:0;width:100%;background:#ff5500;justify-content:space-around;padding:8px 0;z-index:1000;border-top-left-radius:15px;border-top-right-radius:15px;}
.mobile-nav .btn, .mobile-nav .cart{
    background:#fff;color:#ff5500;border-radius:30px;
    padding:4px 6px; /* أصغر حجم على الهاتف */
    font-size:14px;
    font-weight:bold;
    text-decoration:none;
    transition:.3s;
}
.mobile-nav .btn:hover, .mobile-nav .cart:hover{background:#ff5500;color:#fff;}
.mobile-nav .mobile-dropdown{display:none;width:100%;background:#fff;border-radius:15px;margin-top:4px;box-shadow:0 0 15px rgba(0,0,0,0.2);}
.mobile-nav .mobile-dropdown a{display:block;padding:8px 16px;color:#333;text-decoration:none;}
.mobile-nav .mobile-dropdown a:hover{background:#ff5500;color:#fff;}

/* Dark mode cards & dropdown */
.dark .card{background:#2c2c2c;border-color:#3a3a3a;}
.dark .dropdown-content{background:#2c2c2c;}
.dark .dropdown-content a{color:#ddd;}

/* Container */
.container{padding:16px;}

/* responsive */
@media(max-width:600px){
  .desktop-nav{display:none;}
  .mobile-nav{display:flex;}
  .auth-buttons{display:none;}
  .banner-slider{height:150px;}
}
</style>
</head>
<body>

<!-- Desktop nav -->
<header class="desktop-nav">
  <nav>
    <a class="cart" href="cart.php">🛒 السلة</a>
    <div class="nav-center">
      <a href="index.php"><img src="images/logo.png" alt="كريم فون"></a>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
      <div class="dropdown">
        <button class="btn">الأقسام ⬇️</button>
        <div class="dropdown-content">
          <a href="phones.php">الهواتف 📱</a>
          <a href="accessories.php">الإكسسوارات 🎧</a>
          <a href="computers.php">الحاسبات 💻</a>
        </div>
      </div>
      <button class="btn" onclick="toggleDark()">🌙</button>
    </div>
  </nav>
</header>

<!-- Auth button -->
<div class="auth-buttons">
  <a href="admin/login.php" class="btn">تسجيل دخول</a>
</div>

<!-- Mobile bottom nav -->
<nav class="mobile-nav">
  <button class="btn" onclick="toggleMobileDropdown()">الأقسام ⬇️</button>
  <button class="btn" onclick="toggleDark()">🌙</button>
  <a class="cart" href="cart.php">🛒</a>
  <div class="mobile-dropdown">
    <a href="phones.php">الهواتف 📱</a>
    <a href="accessories.php">الإكسسوارات 🎧</a>
    <a href="computers.php">الحاسبات 💻</a>
    <a href="index.php">العروض 🔥</a>
  </div>
</nav>

<main class="container">
  <h2>صور العروض</h2>
  <div class="banner-slider">
    <?php if($banners->num_rows): while($b = $banners->fetch_assoc()): ?>
      <img src="<?= $b['image'] ?>" alt="عرض" onerror="this.onerror=null;this.src='images/default.png';">
    <?php endwhile; else: ?>
      <img src="images/default.png" alt="عرض">
    <?php endif; ?>
    <div class="banner-dots"></div>
  </div>

  <h2>المنتجات على العرض 🔥</h2>
  <div class="products">
    <?php if($offers->num_rows): while($p=$offers->fetch_assoc()): ?>
      <div class="card">
        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.onerror=null;this.src='images/default.png';">
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <div class="price"><?= htmlspecialchars($p['price']) ?> د.ع</div>
        <div class="row-btns">
          <a class="spec" href="specs.php?id=<?= $p['id'] ?>">عرض المواصفات</a>
        </div>
      </div>
    <?php endwhile; else: ?>
      <p>موقعنا : كربلاء حي الوفاء شارع المستوصف ومتوفر توصيل لكل المحافظات</p>
    <?php endif; ?>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
<script>
const notyf = new Notyf({duration:2000, position:{x:'right',y:'top'}});

function toggleDark(){
  document.documentElement.classList.toggle('dark');
  localStorage.setItem('dark', document.documentElement.classList.contains('dark')?'1':'0');
}

function toggleMobileDropdown(){
  const dropdown = document.querySelector('.mobile-dropdown');
  dropdown.style.display = dropdown.style.display==='block'?'none':'block';
}

window.addEventListener('DOMContentLoaded',()=>{
  if(localStorage.getItem('dark')==='1'){document.documentElement.classList.add('dark');}

  let slides = document.querySelectorAll('.banner-slider img');
  let dotsContainer = document.querySelector('.banner-dots');
  let current = 0;

  slides.forEach((s,i)=>{
    let dot = document.createElement('span');
    if(i===0) dot.classList.add('active');
    dot.addEventListener('click',()=>{goToSlide(i);});
    dotsContainer.appendChild(dot);
  });
  let dots = dotsContainer.querySelectorAll('span');

  function showSlide(index){
    slides.forEach((s,i)=>s.classList.toggle('active', i===index));
    dots.forEach((d,i)=>d.classList.toggle('active', i===index));
    current = index;
  }
  function nextSlide(){showSlide((current+1)%slides.length);}
  function goToSlide(index){showSlide(index);}

  if(slides.length>0){setInterval(nextSlide,3000);}
});
</script>
</body>
</html>
