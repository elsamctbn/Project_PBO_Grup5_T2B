<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
        }

        h1 {
            margin-bottom: 40px;
            font-size: 36px;
        }

        .container {
            display: flex;
            gap: 20px;
        }

        .card {
            width: 200px;
            height: 150px;
            background: white;
            color: #333;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.05);
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            font-size: 14px;
            text-align: center;
            padding: 0 10px;
        }
    </style>
</head>
<body>

<h1>Welcome to Our Project 🚀</h1>

<div class="container">

    <a href="home.php" class="card">
        <h3>Home</h3>
        <p>Main page of the website</p>
    </a>

    <a href="index.php" class="card">
        <h3>Form</h3>
        <p>Input your data here</p>
    </a>

    <a href="about.php" class="card">
        <h3>About</h3>
        <p>See team information</p>
    </a>

</div>

</body>
</html>