<?php

include_once '..\controllers\taskcontroller.php';

$taskController = new TaskController();

$tasks = $taskController->getTasks();

echo "<h1>Task list </h1>";
echo "<table><tr><th>ID</th><th>Title</th><th>Description</th><th>Status</th><th>Priority</th><th>due_date</th>";
foreach ($tasks as $task) {
    echo "<tr><td>{$task['id']}</td><td>{$task['title']}</td><td>{$task['description']}</td><td>{$task['status']}</td><td>{$task['priority']}</td><td>{$task['due_date']}</td><td><a href='update.php?id={$task['id']}'>Edit</a> | <a href='delete.php?id={$task['id']}'>Delete</a></td></tr>";
}
echo "</table>";

?>