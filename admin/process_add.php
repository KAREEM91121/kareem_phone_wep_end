<?php
session_start();
include '../config.php';

// تأكد من تسجيل الدخول
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// التحقق من إرسال النموذج
if(isset($_POST['add'])){
    $name     = $_POST['name'];
    $price    = $_POST['price'];
    $section  = $_POST['section'];
    $is_offer = isset($_POST['is_offer']) ? 1 : 0;

    // رفع الصورة
    $image = "";
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $target_dir = "../uploads/";
        if(!is_dir($target_dir)){ mkdir($target_dir, 0777, true); }

        $image = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image);
    }

    // إضافة المنتج في قاعدة البيانات
    $sql = "INSERT INTO products (name, price, section, image, is_offer) 
            VALUES ('$name', '$price', '$section', '$image', '$is_offer')";

    if($conn->query($sql)){
        $_SESSION['msg'] = "✅ تم إضافة المنتج بنجاح";
        header("Location: add.php"); // يرجع لنفس صفحة الإضافة
        exit();
    }else{
        $_SESSION['msg'] = "❌ فشل في إضافة المنتج: " . $conn->error;
        header("Location: add.php");
        exit();
    }
}else{
    header("Location: add.php");
    exit();
}
?>
