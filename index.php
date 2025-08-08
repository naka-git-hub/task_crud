<?php

    require_once __DIR__ . '\models\task.php';
    require_once __DIR__ . '\controllers\taskcontroller.php';

    $taskController = new TaskController();

    $taskController->getTasks();


?>