<?php
session_start();
include('../config.php');
if(!isset($_SESSION['admin'])){ header("Location: ../login.php"); exit(); }

// إضافة صورة جديدة
if(isset($_POST['add'])){
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $folder = '../images/slider/';
        if(!is_dir($folder)) mkdir($folder, 0777, true);
        $file_name = time().'_'.basename($_FILES['image']['name']);
        $target = $folder.$file_name;
        if(move_uploaded_file($_FILES['image']['tmp_name'],$target)){
            $conn->query("INSERT INTO slider_images (image) VALUES ('images/slider/$file_name')");
            $msg = "تم إضافة الصورة بنجاح!";
        } else $msg = "فشل رفع الصورة!";
    } else $msg = "يرجى اختيار صورة صحيحة!";
}

// حذف صورة
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image FROM slider_images WHERE id=$id");
    if($res->num_rows){
        $img = $res->fetch_assoc()['image'];
        if(file_exists('../'.$img)) unlink('../'.$img);
        $conn->query("DELETE FROM slider_images WHERE id=$id");
        $msg = "تم حذف الصورة بنجاح!";
    }
}

// جلب كل الصور
$images = $conn->query("SELECT * FROM slider_images ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة تحكم السلايدر</title>
<style>
body{font-family:'Tahoma',sans-serif;background:#fafafa;padding:20px;text-align:center;}
h1{color:orange;}
form{margin:20px 0;}
input[type=file]{padding:5px;}
button{padding:6px 12px;background:orange;color:#fff;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:darkorange;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ddd;padding:10px;text-align:center;}
th{background:#eee;}
img{width:120px;height:auto;border-radius:10px;}
a.delete{background:red;color:#fff;padding:4px 8px;border-radius:5px;text-decoration:none;}
a.delete:hover{background:darkred;}
.msg{color:green;margin:10px;}
</style>
</head>
<body>
<h1>🖼 لوحة تحكم صور السلايدر</h1>

<?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <button type="submit" name="add">إضافة صورة</button>
</form>

<table>
<tr><th>ID</th><th>الصورة</th><th>إجراءات</th></tr>
<?php while($row=$images->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><img src="../<?= $row['image'] ?>" alt="صورة السلايدر"></td>
<td><a class="delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟');">حذف</a></td>
</tr>
<?php endwhile; ?>
</table>

<a href="../index.php">🏠 العودة للصفحة الرئيسية</a>
</body>
</html>
