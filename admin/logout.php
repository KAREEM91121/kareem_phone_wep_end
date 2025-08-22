<?php
session_start();

// حذف جميع السيشن
session_unset();
session_destroy();

// رجوع للصفحة الرئيسية
header("Location: index.php");
exit();
?>
