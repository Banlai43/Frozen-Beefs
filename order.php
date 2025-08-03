<?php
include 'header.php'; 
//ตรวจสอบการล็อกอินและตะกร้าสินค้า
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = $lang['login_required_order'];
    echo '<script>window.location.href="login.php";</script>';
    exit();
}
if (empty($_SESSION['cart'])) {
    echo '<script>window.location.href="products.php";</script>';
    exit();
}
$page_title = $lang['order_page_title']; 

//ดึงข้อมูลสินค้าจาก DB 
$cart_items = $_SESSION['cart'];
$product_ids = array_keys($cart_items);
$total_price = 0;
$products_in_cart = [];

if (!empty($product_ids)) {
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $types = str_repeat('i', count($product_ids));
    $stmt = $connect->prepare("SELECT id, name, price, image_url FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products_in_cart[$row['id']] = $row;
    }
    $stmt->close();
}
?>

<div class="order-form-section">
    <div class="container">
        <h2><?php echo $lang['cart_and_confirm_order_title']; ?></h2>

        <div class="cart-summary">
            <div id="cartItems">
                <?php foreach ($cart_items as $product_id => $quantity):
                    if (isset($products_in_cart[$product_id])):
                        $product = $products_in_cart[$product_id];
                        $subtotal = $product['price'] * $quantity;
                        $total_price += $subtotal;
                ?>
                        <div class="cart-item-editable">
                            <div class="cart-item-details">
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="cart-item-img">
                                <p>
                                    <?php echo htmlspecialchars($product['name']); ?><br>
                                    <span class="cart-item-price">฿<?php echo number_format($product['price'], 2); ?>/<?php echo $lang['per_kg_short']; ?></span>
                                </p>
                            </div>
                            <div class="cart-item-actions">
                                <form action="cart_actions.php" method="POST" class="update-form">
                                    <input type="hidden" name="cart_action" value="update"> <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                    <input type="number" name="quantity" value="<?php echo $quantity; ?>" min="0" class="quantity-input-cart">
                                    <button type="submit" class="btn-update"><?php echo $lang['update_button']; ?></button>
                                </form>
                                <form action="cart_actions.php" method="POST">
                                    <input type="hidden" name="cart_action" value="remove"> <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                    <button type="submit" class="btn-remove"><?php echo $lang['delete_button']; ?></button>
                                </form>
                            </div>
                        </div>
                <?php
                    endif;
                endforeach;
                ?>
            </div>

            <p class="cart-total"><?php echo $lang['total_all']; ?>: <span>฿<?php echo number_format($total_price, 2); ?></span></p>

            <form id="orderForm" action="submit_order.php" method="POST">
            <h3><?php echo $lang['customer_delivery_info_title']; ?></h3>
            <div class="form-group">
                <label for="customerName"><?php echo $lang['customer_name_label']; ?>:</label>
                <input type="text" id="customerName" name="customerName" required>
            </div>
            <div class="form-group">
                <label for="phoneNumber"><?php echo $lang['phone_number_label']; ?>:</label> <input type="tel" id="phoneNumber" name="phoneNumber" required>
            </div>
            <div class="form-group">
                <label for="email"><?php echo $lang['email_notification_label']; ?>:</label> <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="deliveryAddress"><?php echo $lang['delivery_address_label']; ?>:</label> <textarea id="deliveryAddress" name="deliveryAddress" rows="4" required></textarea>
            </div>
            <button type="submit"><?php echo $lang['confirm_order_button']; ?></button>
        </form>
            </form>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>