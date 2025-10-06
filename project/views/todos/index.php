<?php if (!isset($todos)) $todos = []; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Todo List</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f9f9f9;
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            position: relative;
        }
        .logout {
            position: absolute;
            right: 0;
            top: 20px;
            text-decoration: none;
            background: #bdc3c7;
            color: #2c3e50;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        .logout:hover {
            background: #95a5a6;
        }
        .btn {
            text-decoration: none;
            padding: 10px 20px;
            margin: 10px 5px 10px 0;
            display: inline-block;
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .btn-create {
            background-color: #27ae60;
            color: white;
        }
        .btn-create:hover {
            background-color: #219150;
        }
        .btn-edit {
            background-color: #f39c12;
            color: white;
        }
        .btn-edit:hover {
            background-color: #e67e22;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        .btn-delete:hover {
            background-color: #c0392b;
        }
        .btn-complete {
            background-color: #8e44ad;
            color: white;
        }
        .btn-complete:hover {
            background-color: #732d91;
        }
        ul.todo-list {
            list-style-type: none;
            padding: 0;
        }
        .todo-item {
            background-color: #ecf0f1;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .todo-left {
            flex: 1;
        }
        .status {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            text-transform: capitalize;
            margin-top: 5px;
            display: inline-block;
        }
        .status.pending {
            background-color: #f39c12;
            color: white;
        }
        .status.completed {
            background-color: #2ecc71;
            color: white;
        }
        @media (max-width: 600px) {
            .todo-item {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Todo List
            <a href="/logout" class="logout">Logout</a>
        </h1>
        <a href="/todos/create" class="btn btn-create">+ Create New Todo</a>
        <ul class="todo-list">
            <?php foreach ($todos as $todo): ?>
                <li class="todo-item">
                    <div class="todo-left">
                        <strong><?php echo htmlspecialchars($todo['title']); ?></strong><br>
                        <span class="status <?php echo htmlspecialchars($todo['status']); ?>">
                            <?php echo htmlspecialchars($todo['status']); ?>
                        </span>
                    </div>
                    <div>
                        <a href="/todos/complete/<?php echo $todo['id']; ?>" class="btn btn-complete">
                            <?php echo ($todo['status'] === 'completed') ? 'Mark as Pending' : 'Mark as Completed'; ?>
                        </a>
                        <a href="/todos/edit/<?php echo $todo['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="/todos/delete/<?php echo $todo['id']; ?>" class="btn btn-delete"
                           onclick="return confirm('Are you sure you want to delete this todo?')">Delete</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
