<?php
require_once 'includes/header.php';
?>
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $stats['total_contacts']; ?></h3>
                <p>Total Contacts</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['total_bookings']; ?></h3>
                <p>Total Bookings</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['total_subscribers']; ?></h3>
                <p>Newsletter Subscribers</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['total_projects']; ?></h3>
                <p>Active Projects</p>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="content-card">
            <h2>Recent Activity</h2>
            
            <div class="stats-grid" style="grid-template-columns: 1fr 1fr; margin-top: 1rem;">
                <div class="stat-card">
                    <h3><?php echo $stats['new_contacts_today']; ?></h3>
                    <p>New Contacts Today</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $stats['pending_bookings']; ?></h3>
                    <p>Pending Bookings</p>
                </div>
            </div>

            <!-- Recent Contacts -->
            <h3 style="margin-top: 2rem;">Recent Contacts</h3>
            <?php
            try {
                $stmt = $db->prepare("
                    SELECT name, email, phone, project_type, created_at 
                    FROM contacts 
                    ORDER BY created_at DESC 
                    LIMIT 5
                ");
                $stmt->execute();
                $recent_contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch(PDOException $e) {
                $recent_contacts = [];
            }
            ?>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Project</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent_contacts as $contact): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                        <td><?php echo htmlspecialchars($contact['email']); ?></td>
                        <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                        <td><?php echo htmlspecialchars($contact['project_type']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($contact['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($recent_contacts)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No recent contacts</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Bookings -->
        <div class="content-card" style="margin-top: 2rem;">
            <h3>Recent Bookings</h3>
            <?php
            try {
                $stmt = $db->prepare("
                    SELECT first_name, last_name, email, project_interest, visit_date, status 
                    FROM bookings 
                    ORDER BY created_at DESC 
                    LIMIT 5
                ");
                $stmt->execute();
                $recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch(PDOException $e) {
                $recent_bookings = [];
            }
            ?>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Project</th>
                        <th>Visit Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent_bookings as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['email']); ?></td>
                        <td><?php echo htmlspecialchars($booking['project_interest']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($booking['visit_date'])); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $booking['status']; ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($recent_bookings)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No recent bookings</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
<?php require_once 'includes/footer.php'; ?>