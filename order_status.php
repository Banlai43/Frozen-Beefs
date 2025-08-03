<?php
include 'header.php'; 
$page_title = $lang['order_status_page_title']; 

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = $lang['login_required_order_status'];
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
?>
<main>
    <div class="container" style="padding-top: 40px; padding-bottom: 60px;">
        <h2 class="text-center mb-4"><?php echo $lang['order_history_title']; ?></h2>
        
        <?php if(isset($_SESSION['upload_success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['upload_success']; unset($_SESSION['upload_success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['upload_error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th><?php echo $lang['order_id_col']; ?></th>
                                <th><?php echo $lang['order_date_col']; ?></th>
                                <th class="text-end"><?php echo $lang['total_col']; ?></th>
                                <th class="text-center"><?php echo $lang['status_col']; ?></th>
                                <th><?php echo $lang['payment_proof_col']; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $connect->prepare("SELECT id, created_at, total_price, order_status, payment_method, payment_slip FROM orders WHERE user_id = ? ORDER BY created_at DESC");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                            ?>
                                <tr>
                                    <td><strong>#<?php echo $row['id']; ?></strong></td>
                                    <td><?php echo date("d/m/Y", strtotime($row['created_at'])); ?></td>
                                    <td class="text-end">฿<?php echo number_format($row['total_price'], 2); ?></td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-info text-dark">
                                            <?php
                                                $status_value_from_db = $row['order_status'];
                                                //keyแปลจากค่าในฐานข้อมูล (ตัวพิมพ์เล็ก, แทนช่องว่างด้วย underscore)
                                                $status_key = str_replace(' ', '_', strtolower($status_value_from_db));
                                                // console ที่ต้องแน่ใจว่ามีอยู่และทำงาน
                                                echo '<script>';
                                                echo 'console.log("--- Debug Status ---");';
                                                echo 'console.log("Raw DB Status: \'' . htmlspecialchars($status_value_from_db) . '\'");';
                                                echo 'console.log("Generated Key: \'order_status_' . htmlspecialchars($status_key) . '\'");';
                                                echo 'console.log("Translated Text (from $lang): \'' . (isset($lang['order_status_' . $status_key]) ? htmlspecialchars($lang['order_status_' . $status_key]) : 'KEY_NOT_FOUND_IN_LANG_ARRAY') . '\'");';
                                                echo '</script>';
                                                
                                                // แสดงข้อความแปล หากหา key ไม่เจอ ให้ใช้ค่าเดิมจากฐานข้อมูล
                                                echo $lang['order_status_' . $status_key] ?? htmlspecialchars($status_value_from_db);
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['payment_method'] === 'bank_transfer'): ?>
                                            <?php if (empty($row['payment_slip'])): ?>
                                                <form action="upload_slip.php" method="post" enctype="multipart/form-data">
                                                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                                    <div class="input-group">
                                                        <input type="file" name="slip_image" class="form-control form-control-sm" required>
                                                        <button type="submit" class="btn btn-sm btn-primary"><?php echo $lang['upload_button']; ?></button>
                                                    </div>
                                                </form>
                                            <?php else: ?>
                                                <a href="<?php echo htmlspecialchars($row['payment_slip']); ?>" target="_blank" class="btn btn-sm btn-success"><?php echo $lang['view_slip_button']; ?></a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <?php echo $lang['not_applicable_dash']; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center p-5">' . $lang['no_order_history'] . '</td></tr>';
                            }
                            $stmt->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include 'footer.php'; ?>