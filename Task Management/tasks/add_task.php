<?php
// tasks/add_task.php
require_once '../config/auth_guard.php';
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$error = '';

// Fetch categories for dropdown
$categories = [];
$stmt = $conn->prepare("SELECT id, category_name FROM categories WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    $priority = $_POST['priority'] ?? 'Low';
    $status = $_POST['status'] ?? 'Pending';
    $due_date = $_POST['due_date'] ?? '';

    if (empty($title) || empty($due_date)) {
        $error = "Title and due date are required.";
    } else {
        $query = "INSERT INTO tasks (user_id, category_id, title, description, priority, status, due_date) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iisssss", $user_id, $category_id, $title, $description, $priority, $status, $due_date);

        if ($stmt->execute()) {
            header("Location: view_tasks.php?msg=added");
            exit();
        } else {
            $error = "Failed to add task: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task - Task Manager</title>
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
                <a href="view_tasks.php" class="nav-item">
                    <ion-icon name="list-outline"></ion-icon> My Tasks
                </a>
                <a href="calendar.php" class="nav-item">
                    <ion-icon name="calendar-outline"></ion-icon> Calendar
                </a>
                <a href="../categories/manage_categories.php" class="nav-item">
                    <ion-icon name="folder-outline"></ion-icon> Categories
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="page-header fade-in">
                <h2>Create New Task</h2>
                <a href="view_tasks.php" class="btn btn-sm"
                    style="background: rgba(255,255,255,0.1); color: var(--text-main);">
                    <ion-icon name="arrow-back-outline" style="vertical-align: middle;"></ion-icon> Back to Tasks
                </a>
            </header>

            <div class="content-card glass-panel fade-in" style="max-width: 600px;">
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="add_task.php">
                    <div class="form-group">
                        <label for="title">Task Title <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="title" name="title" required placeholder="What needs to be done?">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"
                            placeholder="Add some details..."></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select id="category_id" name="category_id">
                                <option value="">No Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="due_date">Due Date <span style="color:var(--danger)">*</span></label>
                            <input type="date" id="due_date" name="due_date" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label for="priority">Priority</label>
                            <select id="priority" name="priority">
                                <option value="Low">Low</option>
                                <option value="Medium">Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="Pending">Pending</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">Save Task</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="../assets/js/script.js"></script>
</body>

</html>