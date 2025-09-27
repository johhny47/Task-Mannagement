<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo 'Unauthorized';
    exit();
}

require_once 'task.php'; 

// Check if task_id is provided
if (isset($_POST['task_id'])) {
    $task_id = $_POST['task_id'];
    
    // Call the function to toggle the task completion status
    toggleTaskCompletion($task_id);
    
    // Respond with a success message 
    echo 'Task completion toggled successfully';
} else {
    echo 'Invalid task ID';
}
?>
