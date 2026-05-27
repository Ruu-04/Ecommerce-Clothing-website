<?php
session_start();
include('db.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$active = "Analytics";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Analytics - ClothGPT Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/date-fns@2.29.3/index.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .analytics-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            transition: transform 0.3s ease;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 1rem;
        }
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .trend-up {
            color: #28a745;
        }
        .trend-down {
            color: #dc3545;
        }
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="analytics-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-chart-line"></i> Sales Analytics Dashboard</h1>
                    <p class="mb-0">Comprehensive business insights and performance metrics</p>
                    <small class="text-light"><i class="fas fa-calendar"></i> Data Range: Jan 1, 2024 - Sept 27, 2024</small>
                </div>
                <div class="col-md-6 text-end">
                    <a href="admin/dashboard/index.php" class="btn btn-light">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Key Performance Indicators -->
        <div class="row mb-4">
            <?php
            // Get KPI data - Fix date to 2024
            $current_date = '2024-09-27'; // Fixed current date
            $today = $current_date;
            $last_month = date('Y-m-d', strtotime($current_date . ' -30 days'));
            $this_year = '2024-01-01';
            $this_month_start = '2024-09-01';
            $this_week_start = date('Y-m-d', strtotime($current_date . ' -6 days'));
            
            // Total Revenue This Year
            $revenue_query = "SELECT SUM(p.amount) as total_revenue 
                             FROM payments p 
                             JOIN orders o ON p.order_id = o.id 
                             WHERE p.payment_status = 'Success' AND o.order_date >= '$this_year'";
            $revenue_result = mysqli_query($conn, $revenue_query);
            $total_revenue = mysqli_fetch_assoc($revenue_result)['total_revenue'] ?? 0;
            
            // Total Orders This Year
            $orders_query = "SELECT COUNT(*) as total_orders FROM orders WHERE order_date >= '$this_year'";
            $orders_result = mysqli_query($conn, $orders_query);
            $total_orders = mysqli_fetch_assoc($orders_result)['total_orders'] ?? 0;
            
            // Active Customers This Year
            $customers_query = "SELECT COUNT(DISTINCT user_id) as active_customers FROM orders WHERE order_date >= '$this_year'";
            $customers_result = mysqli_query($conn, $customers_query);
            $active_customers = mysqli_fetch_assoc($customers_result)['active_customers'] ?? 0;
            
            // Average Order Value
            $avg_order_value = $total_orders > 0 ? $total_revenue / $total_orders : 0;
            
            // Growth calculations (compared to previous month)
            $prev_month_start = '2024-08-01';
            $prev_month_end = '2024-08-31';
            
            $last_month_revenue_query = "SELECT SUM(p.amount) as revenue 
                                        FROM payments p 
                                        JOIN orders o ON p.order_id = o.id 
                                        WHERE p.payment_status = 'Success' 
                                        AND o.order_date >= '$prev_month_start' 
                                        AND o.order_date <= '$prev_month_end'";
            $last_month_revenue = mysqli_fetch_assoc(mysqli_query($conn, $last_month_revenue_query))['revenue'] ?? 0;
            
            $this_month_revenue_query = "SELECT SUM(p.amount) as revenue 
                                        FROM payments p 
                                        JOIN orders o ON p.order_id = o.id 
                                        WHERE p.payment_status = 'Success' 
                                        AND o.order_date >= '$this_month_start' 
                                        AND o.order_date <= '$current_date'";
            $this_month_revenue = mysqli_fetch_assoc(mysqli_query($conn, $this_month_revenue_query))['revenue'] ?? 0;
            
            $revenue_growth = $last_month_revenue > 0 ? (($this_month_revenue - $last_month_revenue) / $last_month_revenue) * 100 : 0;
            ?>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: #e3f2fd; color: #1976d2;">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <h3 class="mb-1">₹<?php echo number_format($total_revenue, 2); ?></h3>
                    <p class="text-muted mb-1">Total Revenue (2024)</p>
                    <small class="<?php echo $revenue_growth >= 0 ? 'trend-up' : 'trend-down'; ?>">
                        <i class="fas fa-arrow-<?php echo $revenue_growth >= 0 ? 'up' : 'down'; ?>"></i>
                        <?php echo abs(round($revenue_growth, 1)); ?>% vs last month
                    </small>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: #e8f5e8; color: #388e3c;">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3 class="mb-1"><?php echo number_format($total_orders); ?></h3>
                    <p class="text-muted mb-1">Total Orders</p>
                    <small class="text-success">
                        <i class="fas fa-chart-line"></i>
                        Active year performance
                    </small>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: #fff3e0; color: #f57c00;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="mb-1"><?php echo number_format($active_customers); ?></h3>
                    <p class="text-muted mb-1">Active Customers</p>
                    <small class="text-info">
                        <i class="fas fa-user-plus"></i>
                        Unique buyers this year
                    </small>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: #fce4ec; color: #c2185b;">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3 class="mb-1">₹<?php echo number_format($avg_order_value, 2); ?></h3>
                    <p class="text-muted mb-1">Avg Order Value</p>
                    <small class="text-primary">
                        <i class="fas fa-chart-bar"></i>
                        Per transaction average
                    </small>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <!-- Monthly Sales Trend -->
            <div class="col-lg-8 mb-4">
                <div class="chart-container">
                    <h4><i class="fas fa-line-chart"></i> Monthly Sales Trend (2024)</h4>
                    <canvas id="monthlySalesChart" height="100"></canvas>
                </div>
            </div>
            
            <!-- Category Performance -->
            <div class="col-lg-4 mb-4">
                <div class="chart-container">
                    <h4><i class="fas fa-pie-chart"></i> Category Performance</h4>
                    <canvas id="categoryChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Additional Charts Row -->
        <div class="row">
            <!-- Weekly Sales (Last 12 Weeks) -->
            <div class="col-lg-4 mb-4">
                <div class="chart-container">
                    <h4><i class="fas fa-calendar-week"></i> Weekly Sales (Last 12 Weeks)</h4>
                    <canvas id="weeklySalesChart" height="200"></canvas>
                </div>
            </div>
            
            <!-- Payment Methods -->
            <div class="col-lg-4 mb-4">
                <div class="chart-container">
                    <h4><i class="fas fa-credit-card"></i> Payment Methods Distribution</h4>
                    <canvas id="paymentMethodChart" height="200"></canvas>
                </div>
            </div>
            
            <!-- Yearly Comparison -->
            <div class="col-lg-4 mb-4">
                <div class="chart-container">
                    <h4><i class="fas fa-calendar-alt"></i> Yearly Performance</h4>
                    <canvas id="yearlySalesChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Daily Sales Chart Row -->
        <div class="row">
            <!-- Daily Sales (Last 30 Days) -->
            <div class="col-lg-12 mb-4">
                <div class="chart-container">
                    <h4><i class="fas fa-calendar-day"></i> Daily Sales (Last 30 Days) - Up to Sept 27, 2024</h4>
                    <canvas id="dailySalesChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Tables Row -->
        <div class="row">
            <!-- Top Products -->
            <div class="col-lg-6 mb-4">
                <div class="table-container">
                    <h4><i class="fas fa-star"></i> Top Selling Products</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Orders</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $top_products_query = "SELECT p.title, p.category, 
                                                              COUNT(o.id) as orders, 
                                                              SUM(o.price) as revenue
                                                       FROM orders o
                                                       JOIN products p ON o.product_id = p.id
                                                       WHERE o.order_date >= '2024-01-01'
                                                       GROUP BY p.id, p.title, p.category
                                                       ORDER BY revenue DESC
                                                       LIMIT 10";
                                $top_products_result = mysqli_query($conn, $top_products_query);
                                while ($row = mysqli_fetch_assoc($top_products_result)) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                                    echo "<td><span class='badge bg-primary'>" . $row['category'] . "</span></td>";
                                    echo "<td>" . $row['orders'] . "</td>";
                                    echo "<td>₹" . number_format($row['revenue'], 2) . "</td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="col-lg-6 mb-4">
                <div class="table-container">
                    <h4><i class="fas fa-clock"></i> Recent Orders</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent_orders_query = "SELECT o.id, u.username, o.price, p.payment_status, o.order_date
                                                       FROM orders o
                                                       JOIN users u ON o.user_id = u.id
                                                       LEFT JOIN payments p ON p.order_id = o.id
                                                       ORDER BY o.order_date DESC
                                                       LIMIT 10";
                                $recent_orders_result = mysqli_query($conn, $recent_orders_query);
                                while ($row = mysqli_fetch_assoc($recent_orders_result)) {
                                    $status_class = $row['payment_status'] == 'Success' ? 'bg-success' : 'bg-danger';
                                    echo "<tr>";
                                    echo "<td>#" . $row['id'] . "</td>";
                                    echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                    echo "<td>₹" . number_format($row['price'], 2) . "</td>";
                                    echo "<td><span class='badge $status_class'>" . ($row['payment_status'] ?? 'Pending') . "</span></td>";
                                    echo "<td>" . date('M d, Y', strtotime($row['order_date'])) . "</td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Fetch data for charts
        <?php
        // Monthly Sales Data
        $monthly_sales_query = "SELECT DATE_FORMAT(order_date, '%Y-%m') as month, 
                                       COUNT(*) as orders, 
                                       SUM(price) as revenue 
                                FROM orders 
                                WHERE order_date >= '2024-01-01' 
                                GROUP BY DATE_FORMAT(order_date, '%Y-%m') 
                                ORDER BY month";
        $monthly_sales_result = mysqli_query($conn, $monthly_sales_query);
        $monthly_data = [];
        while ($row = mysqli_fetch_assoc($monthly_sales_result)) {
            $monthly_data[] = $row;
        }
        
        // Category Data
        $category_query = "SELECT p.category, 
                                  COUNT(o.id) as orders, 
                                  SUM(o.price) as revenue 
                           FROM orders o 
                           JOIN products p ON o.product_id = p.id 
                           WHERE o.order_date >= '2024-01-01' 
                           GROUP BY p.category 
                           ORDER BY revenue DESC";
        $category_result = mysqli_query($conn, $category_query);
        $category_data = [];
        while ($row = mysqli_fetch_assoc($category_result)) {
            $category_data[] = $row;
        }
        
        // Payment Methods Data
        $payment_methods_query = "SELECT payment_method, 
                                         COUNT(*) as transactions, 
                                         SUM(amount) as total_amount 
                                  FROM payments 
                                  WHERE payment_date >= '2024-01-01' AND payment_status = 'Success'
                                  GROUP BY payment_method 
                                  ORDER BY total_amount DESC";
        $payment_methods_result = mysqli_query($conn, $payment_methods_query);
        $payment_data = [];
        while ($row = mysqli_fetch_assoc($payment_methods_result)) {
            $payment_data[] = $row;
        }
        
        // Daily Sales (Last 30 Days) - Show only up to current date
        $daily_sales_query = "SELECT DATE(order_date) as date, 
                                     COUNT(*) as orders, 
                                     SUM(price) as revenue 
                              FROM orders 
                              WHERE order_date >= '$last_month' 
                              AND order_date <= '$current_date'
                              GROUP BY DATE(order_date) 
                              ORDER BY date";
        $daily_sales_result = mysqli_query($conn, $daily_sales_query);
        $daily_data = [];
        while ($row = mysqli_fetch_assoc($daily_sales_result)) {
            $daily_data[] = $row;
        }
        
        // Weekly Sales (Last 12 Weeks)
        $weekly_sales_query = "SELECT YEARWEEK(order_date, 1) as week_number,
                                      DATE(DATE_SUB(order_date, INTERVAL WEEKDAY(order_date) DAY)) as week_start,
                                      COUNT(*) as orders,
                                      SUM(price) as revenue
                               FROM orders 
                               WHERE order_date >= DATE_SUB('$current_date', INTERVAL 12 WEEK)
                               AND order_date <= '$current_date'
                               GROUP BY YEARWEEK(order_date, 1)
                               ORDER BY week_number";
        $weekly_sales_result = mysqli_query($conn, $weekly_sales_query);
        $weekly_data = [];
        while ($row = mysqli_fetch_assoc($weekly_sales_result)) {
            $weekly_data[] = $row;
        }
        
        // Yearly comparison (2024 vs previous data if any)
        $yearly_sales_query = "SELECT YEAR(order_date) as year,
                                      COUNT(*) as orders,
                                      SUM(price) as revenue
                               FROM orders 
                               WHERE order_date <= '$current_date'
                               GROUP BY YEAR(order_date)
                               ORDER BY year";
        $yearly_sales_result = mysqli_query($conn, $yearly_sales_query);
        $yearly_data = [];
        while ($row = mysqli_fetch_assoc($yearly_sales_result)) {
            $yearly_data[] = $row;
        }
        ?>
        
        const monthlyData = <?php echo json_encode($monthly_data); ?>;
        const categoryData = <?php echo json_encode($category_data); ?>;
        const paymentData = <?php echo json_encode($payment_data); ?>;
        const dailyData = <?php echo json_encode($daily_data); ?>;
        const weeklyData = <?php echo json_encode($weekly_data); ?>;
        const yearlyData = <?php echo json_encode($yearly_data); ?>;
        
        // Monthly Sales Chart
        const monthlySalesCtx = document.getElementById('monthlySalesChart').getContext('2d');
        new Chart(monthlySalesCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(d => {
                    const date = new Date(d.month + '-01');
                    return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                }),
                datasets: [{
                    label: 'Revenue (₹)',
                    data: monthlyData.map(d => d.revenue),
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Orders',
                    data: monthlyData.map(d => d.orders),
                    borderColor: '#764ba2',
                    backgroundColor: 'rgba(118, 75, 162, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Revenue (₹)'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Orders'
                        },
                        grid: {
                            drawOnChartArea: false,
                        }
                    }
                }
            }
        });
        
        // Category Performance Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryData.map(d => d.category),
                datasets: [{
                    data: categoryData.map(d => d.revenue),
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Payment Methods Chart
        const paymentCtx = document.getElementById('paymentMethodChart').getContext('2d');
        new Chart(paymentCtx, {
            type: 'bar',
            data: {
                labels: paymentData.map(d => d.payment_method),
                datasets: [{
                    label: 'Amount (₹)',
                    data: paymentData.map(d => d.total_amount),
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Daily Sales Chart
        const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: dailyData.map(d => {
                    const date = new Date(d.date);
                    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                }),
                datasets: [{
                    label: 'Daily Revenue (₹)',
                    data: dailyData.map(d => d.revenue),
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderColor: '#667eea',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Weekly Sales Chart
        const weeklyCtx = document.getElementById('weeklySalesChart').getContext('2d');
        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: weeklyData.map(d => {
                    const date = new Date(d.week_start);
                    return 'Week ' + date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                }),
                datasets: [{
                    label: 'Weekly Revenue (₹)',
                    data: weeklyData.map(d => d.revenue),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Yearly Sales Chart
        const yearlyCtx = document.getElementById('yearlySalesChart').getContext('2d');
        new Chart(yearlyCtx, {
            type: 'bar',
            data: {
                labels: yearlyData.map(d => d.year),
                datasets: [{
                    label: 'Yearly Revenue (₹)',
                    data: yearlyData.map(d => d.revenue),
                    backgroundColor: ['rgba(255, 99, 132, 0.8)', 'rgba(54, 162, 235, 0.8)', 'rgba(255, 205, 86, 0.8)'],
                    borderColor: ['#FF6384', '#36A2EB', '#FFCE56'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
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