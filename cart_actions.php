<?php
session_start();
require_once 'connect.php'; 
require_once 'Lang/' . ($_SESSION['lang'] ?? 'th') . '.php'; 

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => $lang['unknown_error'] ?? 'เกิดข้อผิดพลาดไม่ทราบสาเหตุ',
    'cart_item_count' => 0,
    'total_price' => 0 
];

// คำนวณราคารวมทั้งหมดของตะกร้า
function calculate_cart_total($cart_session, $connect) {
    $total = 0;
    if (empty($cart_session)) {
        return 0;
    }

    $product_ids = array_keys($cart_session);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $types = str_repeat('i', count($product_ids));

    $stmt = $connect->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    $prices = [];
    while ($row = $result->fetch_assoc()) {
        $prices[$row['id']] = $row['price'];
    }
    $stmt->close();

    foreach ($cart_session as $product_id => $quantity) {
        if (isset($prices[$product_id])) {
            $total += $prices[$product_id] * $quantity;
        }
    }
    return $total;
}

// ดึงจำนวนสินค้าในตะกร้าปัจจุบัน(เพื่อส่งกลับไปอัปเดต)
$current_cart_item_count = !empty($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$response['cart_item_count'] = $current_cart_item_count;
$response['total_price'] = calculate_cart_total($_SESSION['cart'], $connect);       // คำนวณราคารวมเริ่มต้น


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_action'])) { 
    
    $action = $_POST['cart_action']; 
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

    if ($product_id > 0) {

        switch ($action) {
            case 'add':
                $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
                if ($quantity > 0) {
                    if (isset($_SESSION['cart'][$product_id])) {
                        $_SESSION['cart'][$product_id] += $quantity;
                    } else {
                        $_SESSION['cart'][$product_id] = $quantity;
                    }
                    $response['success'] = true;
                    $response['message'] = $lang['product_added_success'] ?? "เพิ่มสินค้าลงตะกร้าเรียบร้อยแล้ว"; 
                } else {
                    $response['message'] = $lang['invalid_quantity'] ?? "จำนวนสินค้าไม่ถูกต้อง";
                }
                break;

            case 'update':
                $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
                if ($quantity > 0) {
                    $_SESSION['cart'][$product_id] = $quantity;
                    $response['success'] = true;
                    $response['message'] = $lang['cart_updated_success'] ?? "อัปเดตตะกร้าสินค้าเรียบร้อยแล้ว";
                } else {
                    unset($_SESSION['cart'][$product_id]); 
                    $response['success'] = true;
                    $response['message'] = $lang['product_removed_success'] ?? "ลบสินค้าออกจากตะกร้าเรียบร้อยแล้ว";
                }
                break;

            case 'remove':
                unset($_SESSION['cart'][$product_id]);
                $response['success'] = true;
                $response['message'] = $lang['product_removed_success'] ?? "ลบสินค้าออกจากตะกร้าเรียบร้อยแล้ว";
                break;

            default:
                $response['message'] = $lang['invalid_action'] ?? "การกระทำไม่ถูกต้อง";
                break;
        }
        // อัปเดตจำนวนสินค้าในตะกร้าและราคา
        $response['cart_item_count'] = !empty($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
        $response['total_price'] = calculate_cart_total($_SESSION['cart'], $connect); // คำนวณราคารวมใหม่

    } else {
        $response['message'] = $lang['invalid_product_id'] ?? "รหัสสินค้าไม่ถูกต้อง";
    }
} else {
    $response['message'] = $lang['access_denied_post'] ?? "ไม่สามารถเข้าถึงได้โดยตรง หรือข้อมูลไม่สมบูรณ์";
}

echo json_encode($response);
exit();
?>