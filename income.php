<?php
include("session.php");

// Handle form submissions for adding income
if (isset($_POST['add_income'])) {
    $amount = $_POST['amount'];
    $transaction_date = $_POST['transaction_date'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    
    // Insert into transactions table with transaction_type = 'income'
    $sql = "INSERT INTO transactions (user_id, category_id, amount, transaction_type, transaction_date, description) 
            VALUES ('$userid', '$category_id', '$amount', 'income', '$transaction_date', '$description')";
    $result = mysqli_query($con, $sql);
    
    if ($result) {
        header('location: income.php?success=1');
    } else {
        $error = "Error adding income: " . mysqli_error($con);
    }
}

// Get income categories for dropdown
$income_categories_query = "SELECT * FROM categories WHERE category_type = 'income' ORDER BY category_name";
$income_categories_result = mysqli_query($con, $income_categories_query);

// Get recent income transactions
$recent_income_query = "SELECT t.*, c.category_name 
                       FROM transactions t 
                       JOIN categories c ON t.category_id = c.category_id 
                       WHERE t.user_id = '$userid' AND t.transaction_type = 'income' 
                       ORDER BY t.transaction_date DESC, t.created_at DESC 
                       LIMIT 10";
$recent_income_result = mysqli_query($con, $recent_income_query);

// Income Source Analysis
$income_sources_query = "
    SELECT c.category_name as source, SUM(t.amount) as total, COUNT(*) as count 
    FROM transactions t
    JOIN categories c ON t.category_id = c.category_id
    WHERE t.user_id = '$userid' AND t.transaction_type = 'income'
    GROUP BY c.category_name 
    ORDER BY total DESC
";
$income_sources = mysqli_query($con, $income_sources_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Income - Expense Tracker</title>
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
      background: linear-gradient(135deg, #81c784, #4caf50);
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
      box-shadow: 0 8px 20px rgba(129, 199, 132, 0.3);
    }

    .btn-primary {
      background: linear-gradient(135deg, #4facfe, #00f2fe);
    }

    .btn-danger {
      background: linear-gradient(135deg, #ff6b6b, #ff5252);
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

    /* Form Styles */
    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: #333;
    }

    .form-input, .form-select {
      width: 100%;
      padding: 12px 16px;
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: white;
    }

    .form-input:focus, .form-select:focus {
      outline: none;
      border-color: #81c784;
      box-shadow: 0 0 0 3px rgba(129, 199, 132, 0.1);
    }

    .form-textarea {
      width: 100%;
      padding: 12px 16px;
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      font-size: 1rem;
      resize: vertical;
      min-height: 100px;
      transition: all 0.3s ease;
    }

    .form-textarea:focus {
      outline: none;
      border-color: #81c784;
      box-shadow: 0 0 0 3px rgba(129, 199, 132, 0.1);
    }

    .row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 1.5rem;
    }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
      margin-top: 1.5rem;
    }

    /* Table Styling */
    .report-table {
      width: 100%;
      border-collapse: collapse;
    }

    .report-table thead {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    }

    .report-table th {
      padding: 1rem;
      text-align: left;
      font-weight: 600;
      color: #555;
      font-size: 0.9rem;
      border-bottom: 2px solid #e2e8f0;
    }

    .report-table td {
      padding: 1rem;
      text-align: left;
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
      color: #4caf50;
    }

    .category-cell {
      background: rgba(129, 199, 132, 0.2);
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 500;
      color: #333;
    }

    /* Chart Container */
    .chart-container {
      position: relative;
      height: 300px;
      width: 100%;
    }

    .empty-state {
      text-align: center;
      padding: 3rem 2rem;
      color: #666;
    }

    .empty-state i {
      font-size: 4rem;
      color: #b5deff;
      margin-bottom: 1rem;
    }

    .empty-state h3 {
      color: #333;
      margin-bottom: 0.5rem;
    }

    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      font-size: 1.25rem;
      color: #64748b;
      cursor: pointer;
    }

    .success-message {
      background: linear-gradient(135deg, #81c784, #4caf50);
      color: white;
      padding: 1rem;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      text-align: center;
      animation: slideIn 0.5s ease;
    }

    @keyframes slideIn {
      from { transform: translateY(-20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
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
      
      .row {
        grid-template-columns: 1fr;
      }
      
      .form-actions {
        flex-direction: column;
      }

      .btn {
        width: 100%;
        justify-content: center;
      }

      .user-info-compact {
        flex-direction: column;
        text-align: center;
        gap: 8px;
      }

      .user-details {
        text-align: center;
      }

      .report-table {
        display: block;
        overflow-x: auto;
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
        <a href="income.php" class="nav-item active">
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
        <h1 class="page-title">Add Income</h1>
        <a href="index.php" class="btn" style="background: linear-gradient(135deg, #ff7b54, #ff9a76);">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
      </div>

      <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
          <i class="fas fa-check-circle"></i> Income added successfully!
        </div>
      <?php endif; ?>

      <?php if (isset($error)): ?>
        <div class="success-message" style="background: linear-gradient(135deg, #ff6b6b, #ff5252);">
          <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
      <?php endif; ?>

      <div class="content-area">
        <!-- Add Income Form -->
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">
            <i class="fas fa-money-bill-wave"></i> Add New Income
          </h3>
          <form method="POST" action="">
            <div class="row">
              <div class="col">
                <div class="form-group">
                  <label class="form-label">Amount (₹)</label>
                  <input type="number" class="form-input" name="amount" step="0.01" min="0" placeholder="0.00" required>
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="form-label">Date</label>
                  <input type="date" class="form-input" name="transaction_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="form-label">Income Source</label>
                  <select class="form-select" name="category_id" required>
                    <option value="">Select Income Source</option>
                    <?php while($category = mysqli_fetch_assoc($income_categories_result)): ?>
                      <option value="<?php echo $category['category_id']; ?>">
                        <?php echo $category['category_name']; ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Description</label>
              <textarea class="form-textarea" name="description" placeholder="Add a note about this income (optional)"></textarea>
            </div>
            <div class="form-actions">
              <button type="submit" name="add_income" class="btn">
                <i class="fas fa-plus-circle"></i> Add Income
              </button>
            </div>
          </form>
        </div>

        <!-- Recent Income -->
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">
            <i class="fas fa-history"></i> Recent Income
          </h3>
          <?php if(mysqli_num_rows($recent_income_result) > 0): ?>
            <table class="report-table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Amount</th>
                  <th>Source</th>
                  <th>Description</th>
                </tr>
              </thead>
              <tbody>
                <?php while($income = mysqli_fetch_assoc($recent_income_result)): ?>
                  <tr>
                    <td><?php echo date('M j, Y', strtotime($income['transaction_date'])); ?></td>
                    <td class="amount-cell">₹<?php echo number_format($income['amount'], 2); ?></td>
                    <td>
                      <span class="category-cell"><?php echo $income['category_name']; ?></span>
                    </td>
                    <td><?php echo $income['description'] ? htmlspecialchars($income['description']) : '-'; ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          <?php else: ?>
            <div class="empty-state">
              <i class="fas fa-money-bill-wave"></i>
              <h3>No Income Records</h3>
              <p>Start by adding your first income above!</p>
            </div>
          <?php endif; ?>
        </div>

        <!-- Income Source Analysis -->
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">
            <i class="fas fa-chart-pie"></i> Income by Source
          </h3>
          <div class="chart-container">
            <canvas id="incomeSourceChart"></canvas>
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

    // Income Source Pie Chart
    document.addEventListener('DOMContentLoaded', function() {
      const incomeSourceCtx = document.getElementById('incomeSourceChart').getContext('2d');
      new Chart(incomeSourceCtx, {
          type: 'doughnut',
          data: {
              labels: [<?php 
                  $sources = [];
                  $amounts = [];
                  mysqli_data_seek($income_sources, 0);
                  while($source = mysqli_fetch_assoc($income_sources)) {
                      $sources[] = "'".addslashes($source['source'])."'";
                      $amounts[] = $source['total'];
                  }
                  echo implode(', ', $sources);
              ?>],
              datasets: [{
                  data: [<?php echo implode(', ', $amounts); ?>],
                  backgroundColor: [
                      '#81c784', '#4caf50', '#388e3c', '#a5d6a7',
                      '#ff7b54', '#64b5f6', '#ffb74d', '#e2d1f9',
                      '#c1f7dc', '#ffd1dc', '#b5deff', '#fff59d'
                  ],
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
                              size: 12,
                              family: 'Poppins'
                          }
                      }
                  }
              },
              cutout: '60%'
          }
      });
    });

    // Focus on amount field when page loads
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelector('input[name="amount"]').focus();
    });
  </script>

  <!-- Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>