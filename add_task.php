<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo 'Unauthorized';
    exit();
}

require_once 'task.php';

// Check if the task is set via POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])) {
    $task = $_POST['task'];
    
    // Call the addTask function to insert the task into the database
    addTask($_SESSION['user_id'], $task);
    
    // Respond with a success message (optional)
    echo 'Task added successfully';
}
?>
