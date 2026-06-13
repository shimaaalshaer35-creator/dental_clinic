<?php
require_once 'auth_check.php';
require_once 'config.php';

if (!isset($_GET['id'])) {
    die("معرف المريض غير موجود.");
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    die("المريض غير موجود.");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طباعة ملف المريض | <?php echo htmlspecialchars($patient['name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; padding: 40px; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #1e3c72; padding-bottom: 20px; margin-bottom: 30px; }
        .header img { max-width: 120px; height: auto; margin-bottom: 15px; }
        .header h1 { color: #1e3c72; margin: 0; }
        .info-section { margin-bottom: 30px; }
        .info-row { display: flex; margin-bottom: 12px; border-bottom: 1px solid #f0f0f0; padding-bottom: 8px; }
        .label { font-weight: bold; width: 180px; color: #1e3c72; }
        .content { flex: 1; }
        .medical-box { background: #f9fbfd; border: 1px solid #e1e8f0; padding: 20px; border-radius: 8px; min-height: 150px; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 10px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
        .btn-print { background: #2a5298; color: white; padding: 10px 25px; border: none; border-radius: 6px; cursor: pointer; font-family: 'Cairo'; font-weight: bold; }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 30px; text-align: left;">
        <button onclick="window.print()" class="btn-print">إبدأ الطباعة الآن</button>
        <button onclick="window.close()" class="btn-print" style="background: #6c757d;">إغلاق</button>
    </div>

    <div class="header">
        <h1>عيادة الأسنان الذكية</h1>
        <p>ملف المريض الرسمي</p>
    </div>

    <div class="info-section">
        <div class="info-row">
            <div class="label">اسم المريض:</div>
            <div class="content"><?php echo htmlspecialchars($patient['name']); ?></div>
        </div>
        <div class="info-row">
            <div class="label">رقم التواصل:</div>
            <div class="content"><?php echo htmlspecialchars($patient['phone']); ?></div>
        </div>
        <div class="info-row">
            <div class="label">تاريخ الميلاد:</div>
            <div class="content"><?php echo htmlspecialchars($patient['birth_date']); ?></div>
        </div>
        <div class="info-row">
            <div class="label">تاريخ استخراج التقرير:</div>
            <div class="content"><?php echo date('Y-m-d'); ?></div>
        </div>
    </div>

    <div class="info-section">
        <h3 style="color: #1e3c72; border-right: 4px solid #1e3c72; padding-right: 10px;">التاريخ الطبي والملاحظات</h3>
        <div class="medical-box">
            <?php echo nl2br(htmlspecialchars($patient['medical_history'] ?: 'لا توجد ملاحظات طبية مسجلة لهذا المريض.')); ?>
        </div>
    </div>

    <div class="footer">
        <p>صدر هذا التقرير من نظام العيادة الذكية - جميع الحقوق محفوظة</p>
    </div>

    <script>
        // window.print(); // إلغاء التعليق إذا كنت تريد فتح حوار الطباعة تلقائياً
    </script>
</body>
</html>