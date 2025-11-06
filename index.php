<?php
  include("session.php");
  
  // Using the new transactions table instead of separate expenses/income tables
  $one_month_ago = date("Y-m-d", strtotime("-1 month"));
  
  // Expense by category (from transactions table)
  $exp_category_dc = mysqli_query($con, "SELECT c.category_name 
                                        FROM transactions t
                                        JOIN categories c ON t.category_id = c.category_id
                                        WHERE t.user_id = '$userid' 
                                        AND t.transaction_type = 'expense'
                                        AND t.transaction_date >= '$one_month_ago' 
                                        GROUP BY c.category_name");
  
  $exp_amt_dc = mysqli_query($con, "SELECT SUM(t.amount) as total_amount
                                   FROM transactions t
                                   JOIN categories c ON t.category_id = c.category_id
                                   WHERE t.user_id = '$userid' 
                                   AND t.transaction_type = 'expense'
                                   AND t.transaction_date >= '$one_month_ago' 
                                   GROUP BY c.category_name");
  
  // Weekly data
  $one_week_ago = date("Y-m-d", strtotime("-1 week"));
  $exp_date_line = mysqli_query($con, "SELECT DATE_FORMAT(t.transaction_date, '%b %d') AS day_month 
                                      FROM transactions t
                                      WHERE t.user_id = '$userid' 
                                      AND t.transaction_type = 'expense'
                                      AND t.transaction_date >= '$one_week_ago' 
                                      GROUP BY t.transaction_date");
  
  $exp_amt_line = mysqli_query($con, "SELECT SUM(t.amount) as daily_total
                                     FROM transactions t
                                     WHERE t.user_id = '$userid' 
                                     AND t.transaction_type = 'expense'
                                     AND t.transaction_date >= '$one_week_ago' 
                                     GROUP BY t.transaction_date");
  
  // Yearly expenses
  $yearly_expenses_query = "SELECT YEAR(t.transaction_date) AS year, SUM(t.amount) AS total_expense
                          FROM transactions t
                          WHERE t.user_id = '$userid' AND t.transaction_type = 'expense'
                          GROUP BY YEAR(t.transaction_date)
                          ORDER BY YEAR(t.transaction_date)";
  $yearly_expenses_result = mysqli_query($con, $yearly_expenses_query);
  $year_labels = [];
  $yearly_expense_data = [];
  while ($row = mysqli_fetch_assoc($yearly_expenses_result)) {
      $year_labels[] = $row['year'];
      $yearly_expense_data[] = $row['total_expense'];
  }

  // Monthly expenses
  $monthly_expenses_query = "SELECT DATE_FORMAT(t.transaction_date, '%Y-%m') AS month_year, SUM(t.amount) AS total_expense
                            FROM transactions t
                            WHERE t.user_id = '$userid' AND t.transaction_type = 'expense'
                            AND t.transaction_date >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)
                            GROUP BY DATE_FORMAT(t.transaction_date, '%Y-%m')
                            ORDER BY t.transaction_date";
  $monthly_expenses_result = mysqli_query($con, $monthly_expenses_query);
  $monthly_labels = [];
  $monthly_expense_data = [];
  while ($row = mysqli_fetch_assoc($monthly_expenses_result)) {
      $monthly_labels[] = $row['month_year'];
      $monthly_expense_data[] = $row['total_expense'];
  }

  // Expense statistics using new transactions table
  $today_expense = mysqli_query($con, "SELECT SUM(amount) FROM transactions WHERE user_id = '$userid' AND transaction_type = 'expense' AND transaction_date = CURDATE()");
  $yesterday_expense = mysqli_query($con, "SELECT SUM(amount) FROM transactions WHERE user_id = '$userid' AND transaction_type = 'expense' AND transaction_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
  $this_week_expense = mysqli_query($con, "SELECT SUM(amount) FROM transactions WHERE user_id = '$userid' AND transaction_type = 'expense' AND transaction_date >= DATE_SUB(CURDATE(), INTERVAL 1 WEEK)");
  $this_month_expense = mysqli_query($con, "SELECT SUM(amount) FROM transactions WHERE user_id = '$userid' AND transaction_type = 'expense' AND transaction_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)");
  $this_year_expense = mysqli_query($con, "SELECT SUM(amount) FROM transactions WHERE user_id = '$userid' AND transaction_type = 'expense' AND transaction_date >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)");
  $total_expense = mysqli_query($con, "SELECT SUM(amount) FROM transactions WHERE user_id = '$userid' AND transaction_type = 'expense'");

  // Get the values
  $today_expense_amount = '0' + (mysqli_fetch_assoc($today_expense)['SUM(amount)'] ?? 0);
  $yesterday_expense_amount = '0' + (mysqli_fetch_assoc($yesterday_expense)['SUM(amount)'] ?? 0);
  $this_week_expense_amount = '0' + (mysqli_fetch_assoc($this_week_expense)['SUM(amount)'] ?? 0);
  $this_month_expense_amount = '0' + (mysqli_fetch_assoc($this_month_expense)['SUM(amount)'] ?? 0);
  $this_year_expense_amount = '0' + (mysqli_fetch_assoc($this_year_expense)['SUM(amount)'] ?? 0);
  $total_expense_amount = '0' + (mysqli_fetch_assoc($total_expense)['SUM(amount)'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Expense Tracker Dashboard</title>
  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="js/Chart.min.js"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff8f0;
      color: #333;
      line-height: 1.6;
    }

    .app-container {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar - Pastel Style */
    .sidebar {
      width: 280px;
      background: linear-gradient(135deg, #ffd1dc 0%, #b5deff 100%);
      padding: 2rem 0;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }

    .user-section {
      padding: 0 2rem 2rem;
      border-bottom: 1px solid rgba(255,255,255,0.3);
      margin-bottom: 2rem;
      text-align: center;
    }

    .user-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: #ff7b54;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
      font-size: 2rem;
      margin: 0 auto 1rem;
      border: 4px solid white;
    }

    .user-name {
      font-weight: 600;
      color: #333;
      margin-bottom: 0.25rem;
    }

    .user-email {
      color: #666;
      font-size: 0.9rem;
    }

    .nav-section {
      padding: 0 1rem;
    }

    .nav-title {
      color: #666;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-weight: 600;
      margin: 1.5rem 1rem 0.75rem;
    }

    .nav-item {
      display: flex;
      align-items: center;
      padding: 0.75rem 1rem;
      color: #555;
      text-decoration: none;
      border-radius: 12px;
      margin: 0.25rem 0;
      transition: all 0.3s ease;
    }

    .nav-item:hover {
      background: rgba(255,255,255,0.3);
      color: #ff7b54;
      transform: translateX(5px);
    }

    .nav-item.active {
      background: rgba(255,255,255,0.4);
      color: #ff7b54;
      font-weight: 500;
    }

    .nav-icon {
      width: 20px;
      margin-right: 12px;
      text-align: center;
    }

    /* Main Content */
    .main-content {
      flex: 1;
      padding: 2rem;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
    }

    .page-title {
      font-size: 2rem;
      font-weight: 700;
      color: #333;
    }

    .btn {
      background: linear-gradient(135deg, #ff7b54, #ff9a76);
      color: white;
      padding: 12px 24px;
      border-radius: 25px;
      border: none;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(255, 123, 84, 0.3);
    }

    /* Cards */
    .card {
      background: white;
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.05);
      border: none;
      margin-bottom: 2rem;
    }

    .hero-section {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .welcome-card {
      background: linear-gradient(135deg, #b5deff, #e2d1f9);
    }

    .chart-section {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .large-chart-section {
      display: grid;
      grid-template-columns: 1fr;
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .stat-card {
      background: white;
      border-radius: 16px;
      padding: 1.5rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      text-align: center;
      transition: transform 0.3s ease;
    }

    .stat-card:hover {
      transform: translateY(-5px);
    }

    .stat-card h3 {
      font-size: 1.5rem;
      font-weight: 600;
      color: #ff7b54;
      margin-bottom: 0.5rem;
    }

    .stat-card p {
      color: #666;
      font-size: 0.9rem;
    }

    .progress {
      height: 8px;
      background-color: #ffe0b2;
      border-radius: 10px;
      overflow: hidden;
      margin-top: 10px;
    }

    .progress-bar {
      height: 8px;
      background: linear-gradient(135deg, #ff7b54, #ff9a76);
      border-radius: 10px;
    }

    /* Larger Charts */
    .chart-container {
      position: relative;
      height: 400px;
      width: 100%;
    }

    .large-chart {
      height: 400px !important;
    }

    .medium-chart {
      height: 350px !important;
    }

    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      font-size: 1.25rem;
      color: #64748b;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .sidebar {
        position: fixed;
        left: -280px;
        top: 0;
        height: 100vh;
        z-index: 1000;
        transition: left 0.3s;
      }
      
      .sidebar.open {
        left: 0;
      }
      
      .mobile-menu-btn {
        display: block;
      }
      
      .main-content {
        padding: 1rem;
      }
      
      .hero-section,
      .chart-section {
        grid-template-columns: 1fr;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
      }

      .chart-container {
        height: 300px;
      }

      .large-chart {
        height: 300px !important;
      }

      .medium-chart {
        height: 250px !important;
      }
    }
  </style>
</head>

<body>
  <div class="app-container">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
      <div class="user-section">
        <div class="user-avatar">
          <?php echo strtoupper(substr($username, 0, 1)); ?>
        </div>
        <div class="user-name"><?php echo $username ?></div>
        <div class="user-email"><?php echo $useremail ?></div>
      </div>
      
      <div class="nav-section">
        <div class="nav-title">Management</div>
        <a href="index.php" class="nav-item active">
          <div class="nav-icon"><i class="fas fa-home"></i></div>
          Dashboard
        </a>
        <a href="add_expense.php" class="nav-item">
          <div class="nav-icon"><i class="fas fa-plus-circle"></i></div>
          Add Expenses
        </a>
        <a href="manage_expense.php" class="nav-item">
          <div class="nav-icon"><i class="fas fa-dollar-sign"></i></div>
          Manage Expenses
        </a>
        <!-- NEW LINKS FOR THE THREE FEATURES -->
        <a href="budget.php" class="nav-item">
          <div class="nav-icon"><i class="fas fa-chart-pie"></i></div>
          Manage Budgets
        </a>
        <a href="income.php" class="nav-item">
          <div class="nav-icon"><i class="fas fa-money-bill-wave"></i></div>
          Add Income
        </a>
        <a href="savings.php" class="nav-item">
          <div class="nav-icon"><i class="fas fa-piggy-bank"></i></div>
          Savings Goals
        </a>
        <a href="expensereport.php" class="nav-item">
          <div class="nav-icon"><i class="fas fa-chart-bar"></i></div>
          Expense Report
        </a>
        
        <div class="nav-title" style="margin-top: 2rem;">Settings</div>
        <a href="profile.php" class="nav-item">
          <div class="nav-icon"><i class="fas fa-user"></i></div>
          Profile
        </a>
        <a href="logout.php" class="nav-item">
          <div class="nav-icon"><i class="fas fa-sign-out-alt"></i></div>
          Logout
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <div class="header">
        <button class="mobile-menu-btn" id="mobileMenuBtn">
          <i class="fas fa-bars"></i>
        </button>
        <h1 class="page-title">Expense Dashboard</h1>
        <a href="expensereport.php" class="btn">View Report</a>
      </div>

      <!-- Hero Section -->
      <div class="hero-section">
        <div class="card welcome-card">
          <h2 style="color: #333; margin-bottom: 1rem;">Your Expense Tracker</h2>
          <p style="color: #666; margin-bottom: 1.5rem;">Monitor your spending habits and visualize your financial data with ease. Stay on top of your expenses and make smarter decisions.</p>
          <a href="add_expense.php" class="btn">Add New Expense</a>
        </div>
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">Expense Distribution</h3>
          <div class="chart-container">
            <canvas id="expense_category_pie" class="large-chart"></canvas>
          </div>
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <h3>₹<?php echo $today_expense_amount; ?></h3>
          <p>Today's Expense</p>
        </div>
        <div class="stat-card">
          <h3>₹<?php echo $this_week_expense_amount; ?></h3>
          <p>Last 7 Days</p>
        </div>
        <div class="stat-card">
          <h3>₹<?php echo $this_month_expense_amount; ?></h3>
          <p>Last 30 Days</p>
        </div>
        <div class="stat-card">
          <h3>₹<?php echo $total_expense_amount; ?></h3>
          <p>Total Expense</p>
        </div>
      </div>

      <!-- Large Monthly Chart -->
      <div class="large-chart-section">
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">Monthly Expense Trends</h3>
          <div class="chart-container">
            <canvas id="monthly_expense_line" class="large-chart"></canvas>
          </div>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="chart-section">
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">Weekly Overview</h3>
          <div class="chart-container">
            <canvas id="expense_line" class="medium-chart"></canvas>
          </div>
        </div>
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">Yearly Comparison</h3>
          <div class="chart-container">
            <canvas id="expense_yearly_line" class="medium-chart"></canvas>
          </div>
        </div>
      </div>

      <!-- Additional Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <h3>₹<?php echo $yesterday_expense_amount; ?></h3>
          <p>Yesterday's Expense</p>
          <div class="progress">
            <div class="progress-bar" style="width: <?php echo min(100, ($yesterday_expense_amount/max($today_expense_amount, 1))*100); ?>%"></div>
          </div>
        </div>
        <div class="stat-card">
          <h3>₹<?php echo $this_year_expense_amount; ?></h3>
          <p>This Year's Expense</p>
          <div class="progress">
            <div class="progress-bar" style="width: <?php echo min(100, ($this_year_expense_amount/100000)*100); ?>%"></div>
          </div>
        </div>
      </div>

      <!-- Quick Links Section -->
      <div class="chart-section">
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">Quick Actions</h3>
          <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <a href="budget.php" class="btn" style="background: linear-gradient(135deg, #ff7b54, #ff9a76);">
              <i class="fas fa-chart-pie"></i> Manage Budgets
            </a>
            <a href="income.php" class="btn" style="background: linear-gradient(135deg, #81c784, #4caf50);">
              <i class="fas fa-money-bill-wave"></i> Add Income
            </a>
            <a href="savings.php" class="btn" style="background: linear-gradient(135deg, #64b5f6, #2196f3);">
              <i class="fas fa-piggy-bank"></i> Savings Goals
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript -->
  <script src="js/jquery.slim.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script>
    // Mobile menu toggle
    document.getElementById('mobileMenuBtn').addEventListener('click', function() {
      document.getElementById('sidebar').classList.toggle('open');
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
      const sidebar = document.getElementById('sidebar');
      const menuBtn = document.getElementById('mobileMenuBtn');
      
      if (window.innerWidth <= 768 && 
          !sidebar.contains(event.target) && 
          !menuBtn.contains(event.target)) {
        sidebar.classList.remove('open');
      }
    });

    // Chart.js Code
    var ctx = document.getElementById('expense_category_pie').getContext('2d');
    var categories = [<?php while ($a = mysqli_fetch_array($exp_category_dc)) { echo '"' . $a['category_name'] . '",'; } ?>];
    var expenses = [<?php while ($b = mysqli_fetch_array($exp_amt_dc)) { echo '"' . $b['total_amount'] . '",'; } ?>];
    
    var pastelColors = ['#ff7b54', '#ffd180', '#81c784', '#64b5f6', '#e2d1f9', '#b5deff', '#c1f7dc', '#ffd1dc'];

    var categoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: categories,
            datasets: [{
                label: 'Expense by Category',
                data: expenses,
                backgroundColor: pastelColors,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });

    // Monthly Line Chart
    var monthlyLine = document.getElementById('monthly_expense_line').getContext('2d');
    var monthlyChart = new Chart(monthlyLine, {
        type: 'line',
        data: {
            labels: [<?php echo '"' . implode('","', $monthly_labels) . '"'; ?>],
            datasets: [{
                label: 'Monthly Expense',
                data: [<?php echo implode(',', $monthly_expense_data); ?>],
                borderColor: '#ff7b54',
                backgroundColor: 'rgba(255, 123, 84, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#ff7b54',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    },
                    ticks: {
                        font: {
                            size: 12
                        }
                    }
                },
                x: {
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    },
                    ticks: {
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });

    // Weekly Line Chart
    var line = document.getElementById('expense_line').getContext('2d');
    var weeklyChart = new Chart(line, {
      type: 'line',
      data: {
        labels: [<?php while ($c = mysqli_fetch_array($exp_date_line)) { echo '"' . $c['day_month'] . '",'; } ?>],
        datasets: [{
          label: 'Weekly Expense',
          data: [<?php while ($d = mysqli_fetch_array($exp_amt_line)) { echo '"' . $d['daily_total'] . '",'; } ?>],
          borderColor: '#b5deff',
          backgroundColor: 'rgba(181, 222, 255, 0.2)',
          fill: true,
          tension: 0.4,
          borderWidth: 3,
          pointBackgroundColor: '#b5deff',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0,0,0,0.05)'
                }
            },
            x: {
                grid: {
                    color: 'rgba(0,0,0,0.05)'
                }
            }
        }
      }
    });

    // Yearly Bar Chart
    var yearlyLine = document.getElementById('expense_yearly_line').getContext('2d');
    var yearlyChartData = {
      labels: [<?php echo '"' . implode('","', $year_labels) . '"'; ?>],
      datasets: [{
        label: 'Yearly Expense',
        data: [<?php echo implode(',', $yearly_expense_data); ?>],
        backgroundColor: pastelColors,
        borderWidth: 0,
        borderRadius: 8,
        borderSkipped: false,
      }]
    };

    var yearlyExpenseChart = new Chart(yearlyLine, {
      type: 'bar',
      data: yearlyChartData,
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: 'rgba(0,0,0,0.05)'
            }
          },
          x: {
            grid: {
              display: false
            }
          }
        }
      }
    });
  </script>

  <!-- Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>