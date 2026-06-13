<?php
require_once 'auth_check.php';
require_once 'config.php';

header('Content-Type: application/json');

try {
    // جلب المواعيد التي ستبدأ خلال الـ 30 دقيقة القادمة ولم تكتمل بعد
    $stmt = $pdo->prepare("
        SELECT a.id, p.name as patient_name, a.appointment_date 
        FROM appointments a 
        INNER JOIN patients p ON a.patient_id = p.id 
        WHERE a.status = 'pending' 
        AND a.appointment_date >= NOW() 
        AND a.appointment_date <= DATE_ADD(NOW(), INTERVAL 30 MINUTE)
    ");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}