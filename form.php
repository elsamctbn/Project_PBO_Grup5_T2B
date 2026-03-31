<?php
require_once 'controllers/UserController.php';

$controller = new UserController();
$controller->handleRequest();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form</title>
    <style>
        body {
            font-family: 'Segoe UI';
            background: #ff8fab;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0; /* penting biar center bener */
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            color: #ff4d6d;
            margin: auto; /* tambahan biar fix center */
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box; /* biar ga melebar ke kanan */
        }

        .button-group {
            display: flex;
            gap: 10px;
        }

        .button-group button {
            flex: 1;
            padding: 10px;
            background: #ff4d6d;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .error { color: red; }
        .result { margin-top: 15px; }
        a { color: #ff4d6d; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>User Form</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <textarea name="address" placeholder="Address" required></textarea>

        <div class="button-group">
            <button type="submit">Submit</button>
            <button type="reset">Reset</button>
        </div>
    </form>

    <?php if ($controller->error): ?>
        <p class="error"><?= $controller->error ?></p>
    <?php endif; ?>

    <?php if ($controller->user): ?>
        <div class="result">
            <h3>Input Result</h3>
            <p><b>Name:</b> <?= $controller->user->name ?></p>
            <p><b>Phone:</b> <?= $controller->user->phone ?></p>
            <p><b>Address:</b> <?= $controller->user->address ?></p>
        </div>
    <?php endif; ?>

    <br>
    <a href="index.php">← Back to Home</a>
</div>

</body>
</html>