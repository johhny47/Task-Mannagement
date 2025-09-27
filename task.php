<?php
require_once 'db.php';

// Function to add a task
function addTask($user_id, $task) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, task, is_completed) VALUES (:user_id, :task, 0)");
    $stmt->execute(['user_id' => $user_id, 'task' => $task]);
}

// Function to get tasks for a specific user
function getTasks($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = :user_id ORDER BY created_at DESC");
    $stmt->execute(['user_id' => $user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to update the completion status of a task
function toggleTaskCompletion($task_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT is_completed FROM tasks WHERE id = :task_id");
    $stmt->execute(['task_id' => $task_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($task) {
        $new_status = $task['is_completed'] == 0 ? 1 : 0;
        $stmt = $pdo->prepare("UPDATE tasks SET is_completed = :new_status WHERE id = :task_id");
        $stmt->execute(['new_status' => $new_status, 'task_id' => $task_id]);
    }
}

// Function to delete a task
function deleteTask($task_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :task_id");
    $stmt->execute(['task_id' => $task_id]);
}

// Function to edit a task
function editTask($task_id, $new_task) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE tasks SET task = :new_task WHERE id = :task_id");
    $stmt->execute(['new_task' => $new_task, 'task_id' => $task_id]);
}
?>
