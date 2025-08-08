<?php

namespace Models;

require_once "config\database.php";

class Task
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($title, $description, $status, $priority, $due_date)
    {
        $sql = "INSERT INTO tasks (title, description, status, priority, due_date) VALUES (:title, :description, :status, :priority, :due-date)";
        $stmt = $this->conn->prepare($sql);
        $stmt = bindParam(':title', $title);
        $stmt = bindParam(':description', $description);
        $stmt = bindParam(':status', $status);
        $stmt = bindParam(':priority', $priority);
        $stmt = bindParam(':due_date', $due_date);
        return $stmt->execute();
    }

    public function read()
    {
        $sql = "SELECT * FROM tasks";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update($id, $title, $description, $status, $priority, $due_date)
    {
        $sql = "UPDATE tasks SET title = :title, description = :description, status = :status, priority = :priority, due_date = :due_date WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt = bindParam(':title', $title);
        $stmt = bindParam(':description', $description);
        $stmt = bindParam(':status', $status);
        $stmt = bindParam(':priority', $priority);
        $stmt = bindParam(':due_date', $due_date);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM tasks WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

}