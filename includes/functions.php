<?php
session_start();

// ฟังก์ชันตรวจสอบการล็อกอิน
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// ฟังก์ชันตรวจสอบสิทธิ์
function hasRole($role) {
    return isLoggedIn() && $_SESSION['role'] === $role;
}

// ฟังก์ชันตรวจสอบหลายสิทธิ์
function hasAnyRole($roles) {
    if (!isLoggedIn()) return false;
    return in_array($_SESSION['role'], $roles);
}

// ฟังก์ชัน redirect
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// ฟังก์ชันทำความสะอาดข้อมูล
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// ฟังก์ชันแสดงข้อความแจ้งเตือน
function setAlert($message, $type = 'success') {
    $_SESSION['alert'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}

// ฟังก์ชันแสดงชื่อสิทธิ์เป็นภาษาไทย
function getRoleName($role) {
    $roles = [
        'admin' => 'ผู้ดูแลระบบ',
        'user' => 'ผู้ใช้ทั่วไป',
        'customer' => 'ลูกค้า',
        'employee' => 'พนักงาน'
    ];
    return $roles[$role] ?? 'ไม่ระบุ';
}

// ฟังก์ชันสร้างสีตามสิทธิ์
function getRoleColor($role) {
    $colors = [
        'admin' => '#e74c3c',
        'user' => '#3498db',
        'customer' => '#2ecc71',
        'employee' => '#f39c12'
    ];
    return $colors[$role] ?? '#95a5a6';
}
?>