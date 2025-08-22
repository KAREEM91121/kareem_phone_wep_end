<?php
session_start();
include("../config.php");

if(isset($_POST['username']) && isset($_POST['password'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // تسجيل دخول بسيط (ممكن تطوره لاحقاً)
    if($username == "kareem_iq" && $password == "@@2007@@C"){
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "خطأ في اسم المستخدم أو كلمة المرور";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل دخول</title>
<style>
body {font-family: 'Tahoma', sans-serif; background:#f0f0f0; text-align:center; padding:50px;}
form {background:#fff; padding:40px; display:inline-block; border-radius:20px; box-shadow:0 0 20px #ff9900ff;}
input {display:block; margin:10px auto; padding:10px; width:200px;}
button {padding:10px 20px; background:orange; border:none; color:#fff; border-radius:5px; cursor:pointer;}
</style>
</head>
<body>
<h2>تسجيل دخول المدير</h2>
<form method="post">
    <input type="text" name="username" placeholder="اسم المستخدم" required>
    <input type="password" name="password" placeholder="كلمة المرور" required>
    <button type="submit">دخول</button>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</form>
</body>
</html>
