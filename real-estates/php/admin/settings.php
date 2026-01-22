<?php
require_once 'includes/header.php';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($new_password !== $confirm_password) {
        $error = "New passwords do not match!";
    } else {
        try {
            // Verify current password
            $stmt = $db->prepare("SELECT password_hash FROM admin_users WHERE id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($current_password, $user['password_hash'])) {
                // Update password
                $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE admin_users SET password_hash = ? WHERE id = ?");
                $stmt->execute([$new_password_hash, $_SESSION['admin_id']]);
                $message = "Password changed successfully!";
            } else {
                $error = "Current password is incorrect!";
            }
        } catch(PDOException $e) {
            $error = "Error changing password: " . $e->getMessage();
        }
    }
}
?>
        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="content-card">
            <h2>Settings</h2>
            
            <!-- Change Password -->
            <h3>Change Password</h3>
            <form method="POST" style="max-width: 400px;">
                <input type="hidden" name="change_password" value="1">
                
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required minlength="6">
                </div>
                
                <button type="submit" class="btn btn-primary">Change Password</button>
            </form>
            
            <!-- System Information -->
            <h3 style="margin-top: 2rem;">System Information</h3>
            <table class="table" style="max-width: 600px;">
                <tr>
                    <td><strong>PHP Version</strong></td>
                    <td><?php echo phpversion(); ?></td>
                </tr>
                <tr>
                    <td><strong>Database</strong></td>
                    <td>MySQL</td>
                </tr>
                <tr>
                    <td><strong>Server Time</strong></td>
                    <td><?php echo date('Y-m-d H:i:s'); ?></td>
                </tr>
                <tr>
                    <td><strong>Admin Role</strong></td>
                    <td><?php echo htmlspecialchars($_SESSION['admin_role']); ?></td>
                </tr>
                <tr>
                    <td><strong>Last Login</strong></td>
                    <td>
                        <?php
                        try {
                            $stmt = $db->prepare("SELECT last_login FROM admin_users WHERE id = ?");
                            $stmt->execute([$_SESSION['admin_id']]);
                            $last_login = $stmt->fetchColumn();
                            echo $last_login ? date('M j, Y g:i A', strtotime($last_login)) : 'Never';
                        } catch(PDOException $e) {
                            echo 'Unknown';
                        }
                        ?>
                    </td>
                </tr>
            </table>
        </div>
<?php require_once 'includes/footer.php'; ?>