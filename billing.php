<?php
require_once 'auth_check.php';
require_once 'config.php';

$success_msg = "";

// 1. معالجة إصدار فاتورة مالية جديدة (Create)
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['create_invoice'])) {
    $appointment_id = intval($_POST['appointment_id']);
    $total_amount = floatval($_POST['total_amount']);
    $paid_amount = floatval($_POST['paid_amount']);
    
    // تحديد حالة الدفع حسابياً آلياً لمنع الأخطاء البشرية
    $payment_status = 'unpaid';
    if ($paid_amount >= $total_amount) {
        $payment_status = 'paid';
    } elseif ($paid_amount > 0 && $paid_amount < $total_amount) {
        $payment_status = 'partially_paid';
    }

    if ($appointment_id > 0 && $total_amount > 0) {
        $stmt = $pdo->prepare("INSERT INTO billing (appointment_id, total_amount, paid_amount, payment_status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$appointment_id, $total_amount, $paid_amount, $payment_status]);
        $success_msg = "تم إصدار الفاتورة وتثبيتها ماليّاً!";
    }
}

// جلب المواعيد المكتملة والتي لم تصدر لها فاتورة مالية بعد (الربط الذكي 1:1)
$available_appointments = $pdo->query("SELECT a.id, p.name AS patient_name FROM appointments a 
                                       INNER JOIN patients p ON a.patient_id = p.id 
                                       WHERE a.status = 'completed' AND a.id NOT IN (SELECT appointment_id FROM billing)")->fetchAll();

// جلب كافة السجلات المالية والفواتير المسجلة لعرضها في جدول الحسابات لمسؤول النظام
$invoices = $pdo->query("SELECT b.*, p.name AS patient_name, a.appointment_date 
                         FROM billing b
                         INNER JOIN appointments a ON b.appointment_id = a.id
                         INNER JOIN patients p ON a.patient_id = p.id
                         ORDER BY b.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإدارة المالية والفواتير | عيادة الأسنان</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/umd/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">

</head>
<body>

    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-navbar">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <h4 class="fw-bold mb-0">نظام الإدارة المالية</h4>
                        <p class="text-muted small mb-0">تتبع الفواتير والمدفوعات والمستحقات</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2">التاريخ: <?php echo date('Y-m-d'); ?></span>
                </div>
            </header>

            <?php if(!empty($success_msg)): ?>
                <div class="alert alert-success border-0 shadow-sm mb-4"><i class="fa-solid fa-circle-check me-2"></i><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Form Column -->
                <div class="col-lg-4">
                    <div class="card-custom">
                        <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-plus-circle ms-2"></i>إصدار فاتورة جديدة</h5>
                        <form method="POST" action="billing.php">
                            <div class="mb-3">
                                <label class="form-label">الموعد المكتمل</label>
                                <select name="appointment_id" class="form-select" required>
                                    <option value="">-- اختر الموعد --</option>
                                    <?php foreach($available_appointments as $app_invoice): ?>
                                        <option value="<?php echo $app_invoice['id']; ?>">رقم <?php echo $app_invoice['id']; ?> - المريض: <?php echo htmlspecialchars($app_invoice['patient_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">المبلغ الكلي المطلوب (₪)</label>
                                <input type="number" step="0.01" name="total_amount" class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">المبلغ المدفوع حالياً (₪)</label>
                                <input type="number" step="0.01" name="paid_amount" class="form-control" placeholder="0.00" required>
                            </div>
                            <button type="submit" name="create_invoice" class="btn btn-submit w-100 mt-2">إصدار وترحيل الفاتورة</button>
                        </form>
                    </div>
                </div>

                <!-- Table Column -->
                <div class="col-lg-8">
                    <div class="card-custom">
                        <h5 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-receipt ms-2"></i>سجل الفواتير الصادرة</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>رقم الفاتورة</th>
                                        <th>المريض</th>
                                        <th>المبلغ الكلي</th>
                                        <th>المدفوع</th>
                                        <th>حالة الدفع</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($invoices as $inv): ?>
                                    <tr>
                                        <td class="text-muted">#<?php echo $inv['id']; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($inv['patient_name']); ?></td>
                                        <td class="fw-bold">₪<?php echo number_format($inv['total_amount'], 2); ?></td>
                                        <td class="text-success">₪<?php echo number_format($inv['paid_amount'], 2); ?></td>
                                        <td>
                                            <?php if($inv['payment_status'] == 'paid'): ?>
                                                <span class="status-badge bg-success-subtle text-success">مدفوعة بالكامل</span>
                                            <?php elseif($inv['payment_status'] == 'partially_paid'): ?>
                                                <span class="status-badge bg-warning-subtle text-warning">مدفوعة جزئياً</span>
                                            <?php else: ?>
                                                <span class="status-badge bg-danger-subtle text-danger">غير مدفوعة</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>