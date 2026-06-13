<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<aside class="sidebar">
    <div class="sidebar-brand d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-tooth text-info"></i>
            <h5 class="mb-0 fs-5 fw-bold">عيادة الأسنان الذكية</h5>
        </div>
    </div>
    <ul class="nav flex-column mt-4">
        <li class="nav-item mb-2">
            <a href="dashboard.php" class="nav-link-custom <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-chart-pie"></i> <span>الرئيسية</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="appointments.php" class="nav-link-custom <?php echo $current_page == 'appointments.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-calendar-check"></i> <span>المواعيد</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="patients_action.php" class="nav-link-custom <?php echo $current_page == 'patients_action.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-injured"></i> <span>المرضى</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="billing.php" class="nav-link-custom <?php echo $current_page == 'billing.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-file-invoice-dollar"></i> <span>المالية</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="doctors.php" class="nav-link-custom <?php echo $current_page == 'doctors.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-doctor"></i> <span>الأطباء</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="logout.php" class="nav-link-custom text-danger mt-5">
                <i class="fa-solid fa-right-from-bracket"></i> <span>خروج</span>
            </a>
        </li>
    </ul>
</aside>

<!-- حاوية إشعارات النظام (Toasts Container) -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 start-0 p-3" style="z-index: 2000;">
</div>