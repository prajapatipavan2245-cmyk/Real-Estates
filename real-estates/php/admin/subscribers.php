<?php
require_once 'includes/header.php';

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    try {
        if ($action === 'delete') {
            $stmt = $db->prepare("DELETE FROM newsletter_subscribers WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Subscriber deleted successfully!";
        } elseif ($action === 'unsubscribe') {
            $stmt = $db->prepare("UPDATE newsletter_subscribers SET is_active = FALSE WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Subscriber unsubscribed successfully!";
        }
    } catch(PDOException $e) {
        $error = "Error performing action: " . $e->getMessage();
    }
}

// Get all subscribers
try {
    $stmt = $db->query("
        SELECT * FROM newsletter_subscribers 
        ORDER BY subscribed_at DESC
    ");
    $subscribers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $subscribers = [];
    $error = "Error fetching subscribers: " . $e->getMessage();
}
?>
        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="content-card">
            <h2>Newsletter Subscribers</h2>
            <p>Manage all newsletter subscribers.</p>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Name</th>
                        <th>Subscribed At</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($subscribers as $subscriber): ?>
                    <tr>
                        <td><?php echo $subscriber['id']; ?></td>
                        <td><?php echo htmlspecialchars($subscriber['email']); ?></td>
                        <td><?php echo htmlspecialchars($subscriber['name']); ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($subscriber['subscribed_at'])); ?></td>
                        <td>
                            <span class="status-badge <?php echo $subscriber['is_active'] ? 'status-confirmed' : 'status-pending'; ?>">
                                <?php echo $subscriber['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <?php if ($subscriber['is_active']): ?>
                                    <a href="subscribers.php?action=unsubscribe&id=<?php echo $subscriber['id']; ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('Unsubscribe this subscriber?')">
                                        Unsubscribe
                                    </a>
                                <?php endif; ?>
                                <a href="subscribers.php?action=delete&id=<?php echo $subscriber['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this subscriber?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($subscribers)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No subscribers found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
<?php require_once 'includes/footer.php'; ?>