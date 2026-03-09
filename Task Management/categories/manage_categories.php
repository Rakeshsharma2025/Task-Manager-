<?php
// categories/manage_categories.php
require_once '../config/auth_guard.php';
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Handle Create Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $category_name = trim($_POST['category_name']);
    if (!empty($category_name)) {
        $stmt = $conn->prepare("INSERT INTO categories (user_id, category_name) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $category_name);
        if ($stmt->execute()) {
            $message = "Category added successfully!";
            $message_type = "success";
        } else {
            $message = "Error adding category.";
            $message_type = "danger";
        }
        $stmt->close();
    } else {
        $message = "Category name cannot be empty.";
        $message_type = "warning";
    }
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    // Verify ownership before deleting
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    if ($stmt->execute()) {
        $message = "Category deleted successfully!";
        $message_type = "success";
    }
    $stmt->close();
}

// Fetch Categories
$categories = [];
$stmt = $conn->prepare("SELECT id, category_name, created_at FROM categories WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Task Manager</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=1.0.1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>

<body>
    <div class="app-layout">
        <!-- Sidebar -->
        <aside class="sidebar fade-in">
            <div class="sidebar-header">
                <div class="sidebar-brand">
                    <ion-icon name="checkmark-done-circle"></ion-icon>
                    Task<span>App</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="../dashboard/dashboard.php" class="nav-item">
                    <ion-icon name="grid-outline"></ion-icon> Dashboard
                </a>
                <a href="../tasks/view_tasks.php" class="nav-item">
                    <ion-icon name="list-outline"></ion-icon> My Tasks
                </a>
                <a href="../tasks/calendar.php" class="nav-item">
                    <ion-icon name="calendar-outline"></ion-icon> Calendar
                </a>
                <a href="manage_categories.php" class="nav-item active">
                    <ion-icon name="folder-outline"></ion-icon> Categories
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="../auth/logout.php" class="nav-item">
                    <ion-icon name="log-out-outline"></ion-icon> Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="page-header fade-in">
                <h2>Manage Categories</h2>
            </header>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?> fade-in">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
                <!-- Add Category Form -->
                <div class="content-card glass-panel fade-in">
                    <h3>Add New Category</h3>
                    <form method="POST" action="manage_categories.php" style="margin-top: 1.5rem;">
                        <input type="hidden" name="action" value="add">
                        <div class="form-group">
                            <label for="category_name">Category Name</label>
                            <input type="text" id="category_name" name="category_name" required
                                placeholder="e.g. Work, Personal">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Add Category</button>
                    </form>
                </div>

                <!-- Categories List -->
                <div class="content-card glass-panel fade-in">
                    <h3>Your Categories</h3>
                    <?php if (empty($categories)): ?>
                        <p style="color: var(--text-muted); margin-top: 1rem;">No categories found. Create your first one!
                        </p>
                    <?php else: ?>
                        <div class="table-container" style="margin-top: 1.5rem;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $cat): ?>
                                        <tr>
                                            <td><strong>
                                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                                </strong></td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($cat['created_at'])); ?>
                                            </td>
                                            <td>
                                                <div class="action-links">
                                                    <a href="manage_categories.php?delete=<?php echo $cat['id']; ?>"
                                                        class="action-delete" title="Delete Category"
                                                        onclick="return confirm('Are you sure you want to delete this category? Associated tasks will have their category removed.');">
                                                        <ion-icon name="trash-outline" style="font-size: 1.2rem;"></ion-icon>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    <script src="../assets/js/script.js"></script>
</body>

</html>