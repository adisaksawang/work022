<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// ตรวจสอบการล็อกอิน
if (!isLoggedIn()) {
    redirect('index.php');
}

// ดึงข้อมูลผู้ใช้
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo getRoleName($user['role']); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h1>👋 สวัสดี, <?php echo htmlspecialchars($user['full_name']); ?></h1>
                    <span class="role-badge" style="background-color: <?php echo getRoleColor($user['role']); ?>">
                        <?php echo getRoleName($user['role']); ?>
                    </span>
                </div>
                <div>
                    <a href="logout.php" class="btn-logout">ออกจากระบบ</a>
                </div>
            </div>
        </div>

        <?php 
        $alert = getAlert();
        if ($alert): 
        ?>
            <div class="alert alert-<?php echo $alert['type']; ?>">
                <?php echo $alert['message']; ?>
            </div>
        <?php endif; ?>

        <!-- User Information -->
        <div class="user-info">
            <h3>📋 ข้อมูลส่วนตัว</h3>
            
            <div class="info-row">
                <div class="info-label">ชื่อผู้ใช้:</div>
                <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">อีเมล:</div>
                <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">ชื่อ-นามสกุล:</div>
                <div class="info-value"><?php echo htmlspecialchars($user['full_name']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">สิทธิ์การใช้งาน:</div>
                <div class="info-value">
                    <span style="color: <?php echo getRoleColor($user['role']); ?>; font-weight: 600;">
                        <?php echo getRoleName($user['role']); ?>
                    </span>
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">สถานะ:</div>
                <div class="info-value">
                    <span style="color: <?php echo $user['status'] === 'active' ? '#2ecc71' : '#e74c3c'; ?>; font-weight: 600;">
                        <?php echo $user['status'] === 'active' ? '✅ ใช้งานได้' : '❌ ถูกระงับ'; ?>
                    </span>
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">สมัครสมาชิกเมื่อ:</div>
                <div class="info-value"><?php echo date('d/m/Y H:i น.', strtotime($user['created_at'])); ?></div>
            </div>
            
            <?php if ($user['last_login']): ?>
            <div class="info-row">
                <div class="info-label">เข้าสู่ระบบล่าสุด:</div>
                <div class="info-value"><?php echo date('d/m/Y H:i น.', strtotime($user['last_login'])); ?></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Role-specific Content -->
        <div class="user-info">
            <h3>🎯 เมนูสำหรับ<?php echo getRoleName($user['role']); ?></h3>
            
            <?php if (hasRole('admin')): ?>
                <div style="padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h4 style="color: #e74c3c; margin-bottom: 15px;">🔧 เมนูผู้ดูแลระบบ</h4>
                    <ul style="line-height: 2;">
                        <li>✅ จัดการผู้ใช้ทั้งหมด</li>
                        <li>✅ ตั้งค่าระบบ</li>
                        <li>✅ ดูรายงานและสถิติ</li>
                        <li>✅ จัดการสิทธิ์การใช้งาน</li>
                        <li>✅ ดูบันทึกการใช้งาน</li>
                    </ul>
                </div>
            <?php elseif (hasRole('user')): ?>
                <div style="padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h4 style="color: #3498db; margin-bottom: 15px;">👤 เมนูผู้ใช้ทั่วไป</h4>
                    <ul style="line-height: 2;">
                        <li>✅ ดูข้อมูลส่วนตัว</li>
                        <li>✅ แก้ไขโปรไฟล์</li>
                        <li>✅ เปลี่ยนรหัสผ่าน</li>
                        <li>✅ ดูประวัติการใช้งาน</li>
                    </ul>
                </div>
            <?php elseif (hasRole('customer')): ?>
                <div style="padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h4 style="color: #2ecc71; margin-bottom: 15px;">🛒 เมนูลูกค้า</h4>
                    <ul style="line-height: 2;">
                        <li>✅ ดูรายการสินค้า</li>
                        <li>✅ สั่งซื้อสินค้า</li>
                        <li>✅ ติดตามสถานะคำสั่งซื้อ</li>
                        <li>✅ ดูประวัติการสั่งซื้อ</li>
                        <li>✅ จัดการที่อยู่จัดส่ง</li>
                    </ul>
                </div>
            <?php elseif (hasRole('employee')): ?>
                <div style="padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h4 style="color: #f39c12; margin-bottom: 15px;">💼 เมนูพนักงาน</h4>
                    <ul style="line-height: 2;">
                        <li>✅ บันทึกเวลาเข้า-ออกงาน</li>
                        <li>✅ ดูตารางงาน</li>
                        <li>✅ ส่งคำขออนุมัติลา</li>
                        <li>✅ ดูสลิปเงินเดือน</li>
                        <li>✅ รายงานผลการทำงาน</li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <!-- Footer Info -->
        <div style="text-align: center; margin-top: 30px; color: white; opacity: 0.8;">
            <p>ระบบจัดการผู้ใช้แบบแยกสิทธิ์ | พัฒนาด้วย PHP & MySQL</p>
        </div>
    </div>
</body>
</html>