<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'auth_check.php';
require_once 'config.php';

// أ. عملية الإضافة (Create)
if (isset($_POST['add_patient'])) {
    $name = trim(strip_tags($_POST['name'] ?? ''));
    $phone = trim(strip_tags($_POST['phone'] ?? ''));
    $birth_date = $_POST['birth_date'] ?? '';
    $medical_history = trim(strip_tags($_POST['medical_history'] ?? ''));

    if (!empty($name) && !empty($phone) && !empty($birth_date)) {
        $stmt = $pdo->prepare("INSERT INTO patients (name, phone, birth_date, medical_history) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $phone, $birth_date, $medical_history]);
        header("Location: patients_action.php?success=added");
        exit();
    }
}

// ب. عملية التعديل (Update)
if (isset($_POST['update_patient'])) {
    $id = intval($_POST['id']);
    $name = trim(strip_tags($_POST['name'] ?? ''));
    $phone = trim(strip_tags($_POST['phone'] ?? ''));
    $birth_date = $_POST['birth_date'] ?? '';
    $medical_history = trim(strip_tags($_POST['medical_history'] ?? ''));

    $stmt = $pdo->prepare("UPDATE patients SET name = ?, phone = ?, birth_date = ?, medical_history = ? WHERE id = ?");
    $stmt->execute([$name, $phone, $birth_date, $medical_history, $id]);
    header("Location: patients_action.php?success=updated");
    exit();
}

// ج. عملية الحذف (Delete) - للمسؤول فقط
if (isset($_GET['delete'])) {
    checkAdminPrivilege(); // التحقق من الصلاحية (معرّفة في auth_check.php)
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: patients_action.php?success=deleted");
    exit();
}

// د. جلب البيانات من قاعدة البيانات لعرضها في الجدول بالأسفل
$stmt = $pdo->query("SELECT * FROM patients ORDER BY id DESC");
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة سجلات المرضى | العيادة الذكية</title>
    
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
                    <div class="page-title">
                        <h4 class="fw-bold mb-0">إدارة سجلات المرضى</h4>
                        <p class="text-muted small mb-0">إضافة، تعديل، واستعراض بيانات المرضى</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm d-none d-md-flex" style="max-width: 220px;">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                        <input type="text" id="patientListSearch" class="form-control border-start-0" placeholder="بحث في السجلات...">
                    </div>
                    <button class="btn btn-primary px-4 py-2 btn-add-custom" data-bs-toggle="modal" data-bs-target="#addPatientModal">
                        <i class="fa-solid fa-plus me-1"></i> إضافة مريض جديد
                    </button>
                </div>
            </header>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    <?php 
                    if($_GET['success'] == 'added') echo 'تم إضافة المريض بنجاح إلى قاعدة البيانات.';
                    if($_GET['success'] == 'updated') echo 'تم تحديث بيانات المريض بنجاح.';
                    if($_GET['success'] == 'deleted') echo 'تم حذف سجل المريض بنجاح.';
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card-custom">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="patientsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المريض</th>
                                <th>رقم الهاتف</th>
                                <th>تاريخ الميلاد</th>
                                <th>التاريخ الطبي / الملاحظات</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($patients)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">لا يوجد مرضى مسجلين حالياً في النظام.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($patients as $index => $patient): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($patient['name']); ?></td>
                                        <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($patient['birth_date']); ?></td>
                                        <td><span class="text-muted small"><?php echo htmlspecialchars($patient['medical_history'] ?: 'لا يوجد سوابق مرضية'); ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1 edit-btn" 
                                                    data-id="<?php echo $patient['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($patient['name']); ?>"
                                                    data-phone="<?php echo htmlspecialchars($patient['phone']); ?>"
                                                    data-date="<?php echo $patient['birth_date']; ?>"
                                                    data-history="<?php echo htmlspecialchars($patient['medical_history']); ?>"
                                                    data-bs-toggle="modal" data-bs-target="#editPatientModal">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <a href="print_patient.php?id=<?php echo $patient['id']; ?>" target="_blank" class="btn btn-sm btn-outline-success me-1" title="طباعة ملف المريض">
                                                <i class="fa-solid fa-print"></i>
                                            </a>
                                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                                <a href="patients_action.php?delete=<?php echo $patient['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنتِ متأكدة من حذف سجل هذا المريض نهائياً؟');" title="حذف السجل">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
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

    <!-- Modals Section -->
    <div class="modal fade" id="addPatientModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="patients_action.php" method="POST" class="modal-content modal-custom-radius">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">تسجيل مريض جديد</h5>
                    <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">اسم المريض بالكامل</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">رقم الهاتف للاتصال</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">تاريخ الميلاد</label>
                        <input type="date" name="birth_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">التاريخ الطبي أو الحساسية للأدوية</label>
                        <textarea name="medical_history" class="form-control" rows="3" placeholder="اكتبي أي ملاحظات صحية للمريض..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_patient" class="btn btn-primary btn-submit">حفظ المريض</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editPatientModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="patients_action.php" method="POST" class="modal-content modal-custom-radius">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">تعديل الملف الطبي للمريض</h5>
                    <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">الاسم الحالي</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">رقم الهاتف</label>
                        <input type="text" name="phone" id="edit_phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">تاريخ الميلاد</label>
                        <input type="date" name="birth_date" id="edit_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">التعديل على التاريخ الطبي</label>
                        <textarea name="medical_history" id="edit_history" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="update_patient" class="btn btn-primary btn-submit">تحديث البيانات</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        const editButtons = document.querySelectorAll('.edit-btn');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_id').value = this.dataset.id;
                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_phone').value = this.dataset.phone;
                document.getElementById('edit_date').value = this.dataset.date;
                document.getElementById('edit_history').value = this.dataset.history;
            });
        });

        // ميزة البحث في صفحة المرضى
        document.getElementById('patientListSearch')?.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#patientsTable tbody tr');
            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
                const phone = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
                if (name.includes(searchTerm) || phone.includes(searchTerm)) {
                    row.style.display = '';
                } else if (!row.classList.contains('text-center')) {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>