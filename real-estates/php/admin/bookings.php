<?php
require_once 'includes/header.php';

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    try {
        if ($action === 'delete') {
            $stmt = $db->prepare("DELETE FROM bookings WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Booking deleted successfully!";
        } elseif ($action === 'update_status') {
            $status = $_GET['status'];
            $stmt = $db->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            $message = "Booking status updated successfully!";
        }
    } catch(PDOException $e) {
        $error = "Error performing action: " . $e->getMessage();
    }
}

// Get all bookings
try {
    $stmt = $db->query("
        SELECT * FROM bookings 
        ORDER BY created_at DESC
    ");
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $bookings = [];
    $error = "Error fetching bookings: " . $e->getMessage();
}
?>
        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="content-card">
            <h2>Booking Management</h2>
            <p>Manage all site visit bookings from the website.</p>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Project</th>
                        <th>Visit Date</th>
                        <th>Visit Time</th>
                        <th>Visitors</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Date Booked</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $booking): ?>
                    <tr>
                        <td><?php echo $booking['id']; ?></td>
                        <td><?php echo htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['email']); ?></td>
                        <td><?php echo htmlspecialchars($booking['phone']); ?></td>
                        <td><?php echo htmlspecialchars($booking['project_interest']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($booking['visit_date'])); ?></td>
                        <td><?php echo date('g:i A', strtotime($booking['visit_time'])); ?></td>
                        <td><?php echo $booking['visitors']; ?></td>
                        <td><?php echo htmlspecialchars($booking['purpose']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $booking['status']; ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($booking['created_at'])); ?></td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <select onchange="updateStatus(<?php echo $booking['id']; ?>, this.value)" style="padding: 4px; font-size: 0.8rem;">
                                    <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <a href="bookings.php?action=delete&id=<?php echo $booking['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this booking?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($bookings)): ?>
                    <tr>
                        <td colspan="12" style="text-align: center;">No bookings found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <script>
        function updateStatus(bookingId, status) {
            if (confirm('Update booking status to ' + status + '?')) {
                window.location.href = 'bookings.php?action=update_status&id=' + bookingId + '&status=' + status;
            }
        }
        </script>
<?php require_once 'includes/footer.php'; ?>