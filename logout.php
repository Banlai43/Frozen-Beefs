<?php
session_start();

$_SESSION = array();                // ลบ session ทั้งหมด
session_destroy();                    // ทำลาย session
header("Location: login.php");       // ส่งผู้ใช้กลับไปที่หน้า login
exit();
?>