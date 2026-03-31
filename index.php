<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI';
            background: #ff8fab; /* PINK SOLID */
            color: white;
            text-align: center;
        }

        h1 {
            margin-top: 60px;
            font-size: 36px;
        }

        h2 {
            margin-top: 10px;
            font-size: 28px;
            font-weight: bold;
            opacity: 0.9;
        }

        .container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 50px;
        }

        .card {
            width: 200px;
            height: 150px;
            background: white;
            color: #ff4d6d;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: 0.3s;
            font-weight: bold;
            font-size: 18px;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.05);
            background: #ffe5ec;
        }
    </style>
</head>
<body>

<h1>Welcome to our PBO Project</h1>
<p class="desc">
    This web application allows users to input and display personal data such as name, phone, and address.
</p>
<h2>Main Menu</h2>

<div class="container">
    <a href="index.php" class="card">Home</a>
    <a href="form.php" class="card">Form</a>
    <a href="about.php" class="card">About</a>
</div>

</body>
</html>