<?php
session_start();
require_once 'config.php';

// حماية الصفحة: إذا لم يكن المستخدم مسجلاً دخوله، يتم طرده فوراً لصفحة تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// جلب بيانات الجلسة الحالية
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// جلب إحصائيات حقيقية من قاعدة البيانات
$patient_count = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$appointments_today = $pdo->query("SELECT COUNT(*) FROM appointments WHERE DATE(appointment_date) = CURDATE()")->fetchColumn();
$waiting_count = $pdo->query("SELECT COUNT(*) FROM appointments WHERE DATE(appointment_date) = CURDATE() AND status = 'pending'")->fetchColumn();

// جلب إيرادات الشهر الحالي الحقيقية من جدول الفواتير
$monthly_revenue = $pdo->query("SELECT SUM(paid_amount) FROM billing WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())")->fetchColumn() ?: 0;


// جلب المواعيد الحقيقية لليوم لعرضها في الجدول (غرفة الانتظار)
$query = "SELECT a.*, p.name AS patient_name, d.name AS doctor_name 
          FROM appointments a
          INNER JOIN patients p ON a.patient_id = p.id
          INNER JOIN doctors d ON a.doctor_id = d.id
          WHERE DATE(a.appointment_date) = CURDATE()
          ORDER BY a.appointment_date ASC";
$dashboard_appointments = $pdo->query($query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | عيادة الأسنان الذكية</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/umd/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="dashboard-wrapper">
        
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            
            <header class="top-navbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light d-lg-none" id="sidebarToggle">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="page-title">
                        <h4 class="fw-bold mb-1">لوحة الإدارة والمتابعة</h4>
                        <p class="text-muted small mb-0">نسعد بوجودك؛ نتمنى لك يوماً مليئاً بالنشاط والنجاح في خدمة مرضاك.</p>
                    </div>
                </div>
                <div class="user-profile">
                    <div class="text-end d-none d-sm-block">
                        <h6 class="fw-bold mb-0">
                            <?php echo htmlspecialchars($username); ?> <span class="text-muted fw-normal small" style="font-size: 11.5px;">(رتبة <?php echo htmlspecialchars($role); ?>)</span>
                        </h6>
                    </div>
                    <div class="avatar-circle">
                        <?php echo strtoupper(substr($username, 0, 1)); ?>
                    </div>
                </div>
            </header>

            <div class="row g-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <a href="patients_action.php" class="text-decoration-none">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: rgba(0, 180, 216, 0.1); color: #00b4d8;">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <span class="text-muted small fw-bold">إجمالي المرضى</span>
                            <h3 class="fw-bold mt-1 mb-0"><?php echo number_format($patient_count); ?></h3>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(42, 82, 152, 0.1); color: #2a5298;">
                            <i class="fa-solid fa-calendar-day"></i>
                        </div>
                        <span class="text-muted small fw-bold">مواعيد اليوم</span>
                        <h3 class="fw-bold mt-1 mb-0"><?php echo $appointments_today; ?> مريض</h3>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <span class="text-muted small fw-bold">حالات بانتظار الدخول</span>
                        <h3 class="fw-bold mt-1 mb-0"><?php echo $waiting_count; ?> حالة</h3>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(241, 196, 15, 0.1); color: #f1c40f;">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                        </div>
                        <span class="text-muted small fw-bold">إيرادات الشهر الحالي</span>
                            <h3 class="fw-bold mt-1 mb-0">₪<?php echo number_format($monthly_revenue, 0); ?></h3>
                    </div>
                </div>
            </div>

            <div class="custom-table-card">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold mb-1">جدول المواعيد القادمة فوراً</h5>
                        <p class="text-muted small mb-0">استعراض مباشر للمرضى المتواجدين في غرفة الانتظار الآن</p>
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="input-group input-group-sm" style="width: 220px;">
                            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                            <input type="text" id="patientSearch" class="form-control border-start-0" placeholder="بحث سريع...">
                        </div>
                        <a href="appointments.php" class="btn btn-sm btn-primary px-4 py-2 shadow-sm">
                            <i class="fa-solid fa-plus me-1"></i> حجز موعد جديد
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dashboardAppointments">
                        <thead>
                            <tr>
                                <th>اسم المريض</th>
                                <th>نوع الإجراء الطبي</th>
                                <th>الطبيب المعالج</th>
                                <th>وقت الحضور</th>
                                <th>الحالة في العيادة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dashboard_appointments)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">لا توجد مواعيد مسجلة لهذا اليوم حتى الآن.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dashboard_appointments as $app): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($app['patient_name']); ?></td>
                                        <td><?php echo htmlspecialchars($app['notes'] ?: 'زيارة عامة'); ?></td>
                                        <td>د. <?php echo htmlspecialchars($app['doctor_name']); ?></td>
                                        <td><?php echo date('g:i A', strtotime($app['appointment_date'])); ?></td>
                                        <td>
                                            <?php if ($app['status'] == 'completed'): ?>
                                                <span class="badge-status bg-success-subtle text-success">تم الانتهاء</span>
                                            <?php elseif ($app['status'] == 'pending'): ?>
                                                <span class="badge-status bg-warning-subtle text-warning">في الانتظار</span>
                                            <?php else: ?>
                                                <span class="badge-status bg-danger-subtle text-danger">ملغي</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ميزة البحث السريع في جدول المواعيد
        document.getElementById('patientSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#dashboardAppointments tbody tr');

            tableRows.forEach(row => {
                const nameCell = row.querySelector('td:first-child');
                if (nameCell && !nameCell.classList.contains('text-center')) {
                    const patientName = nameCell.textContent.toLowerCase();
                    row.style.display = patientName.includes(searchTerm) ? '' : 'none';
                }
            });
        });
    </script>
</body>
</html>