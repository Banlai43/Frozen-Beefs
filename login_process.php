<?php
session_start();
require_once 'connect.php';
// ตรวจสอบการส่งข้อมูล
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
// ตรวจสอบว่ากรอกข้อมูลครบหรือไม่
    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "กรุณากรอกอีเมลและรหัสผ่าน";
        header("Location: login.php");
        exit();
    }
    // ค้นหาผู้ใช้จากอีเมล (prepared เพื่อความปลอดภัย)
    $stmt = $connect->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {         // ตรวจสอบรหัสผ่านที่ถูก hash ไว้
            $_SESSION['user_id'] = $user['id'];                         // เมื่อรหัสผ่านถูกต้อง ให้บันทึกข้อมูลลง Session ทันที
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; 
        
            if ($user['role'] === 'admin') {                        // ตรวจสอบว่าเป็น 'admin' หรือ 'user'
                header("Location: admin_dashboard.php");            // admin ส่งไปหน้า admin dashboard
            } else {
                header("Location: dashboard.php");                   // user ส่งไปหน้า dashboard ลูกค้า
            }
            exit(); 

        } else {
            $_SESSION['error_message'] = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";    // รหัสผ่านไม่ถูกต้อง
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error_message'] = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";        // ไม่พบอีเมลในระบบ
        header("Location: login.php");
        exit();
    }
    $stmt->close();
    $connect->close();
} else {
    header("Location: index.php");
    exit();
}
?>