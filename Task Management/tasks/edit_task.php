<?php
// tasks/edit_task.php
require_once '../config/auth_guard.php';
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$error = '';
$task = null;

if (!isset($_GET['id'])) {
    header("Location: view_tasks.php");
    exit();
}

$task_id = intval($_GET['id']);

// Fetch existing task
$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $task_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $task = $result->fetch_assoc();
} else {
    // Task not found or not owned by user
    header("Location: view_tasks.php");
    exit();
}
$stmt->close();

// Fetch categories for dropdown
$categories = [];
$cat_stmt = $conn->prepare("SELECT id, category_name FROM categories WHERE user_id = ?");
$cat_stmt->bind_param("i", $user_id);
$cat_stmt->execute();
$cat_result = $cat_stmt->get_result();
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row;
}
$cat_stmt->close();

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
        $query = "UPDATE tasks SET category_id = ?, title = ?, description = ?, priority = ?, status = ?, due_date = ? WHERE id = ? AND user_id = ?";
        $update_stmt = $conn->prepare($query);
        $update_stmt->bind_param("isssssii", $category_id, $title, $description, $priority, $status, $due_date, $task_id, $user_id);

        if ($update_stmt->execute()) {
            header("Location: view_tasks.php?msg=updated");
            exit();
        } else {
            $error = "Failed to update task: " . $conn->error;
        }
        $update_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - Task Manager</title>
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
                <h2>Edit Task</h2>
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

                <form method="POST" action="edit_task.php?id=<?php echo $task['id']; ?>">
                    <div class="form-group">
                        <label for="title">Task Title <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="title" name="title" required
                            value="<?php echo htmlspecialchars($task['title']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"
                            rows="4"><?php echo htmlspecialchars($task['description']); ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select id="category_id" name="category_id">
                                <option value="">No Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php if ($task['category_id'] == $cat['id'])
                                           echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="due_date">Due Date <span style="color:var(--danger)">*</span></label>
                            <input type="date" id="due_date" name="due_date" required
                                value="<?php echo htmlspecialchars($task['due_date']); ?>">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label for="priority">Priority</label>
                            <select id="priority" name="priority">
                                <option value="Low" <?php if ($task['priority'] == 'Low')
                                    echo 'selected'; ?>>Low
                                </option>
                                <option value="Medium" <?php if ($task['priority'] == 'Medium')
                                    echo 'selected'; ?>>Medium
                                </option>
                                <option value="High" <?php if ($task['priority'] == 'High')
                                    echo 'selected'; ?>>High
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="Pending" <?php if ($task['status'] == 'Pending')
                                    echo 'selected'; ?>>
                                    Pending</option>
                                <option value="In Progress" <?php if ($task['status'] == 'In Progress')
                                    echo 'selected'; ?>>In Progress</option>
                                <option value="Completed" <?php if ($task['status'] == 'Completed')
                                    echo 'selected'; ?>>
                                    Completed</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">Update
                            Task</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="../assets/js/script.js"></script>
</body>

</html>