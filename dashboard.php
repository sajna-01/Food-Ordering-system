
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$adminName = $_SESSION["admin_username"] ?? "admin";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Foodie | Admin Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FADADD;
            color: #39313a;
            min-height: 100vh;
        }

        .navbar {
            background: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 18px rgba(100, 50, 70, 0.07);
        }

        .logo {
            color: #d94f7d;
            font-size: 27px;
            font-weight: 700;
        }

        .logo span {
            color: #39313a;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            background: #f9d5e1;
            color: #c63f70;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 600;
        }

        .logout-btn {
            background: #d94f7d;
            color: white;
            padding: 10px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: #bd3765;
        }

        .container {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 25px;
        }

        .welcome {
            background: linear-gradient(120deg, #e66b94, #f3a7c0);
            color: white;
            padding: 38px;
            border-radius: 20px;
            margin-bottom: 35px;
            box-shadow: 0 10px 25px rgba(217, 79, 125, 0.16);
        }

        .welcome h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
            opacity: 0.95;
        }

        .section-title {
            font-size: 22px;
            margin-bottom: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border: 1px solid #f6e2e9;
            border-radius: 17px;
            padding: 27px 23px;
            box-shadow: 0 5px 20px rgba(100, 50, 70, 0.045);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(100, 50, 70, 0.09);
        }

        .card-icon {
            width: 52px;
            height: 52px;
            background: #fff0f5;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .card h3 {
            font-size: 18px;
            margin-bottom: 9px;
        }

        .card p {
            font-size: 13px;
            line-height: 1.7;
            color: #837780;
            min-height: 44px;
            margin-bottom: 22px;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 9px;
            background: #d94f7d;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn:hover {
            background: #bd3765;
        }

        .btn-light {
            background: #fff0f5;
            color: #c63f70;
        }

        .btn-light:hover {
            background: #f9d5e1;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .footer {
            text-align: center;
            padding: 25px;
            margin-top: 45px;
            color: #9b8c95;
            font-size: 12px;
        }

        @media (max-width: 800px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .welcome h1 {
                font-size: 25px;
            }
        }

        @media (max-width: 520px) {
            .navbar {
                padding: 15px 5%;
            }

            .logo {
                font-size: 22px;
            }

            .admin-info {
                font-size: 12px;
                gap: 7px;
            }

            .avatar {
                width: 35px;
                height: 35px;
            }

            .logout-btn {
                padding: 8px 10px;
                font-size: 11px;
            }

            .container {
                margin: 25px auto;
                padding: 0 16px;
            }

            .welcome {
                padding: 26px 21px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">Foodie<span>.</span></div>

        <div class="admin-info">
            <div class="avatar">A</div>

            <div>
                <strong><?= htmlspecialchars($adminName) ?></strong>
                <div style="color:#9b8c95;font-size:12px;">Administrator</div>
            </div>

            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <main class="container">

        <section class="welcome">
            <h1>Welcome, <?= htmlspecialchars($adminName) ?>! 👋</h1>
            <p>Manage your food menu and customer orders from one place.</p>
        </section>

        <h2 class="section-title">Dashboard Overview</h2>

        <section class="cards">

            <!-- Manage Food -->
            <div class="card">
                <div class="card-icon">🍕</div>
                <h3>Manage Food</h3>
                <p>Add new food items, update food details and remove unavailable items.</p>

                <div class="card-actions">
                    <a class="btn" href="add_food.php">+ Add Food</a>
                    <a class="btn btn-light" href="manage_food.php">Manage Food</a>
                </div>
            </div>

            <!-- Manage Orders -->
            <div class="card">
                <div class="card-icon">📦</div>
                <h3>Manage Orders</h3>
                <p>View customer orders and check the details of placed orders.</p>

                <a class="btn" href="orders.php">View Orders →</a>
            </div>

            <!-- Manage Categories -->
            <div class="card">
                <div class="card-icon">📂</div>
                <h3>Manage Categories</h3>
                <p>Add new categories, edit category names and manage food categories.</p>

                <a class="btn" href="manage_categories.php">Manage Categories →</a>
            </div>

            <!-- Manage Users -->
            <div class="card">
                <div class="card-icon">👥</div>
                <h3>Manage Users</h3>
                <p>View registered customers and search their details.</p>

                <a class="btn" href="manage_users.php">Manage Users →</a>
            </div>

        </section>

    </main>

    <footer class="footer">
        © 2026 Foodie Admin Panel. All Rights Reserved.
    </footer>

</body>
</html>
