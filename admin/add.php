<?php
session_start();
include '../config.php';
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>إضافة منتج</title>
</head>
<body>
  <h2>إضافة منتج جديد</h2>

  <?php if(isset($_SESSION['msg'])){ echo "<p>".$_SESSION['msg']."</p>"; unset($_SESSION['msg']); } ?>

  <form action="process_add.php" method="POST" enctype="multipart/form-data">
      <label>اسم المنتج:</label><br>
      <input type="text" name="name" required><br><br>

      <label>السعر:</label><br>
      <input type="number" step="0.01" name="price" required><br><br>

      <label>القسم:</label><br>
      <select name="section" required>
          <option value="الهواتف">📱 الهواتف</option>
          <option value="الإكسسوارات">🎧 الإكسسوارات</option>
          <option value="العروض">🔥 العروض</option>
      </select><br><br>

      <label>صورة المنتج:</label><br>
      <input type="file" name="image"><br><br>

      <label>
          <input type="checkbox" name="is_offer"> منتج ضمن العروض
      </label><br><br>

      <button type="submit" name="add">💾 حفظ</button>
  </form>

  <br>
  <a href="index.php">⬅️ رجوع للوحة التحكم</a>
</body>
</html>
