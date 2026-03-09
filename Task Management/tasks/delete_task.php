<?php
// tasks/delete_task.php
require_once '../config/auth_guard.php';
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $task_id = intval($_GET['id']);

    // Make sure the user owns the task before deleting
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $task_id, $user_id);

    if ($stmt->execute()) {
        header("Location: view_tasks.php?msg=deleted");
    } else {
        echo "Error deleting task.";
    }

    $stmt->close();
} else {
    header("Location: view_tasks.php");
}
exit();
?>