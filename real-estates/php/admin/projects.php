<?php
require_once 'includes/header.php';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_project'])) {
        $name = $_POST['name'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $configuration = $_POST['configuration'];
        $area = $_POST['area'];
        $price = $_POST['price'];
        $features = $_POST['features'];
        
        try {
            $stmt = $db->prepare("
                INSERT INTO projects (name, title, description, configuration, area, price, features) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$name, $title, $description, $configuration, $area, $price, $features]);
            $message = "Project added successfully!";
        } catch(PDOException $e) {
            $error = "Error adding project: " . $e->getMessage();
        }
    }
    
    if (isset($_POST['update_project'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $configuration = $_POST['configuration'];
        $area = $_POST['area'];
        $price = $_POST['price'];
        $features = $_POST['features'];
        $status = $_POST['status'];
        
        try {
            $stmt = $db->prepare("
                UPDATE projects 
                SET name = ?, title = ?, description = ?, configuration = ?, area = ?, price = ?, features = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([$name, $title, $description, $configuration, $area, $price, $features, $status, $id]);
            $message = "Project updated successfully!";
        } catch(PDOException $e) {
            $error = "Error updating project: " . $e->getMessage();
        }
    }
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    
    try {
        if ($action === 'delete') {
            $stmt = $db->prepare("DELETE FROM projects WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Project deleted successfully!";
        }
    } catch(PDOException $e) {
        $error = "Error performing action: " . $e->getMessage();
    }
}

// Get all projects
try {
    $stmt = $db->query("SELECT * FROM projects ORDER BY id ASC");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $projects = [];
    $error = "Error fetching projects: " . $e->getMessage();
}

// Get project for editing
$edit_project = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    try {
        $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->execute([$edit_id]);
        $edit_project = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $error = "Error fetching project: " . $e->getMessage();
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
            <h2>Project Management</h2>
            <p>Manage all real estate projects.</p>
            
            <!-- Add/Edit Project Form -->
            <h3><?php echo $edit_project ? 'Edit Project' : 'Add New Project'; ?></h3>
            <form method="POST" style="max-width: 600px; margin-bottom: 2rem;">
                <?php if ($edit_project): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_project['id']; ?>">
                    <input type="hidden" name="update_project" value="1">
                <?php else: ?>
                    <input type="hidden" name="add_project" value="1">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Project Name (URL Slug)</label>
                    <input type="text" name="name" value="<?php echo $edit_project ? htmlspecialchars($edit_project['name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Project Title</label>
                    <input type="text" name="title" value="<?php echo $edit_project ? htmlspecialchars($edit_project['title']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3" required><?php echo $edit_project ? htmlspecialchars($edit_project['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Configuration</label>
                    <input type="text" name="configuration" value="<?php echo $edit_project ? htmlspecialchars($edit_project['configuration']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Area</label>
                    <input type="text" name="area" value="<?php echo $edit_project ? htmlspecialchars($edit_project['area']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Price</label>
                    <input type="text" name="price" value="<?php echo $edit_project ? htmlspecialchars($edit_project['price']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Features (comma separated)</label>
                    <textarea name="features" rows="3" required><?php echo $edit_project ? htmlspecialchars($edit_project['features']) : ''; ?></textarea>
                </div>
                
                <?php if ($edit_project): ?>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="active" <?php echo $edit_project['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $edit_project['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <?php endif; ?>
                
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_project ? 'Update Project' : 'Add Project'; ?>
                </button>
                
                <?php if ($edit_project): ?>
                    <a href="projects.php" class="btn">Cancel</a>
                <?php endif; ?>
            </form>

            <!-- Projects List -->
            <h3>Existing Projects</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Title</th>
                        <th>Configuration</th>
                        <th>Area</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($projects as $project): ?>
                    <tr>
                        <td><?php echo $project['id']; ?></td>
                        <td><?php echo htmlspecialchars($project['name']); ?></td>
                        <td><?php echo htmlspecialchars($project['title']); ?></td>
                        <td><?php echo htmlspecialchars($project['configuration']); ?></td>
                        <td><?php echo htmlspecialchars($project['area']); ?></td>
                        <td><?php echo htmlspecialchars($project['price']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $project['status']; ?>">
                                <?php echo ucfirst($project['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="projects.php?edit_id=<?php echo $project['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="projects.php?action=delete&id=<?php echo $project['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this project?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($projects)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">No projects found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
<?php require_once 'includes/footer.php'; ?>