<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// إذا لم يكن هناك جلسة نشطة، يتم توجيهه لصفحة تسجيل الدخول [cite: 114, 148]
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// دالة برمجية لفحص الصلاحيات الحساسة (مثال: صفحات الحذف والتعديل للمسؤول فقط) 
function checkAdminPrivilege() {
    if ($_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php?error=unauthorized");
        exit();
    }
}
?>