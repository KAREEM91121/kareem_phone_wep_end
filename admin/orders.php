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
    <title>إدارة الفواتير</title>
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
        <h1>🧾 إدارة الفواتير</h1>
        
        <table>
            <tr>
                <th>📅 التاريخ</th>
                <th>👤 الزبون</th>
                <th>💲 الإجمالي</th>
                <th>⚙️ الإجراءات</th>
            </tr>
            <!-- مثال ثابت -->
            <tr>
                <td>2025-08-18</td>
                <td>كريم رياض</td>
                <td>450$</td>
                <td>
                    <a href="#" class="btn">👁️ عرض</a>
                    <a href="#" class="btn">🖨️ طباعة</a>
                </td>
            </tr>
        </table>

        <br>
        <a href="dashboard.php" class="btn">🔙 الرجوع للوحة التحكم</a>
    </div>
</body>
</html>
