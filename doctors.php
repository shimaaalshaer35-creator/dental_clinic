<?php
require_once 'auth_check.php';
require_once 'config.php';

$success_msg = "";
$error_msg = "";

// 1. معالجة الإضافة (Create)
if (isset($_POST['add_doctor'])) {
    $name = trim(strip_tags($_POST['name'] ?? ''));
    $specialization = trim(strip_tags($_POST['specialization'] ?? ''));
    $phone = trim(strip_tags($_POST['phone'] ?? ''));
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);

    if (!empty($name) && !empty($specialization) && !empty($phone)) {
        $stmt = $pdo->prepare("INSERT INTO doctors (name, specialization, phone, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $specialization, $phone, $email]);
        $success_msg = "تم إضافة الطبيب بنجاح!";
    } else {
        $error_msg = "يرجى ملء جميع الحقول الأساسية بشكل صحيح.";
    }
}

// 2. معالجة الحذف (Delete)
if (isset($_GET['delete'])) {
    checkAdminPrivilege(); // حماية الحذف للمسؤول فقط
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: doctors.php?success=deleted");
    exit();
}

// 3. جلب جميع الأطباء للعرض (Read)
$doctors = $pdo->query("SELECT * FROM doctors ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الأطباء | عيادة الأسنان</title>
    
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

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-navbar">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <h4 class="fw-bold mb-0">سجلات الكادر الطبي</h4>
                        <p class="text-muted small mb-0">إدارة بيانات أطباء العيادة وتخصصاتهم</p>
                    </div>
                </div>
            </header>

            <?php if(isset($_GET['success']) || !empty($success_msg)): ?>
                <div class="alert alert-success border-0 shadow-sm mb-4"><i class="fa-solid fa-circle-check me-2"></i><?php echo $success_msg ?: 'تمت العملية بنجاح!'; ?></div>
            <?php endif; ?>
            <?php if(!empty($error_msg)): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4"><i class="fa-solid fa-triangle-exclamation me-2"></i><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Form Column -->
                <div class="col-lg-4">
                    <div class="card-custom">
                        <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-user-plus ms-2"></i>إضافة طبيب جديد</h5>
                        <form method="POST" action="doctors.php">
                            <div class="mb-3">
                                <label class="form-label">اسم الطبيب بالكامل</label>
                                <input type="text" name="name" class="form-control" placeholder="أدخل الاسم" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">التخصص الطبي</label>
                                <input type="text" name="specialization" class="form-control" placeholder="مثلاً: جراحة أسنان" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">رقم الهاتف للاتصال</label>
                                <input type="text" name="phone" class="form-control" placeholder="05xxxxxxxx" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">البريد الإلكتروني (اختياري)</label>
                                <input type="email" name="email" class="form-control" placeholder="doctor@example.com">
                            </div>
                            <button type="submit" name="add_doctor" class="btn btn-submit w-100 mt-2">حفظ بيانات الطبيب</button>
                        </form>
                    </div>
                </div>

                <!-- Table Column -->
                <div class="col-lg-8">
                    <div class="card-custom">
                        <h5 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-address-book ms-2"></i>قائمة أطباء العيادة</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>الطبيب</th>
                                        <th>التخصص</th>
                                        <th>الهاتف</th>
                                        <th>العمليات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($doctors as $doc): ?>
                                    <tr>
                                        <td class="text-muted">#<?php echo $doc['id']; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($doc['name']); ?></td>
                                        <td><span class="specialization-badge"><?php echo htmlspecialchars($doc['specialization']); ?></span></td>
                                        <td><?php echo htmlspecialchars($doc['phone']); ?></td>
                                        <td>
                                            <?php if($_SESSION['role'] === 'admin'): ?>
                                                <a href="doctors.php?delete=<?php echo $doc['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف سجل الطبيب؟')">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary small">للمسؤول فقط</span>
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