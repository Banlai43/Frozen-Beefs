<?php
session_start();
require_once 'connect.php'; 

// ถ้ายังไม่ล็อกอิน ไปหน้า login ทันที
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
// ส่วนนี้จะทำงานเมื่อผู้ใช้ล็อกอินแล้ว 
include 'header.php'; 
$page_title = $lang['edit_profile_page_title']; 

$user_id = $_SESSION['user_id'];
$stmt = $connect->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<div class="container my-5">
    <div class="profile-card-container">
        <h2 class="text-center mb-4"><?php echo $lang['edit_profile_page_title']; ?></h2>

        <?php if(isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <form action="profile_process.php" method="POST">
            <div class="mb-3">
                <label class="form-label"><?php echo $lang['email_label']; ?></label>
                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled readonly>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label"><?php echo $lang['username_label']; ?></label>
                <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            
            <hr class="my-4">
            
            <h4 class="mb-3"><?php echo $lang['change_password_title']; ?></h4>
            <div class="mb-3">
                <label for="current_password" class="form-label"><?php echo $lang['current_password_label']; ?></label>
                <input type="password" id="current_password" name="current_password" class="form-control" placeholder="<?php echo $lang['current_password_placeholder']; ?>">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="new_password" class="form-label"><?php echo $lang['new_password_label']; ?></label>
                    <input type="password" id="new_password" name="new_password" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="confirm_new_password" class="form-label"><?php echo $lang['confirm_new_password_label']; ?></label>
                    <input type="password" id="confirm_new_password" name="confirm_new_password" class="form-control">
                </div>
            </div>
            
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg"><?php echo $lang['save_changes_button']; ?></button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>