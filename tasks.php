<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'task.php';
$tasks = getTasks($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management - Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.3/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 p-4">

 <center>
  <div class="flex justify-between items-center w-full max-w-4xl mx-auto p-4">
    <h1 class="text-xl font-bold">Add Tasks</h1>
    <a href="logout.php" class="text-blue-500 hover:text-blue-700 transition-colors">Logout</a>
  </div>

  <form id="taskForm" class="my-6 p-4 border rounded-lg shadow-md w-full max-w-4xl mx-auto">
    <input 
      type="text" 
      id="taskInput" 
      class="p-3 border rounded-lg w-full mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500" 
      placeholder="Add a new task" 
      required
    >
    <button 
      type="button" 
      id="addTask" 
      class="bg-blue-500 text-white p-3 rounded-lg w-full hover:bg-blue-600 transition-colors"
    >
      Add Task
    </button>
  </form>

  <div class="w-full max-w-4xl mx-auto">
    <h1 class="text-xl font-bold mb-4">Your Tasks</h1>
    <ul id="taskList" class="space-y-4">
      <?php foreach ($tasks as $task): ?>
        <li class="flex justify-between items-center bg-white p-4 rounded-lg shadow-md">
          
          <div class="">
            <div class="<?= $task['is_completed'] ? 'line-through text-gray-500' : 'text-black' ?> flex-1">
            <?= htmlspecialchars($task['task']) ?>
          </div>
            <button 
              class="text-blue-500 hover:text-blue-700 transition-colors flex items-center"
              onclick="toggleCompletion(<?= $task['id'] ?>)"
            >
              <?= $task['is_completed'] ? 'Undo' : 'Complete' ?>
            </button>
            <button 
              class="text-red-500 hover:text-red-700 transition-colors flex items-center"
              onclick="deleteTask(<?= $task['id'] ?>)"
            >
              Delete
            </button>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</center>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function loadTasks() {
            $.get('get_tasks.php', function(response) {
                $('#taskList').html(response);
            });
        }

        $('#addTask').click(function() {
           
            const task = $('#taskInput').val();
             alert("clicked" + task)
            console.log(task);
            if (task) {
                $.post('add_task.php', { task: task }, function() {
                    loadTasks();
                    $('#taskInput').val('');
                });
            }
        });

        function toggleCompletion(taskId) {
            $.post('toggle_task.php', { task_id: taskId }, function() {
                loadTasks();
            });
        }

        function deleteTask(taskId) {
            $.post('delete_task.php', { task_id: taskId }, function() {
                loadTasks();
            });
        }

        loadTasks();
    </script>
</body>
</html>
