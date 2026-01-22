<?php
require_once 'includes/header.php';

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    try {
        if ($action === 'delete') {
            $stmt = $db->prepare("DELETE FROM contacts WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Contact deleted successfully!";
        } elseif ($action === 'update_status') {
            $status = $_GET['status'];
            $stmt = $db->prepare("UPDATE contacts SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            $message = "Contact status updated successfully!";
        }
    } catch(PDOException $e) {
        $error = "Error performing action: " . $e->getMessage();
    }
}

// Get all contacts
try {
    $stmt = $db->query("
        SELECT * FROM contacts 
        ORDER BY created_at DESC
    ");
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $contacts = [];
    $error = "Error fetching contacts: " . $e->getMessage();
}
?>
        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="content-card">
            <h2>Contact Management</h2>
            <p>Manage all contact form submissions from the website.</p>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Project Type</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($contacts as $contact): ?>
                    <tr>
                        <td><?php echo $contact['id']; ?></td>
                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                        <td><?php echo htmlspecialchars($contact['email']); ?></td>
                        <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                        <td><?php echo htmlspecialchars($contact['project_type']); ?></td>
                        <td>
                            <?php if (!empty($contact['message'])): ?>
                                <span title="<?php echo htmlspecialchars($contact['message']); ?>">
                                    <?php echo strlen($contact['message']) > 50 ? substr($contact['message'], 0, 50) . '...' : $contact['message']; ?>
                                </span>
                            <?php else: ?>
                                <em>No message</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $contact['status']; ?>">
                                <?php echo ucfirst($contact['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y g:i A', strtotime($contact['created_at'])); ?></td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <select onchange="updateStatus(<?php echo $contact['id']; ?>, this.value)" style="padding: 4px; font-size: 0.8rem;">
                                    <option value="new" <?php echo $contact['status'] == 'new' ? 'selected' : ''; ?>>New</option>
                                    <option value="contacted" <?php echo $contact['status'] == 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                    <option value="converted" <?php echo $contact['status'] == 'converted' ? 'selected' : ''; ?>>Converted</option>
                                </select>
                                <a href="contacts.php?action=delete&id=<?php echo $contact['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this contact?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($contacts)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">No contacts found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <script>
        function updateStatus(contactId, status) {
            if (confirm('Update contact status to ' + status + '?')) {
                window.location.href = 'contacts.php?action=update_status&id=' + contactId + '&status=' + status;
            }
        }
        </script>
<?php require_once 'includes/footer.php'; ?>