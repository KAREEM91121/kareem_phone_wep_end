<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

include("../config.php");
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }

$sectionsSpecs = [
    'الهواتف' => ['الشاشة', 'الكاميرا', 'البطارية', 'المعالج'],
    'الحاسبات' => ['المعالج', 'الرام', 'التخزين', 'نوع الشاشة'],
    'الإكسسوارات' => ['النوع', 'اللون', 'الاتصال', 'الوظائف الإضافية'],
    'العروض' => ['الوصف']
];

if(!isset($_GET['id'])){
    die("المنتج غير محدد");
}

$id = intval($_GET['id']);
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if(!$product) die("المنتج غير موجود");

$existingSpecs = $product['specs'] ? json_decode($product['specs'], true) : [];

if($_SERVER['REQUEST_METHOD']=="POST"){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $section = $_POST['section'];
    $specs = isset($_POST['specs']) ? json_encode($_POST['specs'], JSON_UNESCAPED_UNICODE) : '';
    
    $image = $product['image'];
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        if(!empty($image) && file_exists('../'.$image)){
            unlink('../'.$image); // حذف الصورة القديمة
        }
        if(!is_dir('../uploads')) mkdir('../uploads', 0777, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = 'uploads/'.time().'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../'.$filename);
        $image = $filename;
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, section=?, image=?, specs=? WHERE id=?");
    $stmt->bind_param("sdsssi", $name, $price, $section, $image, $specs, $id);
    $stmt->execute();
    $stmt->close();

    $success = "تم تحديث المنتج بنجاح!";
    $product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
    $existingSpecs = $product['specs'] ? json_decode($product['specs'], true) : [];
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل المنتج</title>
<style>
body {font-family:'Tahoma',sans-serif; background:#f0f0f0; text-align:center;}
form {background:#fff; padding:20px; margin:auto; width:400px; border-radius:10px; box-shadow:0 0 10px #aaa;}
input,select,textarea {margin:10px auto; padding:10px; width:90%;}
textarea {height:100px;}
button {padding:10px 20px; background:orange; border:none; color:#fff; border-radius:5px;}
img.preview {max-width:100px; margin-top:10px;}
.success {color:green; margin:10px 0;}
.specs-container {display:none; text-align:right;}
.specs-container.active {display:block;}
nav a {margin:0 10px; padding:10px 15px; background:orange; color:#fff; border-radius:5px; text-decoration:none;}
</style>
</head>
<body>
<h2>✏️ تعديل المنتج</h2>
<nav>
  <a href="dashboard.php">📋 لوحة التحكم</a>
  <a href="logout.php">🚪 تسجيل خروج</a>
</nav>

<?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" value="<?= $product['name'] ?>" required>
    <input type="number" step="1" name="price" value="<?= $product['price'] ?>" required>
    <select name="section" id="sectionSelect" required onchange="showSpecs()">
        <option value="">اختر القسم</option>
        <?php foreach($sectionsSpecs as $sec => $specsArr): ?>
            <option value="<?= $sec ?>" <?= $product['section']==$sec ? 'selected' : '' ?>><?= $sec ?></option>
        <?php endforeach; ?>
    </select>

    <?php foreach($sectionsSpecs as $sec => $specsArr): ?>
        <div class="specs-container" id="specs-<?= $sec ?>">
            <?php foreach($specsArr as $spec): ?>
                <input type="text" name="specs[<?= $spec ?>]" value="<?= isset($existingSpecs[$spec]) ? $existingSpecs[$spec] : '' ?>">
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
    <?php if($product['image']): ?>
        <img id="preview" class="preview" src="<?= $product['image'] ?>">
    <?php else: ?>
        <img id="preview" class="preview" src="#" style="display:none;">
    <?php endif; ?>
    
    <button type="submit">حفظ التعديلات</button>
</form>

<script>
function previewImage(event){
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
function showSpecs(){
    const section = document.getElementById('sectionSelect').value;
    document.querySelectorAll('.specs-container').forEach(div => div.classList.remove('active'));
    if(section) document.getElementById('specs-'+section).classList.add('active');
}
window.onload = function(){ showSpecs(); };
</script>
</body>
