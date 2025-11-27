<?php
require_once 'includes/functions.php';

// ทำลาย session ทั้งหมด
session_start();
session_unset();
session_destroy();

// ลบ cookie (ถ้ามี)
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// เริ่ม session ใหม่เพื่อแสดงข้อความ
session_start();
setAlert('คุณได้ออกจากระบบเรียบร้อยแล้ว', 'success');

// redirect ไปหน้า login
redirect('index.php');
?>