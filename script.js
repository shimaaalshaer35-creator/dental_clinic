/**
 * نظام إدارة عيادة الأسنان - ملف التفاعل البرمجي الخارجي
 */

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // 1. التلاشي التلقائي لرسائل التنبيه (Alerts) بعد 5 ثوانٍ
    const alertElements = document.querySelectorAll('.alert');
    
    alertElements.forEach(function (alert) {
        setTimeout(function () {
            // التحقق من أن مكتبة Bootstrap متوفرة لتنفيذ الإغلاق السلس
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                const bsAlert = new bootstrap.Alert(alert);
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => bsAlert.close(), 500); // حذف العنصر نهائياً بعد التلاشي
            }
        }, 5000); // 5000 ميلي ثانية = 5 ثوانٍ
    });

    // 2. الحماية وتأكيد الرغبة عند الضغط على زر "تسجيل الخروج"
    const logoutButton = document.querySelector('a[href="logout.php"]');
    
    if (logoutButton) {
        logoutButton.addEventListener('click', function (event) {
            // إظهار رسالة تأكيدية للمستخدم قبل تدمير الـ Session
            const confirmLogout = confirm('هل أنت متأكد من رغبتك في تسجيل الخروج من نظام العيادة؟');
            
            if (!confirmLogout) {
                // إلغاء عملية الانتقال لملف لوحة الخروج إذا اختار إلغاء الأمر
                event.preventDefault();
            }
        });
    }

    // 4. نظام إشعارات المواعيد القادمة
    let notifiedAppointments = new Set(); // لتجنب تكرار التنبيه لنفس الموعد

    function checkUpcomingAppointments() {
        fetch('get_notifications.php')
            .then(response => response.json())
            .then(appointments => {
                if (Array.isArray(appointments)) {
                    appointments.forEach(app => {
                        if (!notifiedAppointments.has(app.id)) {
                            showNotificationToast(app);
                            notifiedAppointments.add(app.id);
                        }
                    });
                }
            })
            .catch(err => console.error('Error fetching notifications:', err));
    }

    function showNotificationToast(app) {
        const toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) return;

        const time = new Date(app.appointment_date).toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' });
        const toastHTML = `
            <div class="toast show border-0 shadow-lg mb-2" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 12px;">
                <div class="toast-header bg-primary text-white" style="border-radius: 12px 12px 0 0;">
                    <i class="fa-solid fa-bell me-2"></i>
                    <strong class="me-auto">موعد قريب</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    المريض <b>${app.patient_name}</b> موعده الساعة <b>${time}</b>.
                </div>
            </div>`;
        
        toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    }

    // الفحص فور تحميل الصفحة ثم كل 60 ثانية
    checkUpcomingAppointments();
    setInterval(checkUpcomingAppointments, 60000);
});