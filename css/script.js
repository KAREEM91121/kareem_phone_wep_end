/* ---------- إعدادات عامة ---------- */
body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #fff;
    color: #333;
}

/* ---------- الهيدر والقائمة الرئيسية ---------- */
header {
    background-color: #ff6600;
    padding: 15px 0;
    text-align: center;
}

header h1 {
    color: #fff;
    margin: 0;
    font-size: 28px;
    font-weight: bold;
}

/* ---------- قوائم الوسط ---------- */
nav {
    margin-top: 10px;
}

nav a, .dropbtn {
    display: inline-block;
    margin: 0 15px;
    padding: 10px 15px;
    color: #fff;
    font-weight: bold;
    border-radius: 5px;
    transition: 0.3s;
}

nav a:hover, .dropbtn:hover {
    background-color: #e65c00;
}

/* ---------- Dropdown الأقسام ---------- */
.dropdown {
    display: inline-block;
    position: relative;
}

.dropdown-content {
    display: none;
    position: absolute;
    top: 40px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #fff;
    min-width: 150px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    z-index: 10;
    border-radius: 5px;
}

.dropdown-content a {
    display: block;
    padding: 10px;
    color: #333;
}

.dropdown-content a:hover {
    background-color: #ff6600;
    color: #fff;
}

.dropdown:hover .dropdown-content {
    display: block;
}

/* ---------- المنتجات على شكل مربعات ---------- */
.products {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    padding: 20px;
    justify-items: center;
}

.product-card {
    background-color: #fff;
    border: 2px solid #ff6600;
    border-radius: 10px;
    width: 200px;
    text-align: center;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.product-card img {
    width: 100%;
    height: 150px;
    object-fit: contain;
    border-bottom: 1px solid #ff6600;
}

.product-card h3 {
    margin: 10px 0 5px;
    color: #ff6600;
}

.product-card p {
    margin: 5px 0;
}

.product-card button, .product-card a {
    display: block;
    margin: 5px auto;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    background-color: #ff6600;
    color: #fff;
    cursor: pointer;
    text-decoration: none;
}

.product-card button:hover, .product-card a:hover {
    background-color: #e65c00;
}

/* ---------- صفحة المواصفات ---------- */
.specs-page img {
    width: 300px;
    max-width: 90%;
    display: block;
    margin: 10px auto;
    border-bottom: 2px solid #ff6600;
}

.specs-page ul {
    list-style: none;
    padding: 0;
    margin: 10px auto;
    max-width: 400px;
}

.specs-page li {
    margin: 5px 0;
    padding: 5px;
    border-bottom: 1px solid #ff6600;
}

/* ---------- صفحة السلة ---------- */
.cart-item {
    border-bottom: 1px solid #ff6600;
    padding: 10px;
    display: flex;
    justify-content: space-between;
}

/* ---------- متجاوب للجوال ---------- */
@media screen and (max-width: 768px) {
    nav a, .dropbtn {
        margin: 5px;
        padding: 8px 10px;
        font-size: 14px;
    }

    .products {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    }
}
let slides = document.querySelectorAll('.slide');
let current = 0;
if(slides.length){
    slides[current].classList.add('active');
    setInterval(()=>{
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    },3000);
}
function loadProducts(query='',section=currentSection){
    fetch('search_all_sections.php?query='+encodeURIComponent(query)+'&section='+encodeURIComponent(section))
    .then(res=>res.text())
    .then(html=>{
        document.querySelector('.products').innerHTML=html;
    })
    .catch(err=>console.error(err));
}
