<!DOCTYPE html>
<html>
<head>
    <title>About</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI';
            background: linear-gradient(135deg, #ff8fab, #ff4d6d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
        }

        .card {
            background: white;
            color: #ff4d6d;
            padding: 40px;
            border-radius: 20px;
            width: 400px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        h1 {
            margin-bottom: 10px;
        }

        p {
            margin: 5px 0;
        }

        .team {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #ffd6e0;
        }

        .member {
            background: #fff0f3;
            padding: 10px;
            border-radius: 10px;
            margin: 5px 0;
            font-weight: 500;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #ff4d6d;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover {
            background: #e63950;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>About Us</h1>
    <p>This project is made for PBO assignment</p>

    <div class="team">
        <h3>Group 5 | T2B Members</h3>
        <div class="member">Elsa</div>
        <div class="member">Halimah</div>
        <div class="member">Luthfia</div>
    </div>

    <a href="index.php">← Back to Home</a>
</div>

</body>
</html>