<?php
require_once 'auth_check.php';
require_once 'config.php';

$success_msg = "";

// 1. معالجة إضافة موعد جديد (Create)
if (isset($_POST['add_appointment'])) {
    $patient_id = intval($_POST['patient_id']);
    $doctor_id = intval($_POST['doctor_id']);
    $appointment_date = $_POST['appointment_date'];
    $notes = trim(strip_tags($_POST['notes'] ?? ''));

    if ($patient_id > 0 && $doctor_id > 0 && !empty($appointment_date)) {
        $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, status, notes) VALUES (?, ?, ?, 'pending', ?)");
        $stmt->execute([$patient_id, $doctor_id, $appointment_date, $notes]);
        $success_msg = "تم حجز الموعد بنجاح!";
    }
}

// 2. تحديث حالة الموعد (مكتمل / ملغي)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = ($_GET['action'] == 'complete') ? 'completed' : 'cancelled';
    
    $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    $success_msg = "تم تحديث حالة الموعد بنجاح!";
}

// جلب قوائم المرضى والأطباء لملء الخيارات في النموذج التفاعلي
$all_patients = $pdo->query("SELECT id, name FROM patients")->fetchAll();
$all_doctors = $pdo->query("SELECT id, name FROM doctors")->fetchAll();

// جلب المواعيد المحجوزة مدمجة بأسماء المرضى والأطباء باستخدام INNER JOIN
$query = "SELECT a.*, p.name AS patient_name, d.name AS doctor_name 
          FROM appointments a
          INNER JOIN patients p ON a.patient_id = p.id
          INNER JOIN doctors d ON a.doctor_id = d.id
          ORDER BY a.appointment_date ASC";
$appointments = $pdo->query($query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المواعيد | عيادة الأسنان</title>
    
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
                        <h4 class="fw-bold mb-0">نظام إدارة المواعيد</h4>
                        <p class="text-muted small mb-0">جدولة وتنظيم زيارات المرضى</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2">اليوم: <?php echo date('Y-m-d'); ?></span>
                </div>
            </header>

            <?php if(!empty($success_msg)): ?>
                <div class="alert alert-success border-0 shadow-sm mb-4"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Form Column -->
                <div class="col-lg-4">
                    <div class="card-custom">
                        <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-plus-circle ms-2"></i>حجز موعد جديد</h5>
                        <form method="POST" action="appointments.php">
                            <div class="mb-3">
                                <label class="form-label">المريض</label>
                                <select name="patient_id" class="form-select" required>
                                    <option value="">-- اختر المريض --</option>
                                    <?php foreach($all_patients as $pat): ?>
                                        <option value="<?php echo $pat['id']; ?>"><?php echo htmlspecialchars($pat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">الطبيب المعالج</label>
                                <select name="doctor_id" class="form-select" required>
                                    <option value="">-- اختر الطبيب --</option>
                                    <?php foreach($all_doctors as $doc): ?>
                                        <option value="<?php echo $doc['id']; ?>"><?php echo htmlspecialchars($doc['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">التاريخ والوقت</label>
                                <input type="datetime-local" name="appointment_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">ملاحظات</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="أي تفاصيل طبية إضافية..."></textarea>
                            </div>
                            <button type="submit" name="add_appointment" class="btn btn-primary btn-submit w-100">تأكيد الحجز</button>
                        </form>
                    </div>
                </div>

                <!-- Table Column -->
                <div class="col-lg-8">
                    <div class="card-custom">
                        <h5 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-list-check ms-2"></i>قائمة المواعيد القادمة</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>المريض</th>
                                        <th>الطبيب</th>
                                        <th>التاريخ</th>
                                        <th>الحالة</th>
                                        <th>الإجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($appointments as $app): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($app['patient_name']); ?></td>
                                        <td>د. <?php echo htmlspecialchars($app['doctor_name']); ?></td>
                                        <td><span class="text-muted small"><?php echo date('d/m | g:i A', strtotime($app['appointment_date'])); ?></span></td>
                                        <td>
                                            <?php if($app['status'] == 'pending'): ?>
                                                <span class="status-badge bg-warning-subtle text-warning">قيد الانتظار</span>
                                            <?php elseif($app['status'] == 'completed'): ?>
                                                <span class="status-badge bg-success-subtle text-success">مكتمل</span>
                                            <?php else: ?>
                                                <span class="status-badge bg-danger-subtle text-danger">ملغي</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($app['status'] == 'pending'): ?>
                                                <div class="btn-group">
                                                    <a href="appointments.php?action=complete&id=<?php echo $app['id']; ?>" class="btn btn-sm btn-success px-2" title="إنهاء"><i class="fa-solid fa-check"></i></a>
                                                    <a href="appointments.php?action=cancel&id=<?php echo $app['id']; ?>" class="btn btn-sm btn-outline-danger px-2" title="إلغاء"><i class="fa-solid fa-xmark"></i></a>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted small">انتهى</span>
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