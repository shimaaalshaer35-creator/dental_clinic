<?php
require_once 'config.php';

// سنقوم بتعيين كلمة مرور جديدة معروفة
$username = 'admin'; // تأكد أن هذا هو اسم المستخدم لديك
$new_password = '123456';
$hash = password_hash($new_password, PASSWORD_DEFAULT);

try {
    // تحديث كلمة المرور والتأكد من طول الحقل
    $pdo->exec("ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL");
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$hash, $username]);
    
    if ($stmt->rowCount() > 0) {
        echo "<h2 style='color:green; text-align:center;'>تم تحديث كلمة المرور بنجاح!</h2>";
        echo "<p style='text-align:center;'>اسم المستخدم: <b>$username</b> | كلمة المرور: <b>$new_password</b></p>";
        echo "<p style='text-align:center;'><a href='login.php'>انتقل لصفحة تسجيل الدخول الآن</a></p>";
    } else {
        echo "<h2 style='color:red; text-align:center;'>لم يتم العثور على المستخدم '$username' في القاعدة.</h2>";
    }
} catch (PDOException $e) {
    echo "خطأ: " . $e->getMessage();
}
?>