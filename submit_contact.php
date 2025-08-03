<?php
session_start();
include 'header.php';
require('connect.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['contactName'];
    $email = $_POST['contactEmail'];
    $subject = $_POST['contactSubject'];
    $message = $_POST['contactMessage'];

    $stmt = $connect->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);        // ssss ตัวแปร 4 ตัวเป็นString

    if ($stmt->execute()) {
        $_SESSION['success_message'] = $lang['contact_success_message']; 
    } else {
        $_SESSION['error_message'] = $lang['contact_error_message'] . ": " . $stmt->error; 
    }
    $stmt->close();
    header("Location: contact.php");
    exit();

} else {
    echo $lang['direct_access_forbidden'] ?? "ไม่สามารถเข้าถึงไฟล์นี้โดยตรงได้"; 
}
?>