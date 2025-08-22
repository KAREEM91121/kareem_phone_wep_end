<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المخزن</title>
    <style>
        body { font-family: Arial, sans-serif; direction: rtl; text-align: center; background: #f8f8f8; }
        .container { width: 80%; margin: 50px auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); }
        h1 { color: #ff6600; }
        .btn { display: inline-block; margin: 10px; padding: 12px 20px; background: #ff6600; color: white; text-decoration: none; border-radius: 8px; transition: 0.3s; }
        .btn:hover { background: #e65c00; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; }
        th { background: #ff6600; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 إدارة المخزن</h1>
        
        <table>
            <tr>
                <th>📦 المنتج</th>
                <th>📊 الكمية</th>
                <th>⚠️ الحد الأدنى</th>
            </tr>
            <!-- مثال ثابت -->
            <tr>
                <td>هاتف آيفون</td>
                <td>12</td>
                <td>5</td>
            </tr>
        </table>

        <br>
        <a href="dashboard.php" class="btn">🔙 الرجوع للوحة التحكم</a>
    </div>
</body>
</html>
