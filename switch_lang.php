<?php
session_start();

if (isset($_GET['lang'])) {
    $lang = $_GET['lang'];

    if ($lang == 'en' || $lang == 'th') {           // ตรวจสอบว่าเป็นภาษาที่รองรับหรือไม่
        $_SESSION['lang'] = $lang;
    }
}
$previous_page = $_SERVER['HTTP_REFERER'] ?? 'index.php';       // ส่งผู้ใช้กลับไปยังหน้าเดิมที่พวกเขาอยู่
header('Location: ' . $previous_page);
exit();
?>