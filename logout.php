<?php
// بدء الجلسة للوصول إلى البيانات المخزنة
session_start();

// إفراغ كافة متغيرات الجلسة
session_unset();

// تدمير الجلسة نهائياً من الخادم
session_destroy();

// إعادة التوجيه التلقائي لصفحة تسجيل الدخول
header("Location: login.php");
exit();