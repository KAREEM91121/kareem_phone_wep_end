<?php
session_start();
if(!isset($_SESSION['admin'])){header("Location: login.php"); exit();}
include("../config.php");

if($_SERVER['REQUEST_METHOD']=="POST"){
    $name    = $_POST['name'];
    $price   = $_POST['price'];
    $section = $_POST['section'];
    $image   = $_POST['image'];

    // جمع المواصفات كـ JSON
    $specs_arr = [];
    if(isset($_POST['specs']) && is_array($_POST['specs'])){
        foreach($_POST['specs'] as $key => $value){
            if(!empty($value)){
                $specs_arr[$key] = $value;
            }
        }
    }
    $specs_json = json_encode($specs_arr, JSON_UNESCAPED_UNICODE);

    $stmt = $conn->prepare("INSERT INTO products (name,price,section,image,specs) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sdsss",$name,$price,$section,$image,$specs_json);
    $stmt->execute();
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة منتج</title>
<style>
body {font-family:'Tahoma',sans-serif; background:#f0f0f0; text-align:center;}
form {background:#fff; padding:80px; margin:auto; width:650px; border-radius:30px;  box-shadow:0 0 20px #ff9900ff;}
input,select {margin:5px auto; padding:10px; width:100%;}
button {padding:15px 80px; background:orange; border:none; color:#fff; border-radius:30px;}
.specs-div {margin-top:10px; text-align:right;}
.specs-div label {display:block; margin-top:5px;}
</style>
<script>
function updateSpecs(){
    var section = document.getElementById('section').value;
    var container = document.getElementById('specs_container');
    container.innerHTML = '';
    var specsFields = [];

    if(section==='الهواتف'){
        specsFields = ['الشاشة 🖥️','الكاميرا 📷','البطارية 🔋','المعالج ⚡'];
    } else if(section==='الحاسبات'){
        specsFields = ['المعالج ⚡','الرام 💾','الهارد 💿','الشاشة 🖥️'];
    } else if(section==='الإكسسوارات'){
        specsFields = ['النوع 🎁','اللون 🎨','الوزن ⚖️'];
    } else if(section==='العروض'){
        specsFields = ['الوصف 📝','الشروط 📌'];
    }

    specsFields.forEach(function(field){
        var label = document.createElement('label');
        label.textContent = field + ':';
        var input = document.createElement('input');
        input.type = 'text';
        input.name = 'specs['+field+']';
        container.appendChild(label);
        container.appendChild(input);
    });
}
</script>
</head>
<body>
<h2>➕ إضافة منتج جديد</h2>
<form method="post">
    <input type="text" name="name" placeholder="اسم المنتج" required>
    <input type="number" step="0.01" name="price" placeholder="السعر بالدينار" required>
<select name="section" id="section" onchange="updateSpecs()" required>
    <option value="">اختر القسم</option>
    <option value="الهواتف">📱 الهواتف</option>
    <option value="الإكسسوارات">🎧 الإكسسوارات</option>
    <option value="الحاسبات">💻 الحاسبات</option>
    <option value="العروض">🔥 العروض</option>
</select>
    <input type="text" name="image" placeholder="رابط صورة المنتج">
    
    <div class="specs-div" id="specs_container">
        <!-- سيتم إضافة الحقول هنا حسب القسم -->
    </div>

    <button type="submit">حفظ</button>
</form>
</body>
</html>
