<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo 'Unauthorized';
    exit();
}

require_once 'task.php';

// Fetch the user's tasks
$tasks = getTasks($_SESSION['user_id']);

// Check if there are tasks and output them
if ($tasks) {
    foreach ($tasks as $task) {
        echo '<li class="flex items-center justify-between">';
        echo '<span class="' . ($task['is_completed'] ? 'line-through' : '') . '">' . htmlspecialchars($task['task']) . '</span>';
        echo '<button class="text-blue-500" onclick="toggleCompletion(' . $task['id'] . ')">';
        echo $task['is_completed'] ? 'Undo' : 'Complete';
        echo '</button>';
        echo '<button class="text-red-500" onclick="deleteTask(' . $task['id'] . ')">Delete</button>';
        echo '</li>';
    }
} else {
    echo '<li>No tasks available.</li>';
}
?>
