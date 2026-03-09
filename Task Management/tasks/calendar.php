<?php
// tasks/calendar.php
require_once '../config/auth_guard.php';
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];

// Fetch all tasks for the calendar
$tasks = [];
$stmt = $conn->prepare("SELECT id, title, due_date, status, priority FROM tasks WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $tasks[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'start' => $row['due_date'],
        'url' => 'edit_task.php?id=' . $row['id'],
        'className' => 'task-' . strtolower($row['priority']),
        'extendedProps' => [
            'status' => $row['status'],
            'priority' => $row['priority']
        ]
    ];
}
$stmt->close();

$tasks_json = json_encode($tasks);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar - Task Manager</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=1.0.1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <!-- FullCalendar CDN -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

    <style>
        :root {
            --fc-button-bg-color: var(--primary-color);
            --fc-button-border-color: var(--primary-color);
            --fc-button-hover-bg-color: var(--primary-hover);
            --fc-button-hover-border-color: var(--primary-hover);
            --fc-button-active-bg-color: var(--primary-hover);
            --fc-button-active-border-color: var(--primary-hover);
            --fc-event-bg-color: var(--primary-color);
            --fc-event-border-color: var(--primary-color);
        }

        #calendar {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .fc-toolbar-title {
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            color: var(--text-main);
        }

        .fc-event {
            cursor: pointer;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 0.85rem;
        }

        .task-high {
            background-color: #ef4444 !important;
            border-color: #ef4444 !important;
        }

        .task-medium {
            background-color: #f59e0b !important;
            border-color: #f59e0b !important;
        }

        .task-low {
            background-color: #94a3b8 !important;
            border-color: #94a3b8 !important;
        }

        .fc-daygrid-event-dot {
            border-color: white !important;
        }
    </style>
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
                <a href="calendar.php" class="nav-item active">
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
                <h2>Task Calendar</h2>
                <a href="add_task.php" class="btn btn-primary">
                    <ion-icon name="add-outline" style="vertical-align: middle;"></ion-icon> Add Task
                </a>
            </header>

            <div class="fade-in">
                <div id='calendar'></div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: <?php echo $tasks_json; ?>,
                eventClick: function (info) {
                    if (info.event.url) {
                        window.location.href = info.event.url;
                        info.jsEvent.preventDefault(); // prevents browser from following link in current tab if we handle navigation
                    }
                },
                eventMouseEnter: function (info) {
                    // Could add tooltip here
                }
            });
        calendar.render();
        });
    </script>
    <script src="../assets/js/script.js"></script>
</body>

</html>