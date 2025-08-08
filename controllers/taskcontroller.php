<?php

namespace controllers;

require_once 'models\task.php';

class TaskController
{
    public function createTask($title, $description, $status, $priority, $due_date)
    {
        $task = new Task();
        return $task->create($title, $description, $status, $priority, $due_date); 
    }

    public function getTasks()
    {
        $task = new Task();
        return $task -> read();
    }


}