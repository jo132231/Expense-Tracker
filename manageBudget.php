<?php
include("session.php");

// Handle form submissions
if (isset($_POST['add_budget'])) {
    $category_id = $_POST['category_id'];
    $monthly_budget = $_POST['monthly_budget'];
    $month_year = $_POST['month_year'];
    $alert_threshold = $_POST['alert_threshold'] ?? 80;
    
    $sql = "INSERT INTO budgets (user_id, category_id, monthly_budget, month_year, alert_threshold) 
            VALUES ('$userid', '$category_id', '$monthly_budget', '$month_year', '$alert_threshold')";
    mysqli_query($con, $sql);
}

if (isset($_POST['update_budget'])) {
    $budget_id = $_POST['budget_id'];
    $monthly_budget = $_POST['monthly_budget'];
    $alert_threshold = $_POST['alert_threshold'];
    
    $sql = "UPDATE budgets SET monthly_budget = '$monthly_budget', alert_threshold = '$alert_threshold' 
            WHERE budget_id = '$budget_id' AND user_id = '$userid'";
    mysqli_query($con, $sql);
}

if (isset($_GET['delete_budget'])) {
    $budget_id = $_GET['delete_budget'];
    $sql = "DELETE FROM budgets WHERE budget_id = '$budget_id' AND user_id = '$userid'";
    mysqli_query($con, $sql);
}

// Get user budgets with category names
$budgets_query = "SELECT b.*, c.category_name 
                  FROM budgets b 
                  JOIN categories c ON b.category_id = c.category_id 
                  WHERE b.user_id = '$userid' 
                  ORDER BY b.month_year DESC, c.category_name";
$budgets_result = mysqli_query($con, $budgets_query);

// Get expense categories for dropdown
$categories_query = "SELECT * FROM categories WHERE category_type = 'expense' ORDER BY category_name";
$categories_result = mysqli_query($con, $categories_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Budget - Expense Tracker</title>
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

    .btn-primary {
      background: linear-gradient(135deg, #4facfe, #00f2fe);
    }

    .btn-danger {
      background: linear-gradient(135deg, #ff6b6b, #ff5252);
    }

    .btn-sm {
      padding: 8px 16px;
      font-size: 0.8rem;
      border-radius: 16px;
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
      border-color: #ff7b54;
      box-shadow: 0 0 0 3px rgba(255, 123, 84, 0.1);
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
      color: #ff7b54;
    }

    .action-cell {
      display: flex;
      gap: 0.5rem;
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
      background-color: white;
      margin: 10% auto;
      padding: 2rem;
      border-radius: 20px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      position: relative;
    }

    .close {
      position: absolute;
      right: 1.5rem;
      top: 1.5rem;
      font-size: 1.5rem;
      cursor: pointer;
      color: #666;
    }

    .close:hover {
      color: #ff7b54;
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

      .action-cell {
        flex-direction: column;
        gap: 0.25rem;
      }

      .btn-sm {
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
        <a href="budget.php" class="nav-item active">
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
        <h1 class="page-title">Manage Budgets</h1>
        <a href="index.php" class="btn">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
      </div>

      <div class="content-area">
        <!-- Add Budget Form -->
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">
            <i class="fas fa-plus-circle"></i> Set New Budget
          </h3>
          <form method="POST" action="">
            <div class="row">
              <div class="col">
                <div class="form-group">
                  <label class="form-label">Category</label>
                  <select class="form-select" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php 
                    mysqli_data_seek($categories_result, 0);
                    while($category = mysqli_fetch_assoc($categories_result)): ?>
                      <option value="<?php echo $category['category_id']; ?>">
                        <?php echo $category['category_name']; ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="form-label">Monthly Budget (₹)</label>
                  <input type="number" class="form-input" name="monthly_budget" step="0.01" min="0" required>
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="form-label">Month</label>
                  <input type="month" class="form-input" name="month_year" value="<?php echo date('Y-m'); ?>" required>
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="form-label">Alert Threshold (%)</label>
                  <input type="number" class="form-input" name="alert_threshold" min="1" max="100" value="80">
                  <small style="color: #666; font-size: 0.8rem;">Alert when spending reaches this percentage</small>
                </div>
              </div>
            </div>
            <div class="form-actions">
              <button type="submit" name="add_budget" class="btn">
                <i class="fas fa-save"></i> Set Budget
              </button>
            </div>
          </form>
        </div>

        <!-- Budget List -->
        <div class="card">
          <h3 style="margin-bottom: 1rem; color: #333;">
            <i class="fas fa-chart-bar"></i> Your Budgets
          </h3>
          <?php if(mysqli_num_rows($budgets_result) > 0): ?>
            <table class="report-table">
              <thead>
                <tr>
                  <th>Category</th>
                  <th>Budget Amount</th>
                  <th>Month</th>
                  <th>Alert Threshold</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                mysqli_data_seek($budgets_result, 0);
                while($budget = mysqli_fetch_assoc($budgets_result)): ?>
                  <tr>
                    <td><?php echo $budget['category_name']; ?></td>
                    <td class="amount-cell">₹<?php echo number_format($budget['monthly_budget'], 2); ?></td>
                    <td><?php echo date('F Y', strtotime($budget['month_year'])); ?></td>
                    <td><?php echo $budget['alert_threshold']; ?>%</td>
                    <td class="action-cell">
                      <button class="btn btn-primary btn-sm" onclick="editBudget(<?php echo $budget['budget_id']; ?>, <?php echo $budget['monthly_budget']; ?>, <?php echo $budget['alert_threshold']; ?>)">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                      <a href="?delete_budget=<?php echo $budget['budget_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this budget?')">
                        <i class="fas fa-trash"></i> Delete
                      </a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          <?php else: ?>
            <div class="empty-state">
              <i class="fas fa-chart-bar"></i>
              <h3>No Budgets Set</h3>
              <p>Start by setting your first budget above!</p>
            </div>
          <?php endif; ?>
        </div>

        <!-- Edit Budget Modal -->
        <div id="editBudgetModal" class="modal">
          <div class="modal-content">
            <span class="close">&times;</span>
            <h3 style="margin-bottom: 1rem; color: #333;">Edit Budget</h3>
            <form method="POST" action="">
              <input type="hidden" name="budget_id" id="edit_budget_id">
              <div class="form-group">
                <label class="form-label">Monthly Budget (₹)</label>
                <input type="number" class="form-input" name="monthly_budget" id="edit_monthly_budget" step="0.01" min="0" required>
              </div>
              <div class="form-group">
                <label class="form-label">Alert Threshold (%)</label>
                <input type="number" class="form-input" name="alert_threshold" id="edit_alert_threshold" min="1" max="100" required>
              </div>
              <div class="form-actions">
                <button type="submit" name="update_budget" class="btn">
                  <i class="fas fa-save"></i> Update Budget
                </button>
              </div>
            </form>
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

    // Modal functionality
    const modal = document.getElementById('editBudgetModal');
    const span = document.getElementsByClassName("close")[0];

    function editBudget(budgetId, monthlyBudget, alertThreshold) {
      document.getElementById('edit_budget_id').value = budgetId;
      document.getElementById('edit_monthly_budget').value = monthlyBudget;
      document.getElementById('edit_alert_threshold').value = alertThreshold;
      modal.style.display = "block";
    }

    span.onclick = function() {
      modal.style.display = "none";
    }

    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }

    // Add confirmation for delete actions
    document.addEventListener('DOMContentLoaded', function() {
      const deleteButtons = document.querySelectorAll('.btn-danger');
      deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
          if (!confirm('Are you sure you want to delete this budget?')) {
            e.preventDefault();
          }
        });
      });
    });
  </script>

  <!-- Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>