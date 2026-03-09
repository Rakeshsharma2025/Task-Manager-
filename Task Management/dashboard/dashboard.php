<?php
// dashboard/dashboard.php
require_once '../config/auth_guard.php'; // Ensures session is active and user is logged in
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$user_name = explode(' ', $_SESSION['user_name'])[0]; // First name

// Fetch Statistics
$stats = [
    'total' => 0,
    'pending' => 0,
    'completed' => 0,
    'overdue' => 0
];

// Total tasks
$stmt = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($stats['total']);
$stmt->fetch();
$stmt->close();

// Pending (or In Progress) tasks
$stmt = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status IN ('Pending', 'In Progress')");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($stats['pending']);
$stmt->fetch();
$stmt->close();

// Completed tasks
$stmt = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'Completed'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($stats['completed']);
$stmt->fetch();
$stmt->close();

// Overdue tasks
$current_date = date('Y-m-d');
$stmt = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status != 'Completed' AND due_date < ?");
$stmt->bind_param("is", $user_id, $current_date);
$stmt->execute();
$stmt->bind_result($stats['overdue']);
$stmt->fetch();
$stmt->close();

// Fetch recent 5 tasks
$recent_tasks = [];
$stmt = $conn->prepare("
    SELECT t.id, t.title, t.priority, t.due_date, t.status, c.category_name 
    FROM tasks t 
    LEFT JOIN categories c ON t.category_id = c.id 
    WHERE t.user_id = ? 
    ORDER BY t.created_at DESC LIMIT 5
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $recent_tasks[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Task Manager</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=1.0.1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Ionicons for beautiful icons -->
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
                <a href="dashboard.php" class="nav-item active">
                    <ion-icon name="grid-outline"></ion-icon> Dashboard
                </a>
                <a href="../tasks/view_tasks.php" class="nav-item">
                    <ion-icon name="list-outline"></ion-icon> My Tasks
                </a>
                <a href="../tasks/calendar.php" class="nav-item">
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
                <div>
                    <h2>Hello,
                        <?php echo htmlspecialchars($user_name); ?>! 👋
                    </h2>
                    <p class="text-muted">Here is what's happening with your tasks today.</p>
                </div>
                <a href="../tasks/add_task.php" class="btn btn-primary">
                    <ion-icon name="add-outline" style="vertical-align: middle;"></ion-icon> New Task
                </a>
            </header>

            <div class="stats-grid fade-in">
                <div class="stat-card glass-panel">
                    <div class="stat-info">
                        <h3>Total Tasks</h3>
                        <div class="stat-value">
                            <?php echo $stats['total']; ?>
                        </div>
                    </div>
                    <div class="stat-icon icon-blue">
                        <ion-icon name="albums-outline"></ion-icon>
                    </div>
                </div>

                <div class="stat-card glass-panel">
                    <div class="stat-info">
                        <h3>Pending</h3>
                        <div class="stat-value">
                            <?php echo $stats['pending']; ?>
                        </div>
                    </div>
                    <div class="stat-icon icon-yellow">
                        <ion-icon name="time-outline"></ion-icon>
                    </div>
                </div>

                <div class="stat-card glass-panel">
                    <div class="stat-info">
                        <h3>Completed</h3>
                        <div class="stat-value">
                            <?php echo $stats['completed']; ?>
                        </div>
                    </div>
                    <div class="stat-icon icon-purple">
                        <ion-icon name="checkmark-circle-outline"></ion-icon>
                    </div>
                </div>

                <div class="stat-card glass-panel">
                    <div class="stat-info">
                        <h3>Overdue</h3>
                        <div class="stat-value">
                            <?php echo $stats['overdue']; ?>
                        </div>
                    </div>
                    <div class="stat-icon icon-red">
                        <ion-icon name="alert-circle-outline"></ion-icon>
                    </div>
                </div>
            </div>

            <div class="content-card glass-panel fade-in">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3>Recent Tasks</h3>
                    <a href="../tasks/view_tasks.php" class="link">View All</a>
                </div>

                <?php if (empty($recent_tasks)): ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">No tasks found. Get started by
                        creating one!</p>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Category</th>
                                    <th>Priority</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_tasks as $task): ?>
                                    <tr>
                                        <td style="font-weight: 500; font-size: 1rem;">
                                            <?php echo htmlspecialchars($task['title']); ?>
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
                                            <?php
                                            $p_class = strtolower($task['priority']);
                                            echo "<span class='badge badge-{$p_class}'>{$task['priority']}</span>";
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            $is_overdue = ($task['status'] !== 'Completed' && $task['due_date'] < $current_date);
                                            echo "<span style='" . ($is_overdue ? "color: var(--danger); font-weight: 600;" : "") . "'>";
                                            echo date('M d, Y', strtotime($task['due_date']));
                                            echo "</span>";
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            $s_class = ($task['status'] == 'In Progress') ? 'progress' : strtolower($task['status']);
                                            echo "<span class='badge badge-{$s_class}'>{$task['status']}</span>";
                                            ?>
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