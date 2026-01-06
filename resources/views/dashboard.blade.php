<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        /* Top Navigation Bar */
        .navbar {
            background-color: #333;
            overflow: hidden;
            padding: 15px 20px;
            color: white;
            display: flex;
            justify-content: space-between; /* Pushes content to edges */
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
            font-size: 20px;
        }

        /* The Logout Button */
        .logout-btn {
            background-color: #ff4d4d;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }

        .logout-btn:hover {
            background-color: #cc0000;
        }

        /* Main Content Area */
        .content {
            padding: 50px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Welcome, {{ auth()->user()->name }}</h2>

        <a href="/logout" class="logout-btn">Logout</a>
    </div>

    <div class="content">
        <h1>Dashboard</h1>
        <p>You have successfully logged in!</p>
        <p>Your email is: <strong>{{ auth()->user()->email }}</strong></p>
    </div>

</body>
</html>