<?php
// tasks/view_tasks.php
require_once '../config/auth_guard.php';
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') {
        $message = "Task deleted successfully.";
        $message_type = "success";
    }
    if ($_GET['msg'] === 'added') {
        $message = "Task added successfully.";
        $message_type = "success";
    }
    if ($_GET['msg'] === 'updated') {
        $message = "Task updated successfully.";
        $message_type = "success";
    }
}

// Handle Status Toggle (Mark Complete)
if (isset($_GET['complete_id'])) {
    $complete_id = intval($_GET['complete_id']);
    $stmt = $conn->prepare("UPDATE tasks SET status = 'Completed' WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $complete_id, $user_id);
    if ($stmt->execute()) {
        $message = "Task marked as completed!";
        $message_type = "success";
    }
    $stmt->close();
}

// Search and Filter logic
$search = $_GET['search'] ?? '';
$filter_status = $_GET['status'] ?? '';
$filter_priority = $_GET['priority'] ?? '';

$query = "SELECT t.*, c.category_name FROM tasks t LEFT JOIN categories c ON t.category_id = c.id WHERE t.user_id = ?";
$types = "i";
$params = [$user_id];

if (!empty($search)) {
    $query .= " AND t.title LIKE ?";
    $types .= "s";
    $params[] = "%$search%";
}
if (!empty($filter_status)) {
    $query .= " AND t.status = ?";
    $types .= "s";
    $params[] = $filter_status;
}
if (!empty($filter_priority)) {
    $query .= " AND t.priority = ?";
    $types .= "s";
    $params[] = $filter_priority;
}

$query .= " ORDER BY CASE WHEN t.status = 'Completed' THEN 1 ELSE 0 END, t.due_date ASC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    // Dynamically bind parameters
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - Task Manager</title>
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
                <a href="view_tasks.php" class="nav-item active">
                    <ion-icon name="list-outline"></ion-icon> My Tasks
                </a>
                <a href="calendar.php" class="nav-item">
                    <ion-icon name="calendar-outline"></ion-icon> Calendar
                </a>
                <a href="../categories/manage_categories.php" class="nav-item">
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
                <h2>My Tasks</h2>
                <a href="add_task.php" class="btn btn-primary">
                    <ion-icon name="add-outline" style="vertical-align: middle;"></ion-icon> Add Task
                </a>
            </header>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?> fade-in">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Filters & Search -->
            <div class="content-card glass-panel fade-in" style="margin-bottom: 2rem; padding: 1.5rem;">
                <form method="GET" action="view_tasks.php"
                    style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 200px;">
                        <label for="search"
                            style="display:block; margin-bottom:0.5rem; color:var(--text-muted); font-size:0.9rem;">Search
                            Title</label>
                        <input type="text" id="search" name="search" placeholder="Search tasks..."
                            value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div style="width: 150px;">
                        <label for="status"
                            style="display:block; margin-bottom:0.5rem; color:var(--text-muted); font-size:0.9rem;">Status</label>
                        <select id="status" name="status">
                            <option value="">All</option>
                            <option value="Pending" <?php if ($filter_status == 'Pending')
                                echo 'selected'; ?>>Pending
                            </option>
                            <option value="In Progress" <?php if ($filter_status == 'In Progress')
                                echo 'selected'; ?>>In
                                Progress</option>
                            <option value="Completed" <?php if ($filter_status == 'Completed')
                                echo 'selected'; ?>>
                                Completed</option>
                        </select>
                    </div>
                    <div style="width: 150px;">
                        <label for="priority"
                            style="display:block; margin-bottom:0.5rem; color:var(--text-muted); font-size:0.9rem;">Priority</label>
                        <select id="priority" name="priority">
                            <option value="">All</option>
                            <option value="Low" <?php if ($filter_priority == 'Low')
                                echo 'selected'; ?>>Low</option>
                            <option value="Medium" <?php if ($filter_priority == 'Medium')
                                echo 'selected'; ?>>Medium
                            </option>
                            <option value="High" <?php if ($filter_priority == 'High')
                                echo 'selected'; ?>>High</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary" style="height: 46px;">Filter</button>
                        <a href="view_tasks.php" class="btn btn-sm"
                            style="background:rgba(0,0,0,0.05); color:var(--text-main); margin-left: 0.5rem; height: 46px; line-height: 28px;">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Task List -->
            <div class="content-card glass-panel fade-in">
                <?php if (empty($tasks)): ?>
                    <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
                        <ion-icon name="document-text-outline"
                            style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></ion-icon>
                        <p>No tasks found. Try adjusting your filters or create a new task!</p>
                    </div>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Category</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $task):
                                    $is_completed = ($task['status'] === 'Completed');
                                    $is_overdue = (!$is_completed && $task['due_date'] < date('Y-m-d'));
                                    ?>
                                    <tr style="<?php echo $is_completed ? 'opacity: 0.6;' : ''; ?>">
                                        <td>
                                            <strong
                                                style="<?php echo $is_completed ? 'text-decoration: line-through;' : ''; ?>">
                                                <?php echo htmlspecialchars($task['title']); ?>
                                            </strong>
                                            <?php if (!empty($task['description'])): ?>
                                                <p
                                                    style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.25rem; max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                    <?php echo htmlspecialchars($task['description']); ?>
                                                </p>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($task['category_name']): ?>
                                                <span class="badge"
                                                    style="background: rgba(0,0,0,0.03); border: 1px solid var(--border-color);">
                                                    <?php echo htmlspecialchars($task['category_name']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($task['priority']); ?>">
                                                <?php echo $task['priority']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $s_class = ($task['status'] == 'In Progress') ? 'progress' : strtolower($task['status']);
                                            ?>
                                            <span class="badge badge-<?php echo $s_class; ?>">
                                                <?php echo $task['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                style="<?php echo $is_overdue ? 'color: var(--danger); font-weight: 600;' : ''; ?>">
                                                <?php echo date('M d, Y', strtotime($task['due_date'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-links">
                                                <?php if (!$is_completed): ?>
                                                    <a href="view_tasks.php?complete_id=<?php echo $task['id']; ?>"
                                                        class="action-edit" title="Mark Complete" style="color: var(--success);"
                                                        onclick="return confirm('Mark task as completed?');">
                                                        <ion-icon name="checkmark-circle-outline"
                                                            style="font-size: 1.2rem;"></ion-icon>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="edit_task.php?id=<?php echo $task['id']; ?>" class="action-edit"
                                                    title="Edit Task">
                                                    <ion-icon name="create-outline" style="font-size: 1.2rem;"></ion-icon>
                                                </a>
                                                <a href="delete_task.php?id=<?php echo $task['id']; ?>" class="action-delete"
                                                    title="Delete Task">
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
        </main>
    </div>
    <script src="../assets/js/script.js"></script>
</body>

</html>