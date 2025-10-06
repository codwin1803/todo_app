<?php
// models/Todo.php

require_once __DIR__ . '/../config/database.php';

class Todo {
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM todos ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM todos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($title, $description) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO todos (title, description) VALUES (?, ?)");
        $stmt->execute([$title, $description]);
    }

    public static function update($id, $title, $description) {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE todos SET title = ?, description = ? WHERE id = ?");
        $stmt->execute([$title, $description, $id]);
    }

    public static function delete($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM todos WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function updateStatus($id, $status) {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE todos SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
}
