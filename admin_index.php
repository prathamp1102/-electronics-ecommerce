<?php
session_start();
include("database.php");
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch sales data for the chart
$salesData = [];
$months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
foreach ($months as $monthIndex => $month) {
    $startDate = date('Y-m-d', strtotime("first day of $month"));
    $endDate = date('Y-m-d', strtotime("last day of $month"));
    $sql = "SELECT SUM(grand_total) as total_sales FROM order_mast WHERE order_date BETWEEN '$startDate' AND '$endDate'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $salesData[] = $row['total_sales'] ?? 0; // If no sales, set to 0
}

// Fetch orders data for the chart
$orderData = [];
foreach ($months as $monthIndex => $month) {
    $startDate = date('Y-m-d', strtotime("first day of $month"));
    $endDate = date('Y-m-d', strtotime("last day of $month"));
    $sql = "SELECT COUNT(*) as total_orders FROM order_mast WHERE order_date BETWEEN '$startDate' AND '$endDate'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $orderData[] = $row['total_orders'] ?? 0; // If no orders, set to 0
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f5faff;
        color: #333;
    }

    .dashboard-header {
        background: linear-gradient(90deg, #4a90e2, #0033a1);
        color: white;
        padding: 20px;
        text-align: center;
        font-size: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .dashboard-container {
        display: flex;
        flex-direction: row;
        min-height: 100vh;
        justify-content: space-between;
        padding: 40px;
    }

    .sidebar {
        width: 250px;
        background-color: #0033a1;
        color: white;
        padding: 30px 0;
        box-shadow: 4px 0 8px rgba(0, 0, 0, 0.1);
        margin-top: -40px;
        margin-left: -40px;
    }

    .sidebar-nav {
        list-style: none;
        padding: 0;
    }

    .nav-item {
        margin: 20px 0;
        text-align: center;
    }

    .nav-link {
        text-decoration: none;
        color: white;
        padding: 15px;
        display: block;
        font-size: 1rem;
        background: #4a90e2;
        border-radius: 10px;
        transition: 0.3s all;
    }

    .nav-link:hover {
        background: #0056b3;
    }

    .content {
        flex-grow: 1;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }

    .stats-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        width: 40%; /* Adjust this to control the width of the stats area */
    }

    .card {
        background: #ffffff;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        flex: 1;
    }

    .card:hover {
        transform: translateY(-10px);
    }

    .card h3 {
        margin-bottom: 10px;
        font-size: 1.5rem;
    }

    .card p {
        font-size: 1.2rem;
        color: #333;
    }

    .chart-container {
    width: 55%; /* Adjust this to control the width of the chart */
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    height: 500px; /* You can adjust this value to make the chart taller */
}

canvas {
    max-width: 100%;
    height: 100%; /* Ensures that the canvas takes the full height of the container */
}


    </style>
</head>
<body>
    <div class="dashboard-header">
        Welcome, <?php echo $_SESSION['admin_name']; ?>
    </div>
    <div class="dashboard-container">
        <div class="sidebar">
            <ul class="sidebar-nav">
                <!-- My Profile Option -->
                <li class="nav-item">
                    <a class="nav-link" href="admin_account.php">
                        <i class="fas fa-user-circle"></i> My Profile
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link" href="manage_category.php">Manage Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_product.php">Manage Products</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_order.php">Manage Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_user.php">Manage Users</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="content">
            <div class="stats-container">
                <div class="card">
                    <h3>Total Sales</h3>
                    <p>
                    <?php
                        $sql = "SELECT SUM(grand_total) FROM order_mast";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo "₹" . ($row['SUM(grand_total)'] ?? 0);
                    ?>
                    </p>
                </div>
                <div class="card">
                    <h3>Total Orders</h3>
                    <p><?php
                        $sql = "SELECT COUNT(*) FROM order_mast";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo $row['COUNT(*)'] ?? 0;
                    ?></p>
                </div>
                <div class="card">
                    <h3>Total Users</h3>
                    <p><?php
                        $sql = "SELECT COUNT(*) FROM user_mast";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo $row['COUNT(*)'] ?? 0;
                    ?></p>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        const salesData = <?php echo json_encode($salesData); ?>;
        const orderData = <?php echo json_encode($orderData); ?>;
        const labels = <?php echo json_encode($months); ?>;

        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Sales (₹)',
                        data: salesData,
                        backgroundColor: 'rgba(30, 144, 255, 0.6)',
                        borderColor: 'rgba(30, 144, 255, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Orders',
                        data: orderData,
                        backgroundColor: 'rgba(255, 99, 132, 0.6)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html> 