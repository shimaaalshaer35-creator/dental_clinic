<?php
// 1. تفعيل عرض الأخطاء البرمجية المخفية (للتطوير)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start(); // تفعيل الجلسات [cite: 27, 148]
require_once 'config.php';

// حماية: إذا كان المستخدم مسجلاً دخوله بالفعل يتم توجيهه للوحة التحكم [cite: 22, 147]
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // تصفية وتحقق من صحة المدخلات (Validation) [cite: 29, 150]
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $errors[] = "جميع الحقول مطلوبة.";
    }

    if (empty($errors)) {
        // استعلام آمن عبر Prepared Statements لمنع اختراق الـ SQL 
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            // إضافة trim للهاش لضمان عدم وجود مسافات خفية في قاعدة البيانات
            if (password_verify($password, trim($user['password']))) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header("Location: dashboard.php");
                exit();
            } else {
                $errors[] = "اسم المستخدم أو كلمة المرور غير صحيحة.";
            }
        } else {
            $errors[] = "اسم المستخدم أو كلمة المرور غير صحيحة.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | عيادة الأسنان الذكية</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/umd/bootstrap.rtl.min.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            --secondary-color: #00d2ff;
            --text-main: #2d3436;
            --text-muted: #636e72;
            --white: #ffffff;
            --bg-light: #f0f2f5;
            --shadow-soft: 0 15px 35px rgba(0, 0, 0, 0.1);
            --border-radius: 20px;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .login-wrapper {
            width: 100%;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            min-height: 620px;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-brand-side {
            flex: 1;
            position: relative;
            background: url('https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=800&q=80') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-align: center;
            padding: 40px;
        }

        .brand-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: var(--primary-gradient);
            opacity: 0.92;
        }

        .brand-content { position: relative; z-index: 1; }

        .dental-icon-circle {
            width: 110px; height: 110px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 25px; font-size: 3.5rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .brand-content h2 { font-weight: 800; margin-bottom: 20px; font-size: 2.4rem; }
        .brand-content p { font-weight: 400; line-height: 1.8; opacity: 0.95; font-size: 1.1rem; }

        .login-form-side {
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: 60px 50px; background-color: var(--white);
        }

        .form-content-box { width: 100%; max-width: 380px; }
        .welcome-text { font-weight: 800; color: #1e3c72; margin-bottom: 10px; font-size: 1.8rem; }
        .sub-text { color: var(--text-muted); font-size: 1rem; margin-bottom: 40px; }

        .input-group-custom { margin-bottom: 25px; }
        .custom-label { display: block; margin-bottom: 10px; font-weight: 700; color: var(--text-main); font-size: 0.95rem; }
        .input-with-icon { position: relative; }
        .field-icon {
            position: absolute; top: 50%; right: 18px; transform: translateY(-50%);
            color: #adb5bd; font-size: 1.2rem; transition: var(--transition);
        }

        .custom-input {
            width: 100%; padding: 15px 50px 15px 15px;
            border: 2px solid #f1f3f5; border-radius: 15px;
            background-color: #f8f9fa; outline: none; transition: var(--transition); font-size: 1rem;
        }

        .custom-input:focus {
            border-color: #1e3c72; background-color: #fff;
            box-shadow: 0 0 0 5px rgba(30, 60, 114, 0.1);
        }

        .custom-input:focus + .field-icon { color: #1e3c72; }

        .btn-submit-clinic {
            width: 100%; padding: 16px; background: var(--primary-gradient);
            border: none; border-radius: 15px; color: white;
            font-weight: 700; font-size: 1.15rem; display: flex;
            align-items: center; justify-content: center; cursor: pointer;
            transition: var(--transition); box-shadow: 0 8px 20px rgba(30, 60, 114, 0.25);
            margin-top: 15px;
        }

        .btn-submit-clinic:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(30, 60, 114, 0.35);
            filter: brightness(1.1);
        }

        .custom-error-alert {
            background-color: #fff5f5; border-right: 5px solid #ff6b6b;
            padding: 15px; border-radius: 12px; margin-bottom: 30px;
            color: #e03131; font-weight: 600;
        }

        .dental-icon-circle-sm {
            width: 60px; height: 60px; background: var(--primary-gradient);
            color: white; border-radius: 50%; display: flex;
            align-items: center; justify-content: center; margin: 0 auto; font-size: 1.5rem;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-container">
            
            <div class="login-brand-side d-none d-md-flex">
                <div class="brand-overlay"></div>
                <div class="brand-content">
                    <div class="dental-icon-circle">
                        <i class="fa-solid fa-tooth"></i>
                    </div>
                    <h2>عيادة الأسنان الذكية</h2>
                    <p>نظام إدارة العيادة المتكامل للتحكم بالمواعيد، المرضى، والسجلات الطبية بكفاءة وأمان عالي.</p>
                </div>
            </div>

            <div class="login-form-side">
                <div class="form-content-box">
                    
                    <div class="mobile-logo d-md-none text-center mb-4">
                        <div class="dental-icon-circle-sm">
                            <i class="fa-solid fa-tooth"></i>
                        </div>
                        <h3 class="fw-bold mt-2" style="color: #1e3c72;">عيادة الأسنان الذكية</h3>
                    </div>
                    
                    <div class="form-header">
                        <h3 class="welcome-text">مرحباً بك مجدداً</h3>
                        <p class="sub-text">الرجاء تسجيل الدخول للوصول إلى نظام الإدارة</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="custom-error-alert" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><i class="fa-solid fa-triangle-exclamation me-1"></i> <?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="login.php" class="custom-form">
                        
                        <div class="input-group-custom">
                            <label for="username" class="custom-label">اسم المستخدم</label>
                            <div class="input-with-icon">
                                <i class="fa-regular fa-user field-icon"></i>
                                <input type="text" name="username" id="username" class="custom-input" placeholder="أدخل اسم المستخدم" required autocomplete="off">
                            </div>
                        </div>
                        
                        <div class="input-group-custom">
                            <label for="password" class="custom-label">كلمة المرور</label>
                            <div class="input-with-icon">
                                <i class="fa-regular fa-lock field-icon"></i>
                                <input type="password" name="password" id="password" class="custom-input" placeholder="أدخل كلمة المرور" required>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit-clinic">
                            <span>تسجيل الدخول الأمن للنظام</span>
                            <i class="fa-solid fa-arrow-left ms-2 btn-icon"></i>
                        </button>
                        
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>