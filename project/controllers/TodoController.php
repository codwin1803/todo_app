<?php
// controllers/TodoController.php

require_once __DIR__ . '/../models/Todo.php';

class TodoController {
    public function index() {
        $todos = Todo::getAll();
        require __DIR__ . '/../views/todos/index.php';
    }

    public function create() {
        require __DIR__ . '/../views/todos/create.php';
    }

    public function store() {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($title === '') {
            $error = "Title must not be empty!";
            require __DIR__ . '/../views/todos/create.php';
            return;
        }

        Todo::create($title, $description);
        header("Location: /todos");
        exit;
    }

    public function edit($id) {
        $todo = Todo::getById($id);
        if (!$todo) {
            http_response_code(404);
            echo "Todo not found";
            exit;
        }
        require __DIR__ . '/../views/todos/edit.php';
    }

    public function update($id) {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($title === '') {
            $error = "Title must not be empty!";
            $todo = Todo::getById($id);
            require __DIR__ . '/../views/todos/edit.php';
            return;
        }

        Todo::update($id, $title, $description);
        header("Location: /todos");
        exit;
    }

    public function delete($id) {
        Todo::delete($id);
        header("Location: /todos");
        exit;
    }

    public function complete($id) {
        $todo = Todo::getById($id);
        if (!$todo) {
            http_response_code(404);
            echo "Todo not found";
            exit;
        }
        $newStatus = ($todo['status'] === 'completed') ? 'pending' : 'completed';
        Todo::updateStatus($id, $newStatus);
        header("Location: /todos");
        exit;
    }
}
