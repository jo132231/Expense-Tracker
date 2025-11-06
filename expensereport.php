   <?php
include("session.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reportType = $_POST['report_type'];
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];

    $query = "";
    $tableHeader = '';
    $periodDates = array();

    switch ($reportType) {
        case 'datewise':
            $query = "SELECT DATE(transaction_date) AS period, SUM(amount) AS totalExpense 
                     FROM transactions 
                     WHERE user_id = '$userid' AND transaction_type = 'expense' 
                     AND transaction_date BETWEEN '$startDate' AND '$endDate' 
                     GROUP BY period";
            $tableHeader = 'Date';
            $periodDates = generateDateRange($startDate, $endDate);
            break;
        case 'monthwise':
            $query = "SELECT YEAR(transaction_date) AS year, MONTH(transaction_date) AS month, SUM(amount) AS totalExpense 
                     FROM transactions 
                     WHERE user_id = '$userid' AND transaction_type = 'expense' 
                     AND transaction_date BETWEEN '$startDate' AND '$endDate' 
                     GROUP BY year, month";
            $tableHeader = 'Year-Month';
            $periodDates = generateMonthYearRange($startDate, $endDate);
            break;
        case 'yearwise':
            $query = "SELECT YEAR(transaction_date) AS year, SUM(amount) AS totalExpense 
                     FROM transactions 
                     WHERE user_id = '$userid' AND transaction_type = 'expense' 
                     AND transaction_date BETWEEN '$startDate' AND '$endDate' 
                     GROUP BY year";
            $tableHeader = 'Year';
            $periodDates = generateYearRange($startDate, $endDate);
            break;
        case 'categorywise':
            $query = "SELECT c.category_name, SUM(t.amount) AS totalExpense 
                     FROM transactions t 
                     JOIN categories c ON t.category_id = c.category_id 
                     WHERE t.user_id = '$userid' AND t.transaction_type = 'expense' 
                     AND t.transaction_date BETWEEN '$startDate' AND '$endDate' 
                     GROUP BY c.category_name 
                     ORDER BY totalExpense DESC";
            $tableHeader = 'Category';
            break;
    }

    if ($query !== "") {
        $exp_fetched = mysqli_query($con, $query);
    }
}

function generateDateRange($startDate, $endDate) {
    $dates = array();
    $currentDate = strtotime($startDate);

    while ($currentDate <= strtotime($endDate)) {
        $dates[] = date('Y-m-d', $currentDate);
        $currentDate = strtotime('+1 day', $currentDate);
    }

    return $dates;
}

function generateMonthYearRange($startDate, $endDate) {
    $periodDates = array();
    $currentDate = strtotime($startDate);

    while ($currentDate <= strtotime($endDate)) {
        $periodDates[] = date('Y-m', $currentDate);
        $currentDate = strtotime('+1 month', $currentDate);
    }

    return $periodDates;
}

function generateYearRange($startDate, $endDate) {
    $periodDates = array();
    $currentDate = strtotime($startDate);

    while ($currentDate <= strtotime($endDate)) {
        $periodDates[] = date('Y', $currentDate);
        $currentDate = strtotime('+1 year', $currentDate);
    }

    return $periodDates;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Expense Report - Expense Tracker</title>
  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.css" rel="stylesheet">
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
      padding: 0 2rem 1.5rem;
      border-bottom: 1px solid rgba(255,255,255,0.3);
      margin-bottom: 1.5rem;
    }

    .user-info-compact {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .user-avatar-small {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: #ff7b54;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
      font-size: 1.2rem;
      border: 3px solid white;
      flex-shrink: 0;
    }

    .user-details {
      flex: 1;
      min-width: 0;
    }

    .user-name {
      font-weight: 600;
      color: #333;
      font-size: 0.95rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .user-email {
      color: #666;
      font-size: 0.8rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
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
      display: flex;
      flex-direction: column;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .page-title {
      font-size: 1.75rem;
      font-weight: 700;
      color: #333;
    }

    .btn {
      background: linear-gradient(135deg, #ff7b54, #ff9a76);
      color: white;
      padding: 10px 20px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.9rem;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(255, 123, 84, 0.3);
    }

    /* Content Area */
    .content-area {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .report-form {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      margin-bottom: 2rem;
    }

    .form-title {
      font-size: 1.5rem;
      font-weight: 600;
      color: #333;
      margin-bottom: 1.5rem;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      display: block;
      font-weight: 500;
      color: #555;
      margin-bottom: 0.75rem;
      font-size: 0.95rem;
    }

    .form-select {
      width: 100%;
      padding: 0.875rem 1rem;
      border: 2px solid #e2e8f0;
      border-radius: 14px;
      font-size: 0.9rem;
      background: white;
      cursor: pointer;
      font-family: 'Poppins', sans-serif;
      transition: all 0.3s ease;
    }

    .form-select:focus {
      outline: none;
      border-color: #ff7b54;
      box-shadow: 0 0 0 3px rgba(255, 123, 84, 0.1);
    }

    .form-input {
      width: 100%;
      padding: 0.875rem 1rem;
      border: 2px solid #e2e8f0;
      border-radius: 14px;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      background: white;
      font-family: 'Poppins', sans-serif;
    }

    .form-input:focus {
      outline: none;
      border-color: #ff7b54;
      box-shadow: 0 0 0 3px rgba(255, 123, 84, 0.1);
    }

    .form-actions {
      text-align: center;
      margin-top: 1.5rem;
    }

    /* Report Results */
    .report-results {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      flex: 1;
    }

    .results-title {
      font-size: 1.5rem;
      font-weight: 600;
      color: #333;
      margin-bottom: 1.5rem;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .report-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }

    .report-table thead {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    }

    .report-table th {
      padding: 1rem;
      text-align: center;
      font-weight: 600;
      color: #555;
      font-size: 0.9rem;
      border-bottom: 2px solid #e2e8f0;
    }

    .report-table td {
      padding: 1rem;
      text-align: center;
      border-bottom: 1px solid #f1f3f4;
      font-size: 0.9rem;
    }

    .report-table tbody tr {
      transition: all 0.3s ease;
    }

    .report-table tbody tr:hover {
      background-color: #f8f9fa;
      transform: translateY(-1px);
    }

    .amount-cell {
      font-weight: 600;
      color: #ff7b54;
    }

    .period-cell {
      background: rgba(181, 222, 255, 0.2);
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 500;
      color: #333;
    }

    .category-cell {
      background: rgba(255, 123, 84, 0.1);
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 500;
      color: #333;
    }

    .empty-state {
      text-align: center;
      padding: 3rem;
      color: #666;
    }

    .empty-state i {
      font-size: 3rem;
      color: #b5deff;
      margin-bottom: 1rem;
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
      
      .report-form,
      .report-results {
        padding: 1.5rem;
      }

      .header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
      }

      .report-table {
        display: block;
        overflow-x: auto;
      }

      .user-info-compact {
        flex-direction: column;
        text-align: center;
        gap: 8px;
      }

      .user-details {
        text-align: center;
      }
    }
  </style>
</head>

<body>
  <div class="app-container">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
      <div class="user-section">
        <div class="user-info-compact">
          <div class="user-avatar-small">
            <?php echo strtoupper(substr($username, 0, 1)); ?>
          </div>
          <div class="user-details">
            <div class="user-name"><?php echo $username ?></div>
            <div class="user-email"><?php echo $useremail ?></div>
          </div>
        </div>
      </div>
      
      <div class="nav-section">
        <div class="nav-title">Management</div>
        <a href="index.php" class="nav-item">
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
        <a href="expensereport.php" class="nav-item active">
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
        <h1 class="page-title">Expense Reports</h1>
        <a href="index.php" class="btn">
          <i class="fas fa-arrow-left"></i>Back to Dashboard
        </a>
      </div>

      <div class="content-area">
        <!-- Report Form -->
        <div class="report-form">
          <h2 class="form-title">
            <i class="fas fa-chart-pie"></i>Generate Report
          </h2>
          <form method="POST" action="">
            <div class="form-group">
              <label for="report_type" class="form-label">Report Type</label>
              <select class="form-select" id="report_type" name="report_type">
                <option value="datewise">Datewise Report</option>
                <option value="monthwise">Monthwise Report</option>
                <option value="yearwise">Yearwise Report</option>
                <option value="categorywise">Categorywise Report</option>
              </select>
            </div>

            <div class="form-group">
              <label for="start_date" class="form-label">Start Date</label>
              <input type="date" class="form-input" value="<?php echo date('Y-m-01'); ?>" name="start_date" id="start_date" required>
            </div>

            <div class="form-group">
              <label for="end_date" class="form-label">End Date</label>
              <input type="date" class="form-input" value="<?php echo date('Y-m-d'); ?>" name="end_date" id="end_date" required>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn">
                <i class="fas fa-chart-bar"></i>Generate Report
              </button>
            </div>
          </form>
        </div>

        <!-- Report Results -->
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($exp_fetched)): ?>
          <div class="report-results">
            <h2 class="results-title">
              <i class="fas fa-file-alt"></i>Generated Report
            </h2>
            
            <?php if (mysqli_num_rows($exp_fetched) > 0 || ($reportType != 'categorywise' && count($periodDates) > 0)): ?>
              <table class="report-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th><?php echo $tableHeader; ?></th>
                    <th>Total Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $count = 1;
                  $totalOverall = 0;

                  if ($reportType == 'categorywise') {
                    // Handle categorywise report
                    mysqli_data_seek($exp_fetched, 0);
                    while ($row = mysqli_fetch_array($exp_fetched)) {
                      $totalOverall += $row['totalExpense'];
                      echo '<tr>';
                      echo '<td>' . $count . '</td>';
                      echo '<td><span class="category-cell">' . htmlspecialchars($row['category_name']) . '</span></td>';
                      echo '<td class="amount-cell">₹' . number_format($row['totalExpense'], 2) . '</td>';
                      echo '</tr>';
                      $count++;
                    }
                  } else {
                    // Handle datewise, monthwise, yearwise reports
                    foreach ($periodDates as $periodDate) {
                      mysqli_data_seek($exp_fetched, 0);
                      $totalAmount = 0;

                      while ($row = mysqli_fetch_array($exp_fetched)) {
                        if ($reportType == 'datewise' && $row['period'] == $periodDate) {
                          $totalAmount = $row['totalExpense'];
                          break;
                        }
                        
                        if ($reportType == 'monthwise' && $row['year'] == substr($periodDate, 0, 4) && $row['month'] == substr($periodDate, 5, 2)) {
                          $totalAmount += $row['totalExpense'];
                        }
                        
                        if ($reportType == 'yearwise' && $row['year'] == $periodDate) {
                          $totalAmount += $row['totalExpense'];
                        }
                      }

                      if ($totalAmount > 0) {
                        $totalOverall += $totalAmount;
                        echo '<tr>';
                        echo '<td>' . $count . '</td>';
                        
                        if ($reportType == 'datewise') {
                          echo '<td><span class="period-cell">' . date('M j, Y', strtotime($periodDate)) . '</span></td>';
                        } elseif ($reportType == 'monthwise') {
                          echo '<td><span class="period-cell">' . date('F Y', strtotime($periodDate . '-01')) . '</span></td>';
                        } elseif ($reportType == 'yearwise') {
                          echo '<td><span class="period-cell">' . $periodDate . '</span></td>';
                        }
                        
                        echo '<td class="amount-cell">₹' . number_format($totalAmount, 2) . '</td>';
                        echo '</tr>';
                        $count++;
                      }
                    }
                  }

                  if ($count > 1): ?>
                    <tr style="background: linear-gradient(135deg, #f8f9fa, #e9ecef);">
                      <td colspan="2" style="text-align: right; font-weight: 600;">Total:</td>
                      <td class="amount-cell" style="font-size: 1.1rem;">₹<?php echo number_format($totalOverall, 2); ?></td>
                    </tr>
                  <?php else: ?>
                    <tr>
                      <td colspan="3" style="text-align: center; color: #666; padding: 2rem;">
                        <i class="fas fa-search" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                        No expenses found for the selected criteria.
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            <?php else: ?>
              <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>No Data Found</h3>
                <p>No expenses found for the selected date range and report type.</p>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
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

    // Set default dates
    document.addEventListener('DOMContentLoaded', function() {
      document.getElementById('start_date').value = '<?php echo date('Y-m-01'); ?>';
      document.getElementById('end_date').value = '<?php echo date('Y-m-d'); ?>';
    });
  </script>

  <!-- Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>