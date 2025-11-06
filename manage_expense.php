<?php
include("session.php");

// Get the selected sorting option from the form
$selectedSort = isset($_GET['sort']) ? $_GET['sort'] : 'none';

// Modify the SQL query based on the selected sorting option
$sortColumn = '';
switch ($selectedSort) {
    case 'month':
        $sortColumn = 'transaction_date';
        break;
    case 'category':
        $sortColumn = 'category_name';
        break;
    case 'none':
    default:
        $sortColumn = 'transaction_id DESC'; // Sort by ID in descending order (recently added)
        break;
}

$orderByClause = $sortColumn ? "ORDER BY $sortColumn" : '';

// Perform the SQL query with the sorting - using JOIN with categories table
$exp_fetched = mysqli_query($con, "SELECT t.*, c.category_name 
                                  FROM transactions t 
                                  JOIN categories c ON t.category_id = c.category_id 
                                  WHERE t.user_id = '$userid' AND t.transaction_type = 'expense' 
                                  $orderByClause");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Expenses - Expense Tracker</title>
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

    /* Content Area */
    .content-area {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .filter-section {
      background: white;
      border-radius: 16px;
      padding: 1.5rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      margin-bottom: 1.5rem;
    }

    .form-group {
      margin-bottom: 0;
    }

    .form-label {
      display: block;
      font-weight: 500;
      color: #555;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }

    .form-select {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 2px solid #e2e8f0;
      border-radius: 12px;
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

    /* Table Styling */
    .table-container {
      background: white;
      border-radius: 16px;
      padding: 1.5rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      flex: 1;
      overflow: hidden;
    }

    .amount-table {
      width: 100%;
      border-collapse: collapse;
    }

    .amount-table thead {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    }

    .amount-table th {
      padding: 1rem;
      text-align: center;
      font-weight: 600;
      color: #555;
      font-size: 0.9rem;
      border-bottom: 2px solid #e2e8f0;
    }

    .amount-table td {
      padding: 1rem;
      text-align: center;
      border-bottom: 1px solid #f1f3f4;
      font-size: 0.9rem;
    }

    .amount-table tbody tr {
      transition: all 0.3s ease;
    }

    .amount-table tbody tr:hover {
      background-color: #f8f9fa;
      transform: translateY(-1px);
    }

    .amount-cell {
      font-weight: 600;
      color: #ff7b54;
    }

    .category-cell {
      background: rgba(181, 222, 255, 0.2);
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 500;
      color: #333;
    }

    .description-cell {
      max-width: 200px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .action-cell {
      display: flex;
      gap: 0.5rem;
      justify-content: center;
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
      
      .header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
      }

      .amount-table {
        display: block;
        overflow-x: auto;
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
        <a href="manage_expense.php" class="nav-item active">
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
        <h1 class="page-title">Manage Expenses</h1>
        <a href="add_expense.php" class="btn">
          <i class="fas fa-plus-circle"></i>Add New
        </a>
      </div>

      <div class="content-area">
        <!-- Filter Section -->
        <div class="filter-section">
          <form method="GET" action="">
            <div class="form-group">
              <label for="sort" class="form-label">Sort Expenses By:</label>
              <select class="form-select" id="sort" name="sort" onchange="this.form.submit()">
                <option value="none" <?php if ($selectedSort === 'none') echo 'selected'; ?>>Recently Added</option>
                <option value="month" <?php if ($selectedSort === 'month') echo 'selected'; ?>>Date</option>
                <option value="category" <?php if ($selectedSort === 'category') echo 'selected'; ?>>Category</option>
              </select>
            </div>
          </form>
        </div>

        <!-- Expenses Table -->
        <div class="table-container">
          <?php if (mysqli_num_rows($exp_fetched) > 0): ?>
            <table class="amount-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Date</th>
                  <th>Amount</th>
                  <th>Category</th>
                  <th>Description</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $count=1; while ($row = mysqli_fetch_array($exp_fetched)) { ?>
                  <tr>
                    <td><?php echo $count;?></td>
                    <td><?php echo date('M j, Y', strtotime($row['transaction_date'])); ?></td>
                    <td class="amount-cell">₹<?php echo $row['amount']; ?></td>
                    <td>
                      <span class="category-cell"><?php echo $row['category_name']; ?></span>
                    </td>
                    <td class="description-cell" title="<?php echo htmlspecialchars($row['description']); ?>">
                      <?php echo $row['description'] ? htmlspecialchars($row['description']) : '-'; ?>
                    </td>
                    <td class="action-cell">
                      <a href="add_expense.php?edit=<?php echo $row['transaction_id']; ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit"></i>Edit
                      </a>
                      <a href="add_expense.php?delete=<?php echo $row['transaction_id']; ?>" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i>Delete
                      </a>
                    </td>
                  </tr>
                <?php $count++; } ?>
              </tbody>
            </table>
          <?php else: ?>
            <div class="empty-state">
              <i class="fas fa-receipt"></i>
              <h3>No Expenses Found</h3>
              <p>You haven't added any expenses yet. Start tracking your spending!</p>
              <a href="add_expense.php" class="btn" style="margin-top: 1rem;">
                <i class="fas fa-plus-circle"></i>Add Your First Expense
              </a>
            </div>
          <?php endif; ?>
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

    // Add confirmation for delete actions
    document.addEventListener('DOMContentLoaded', function() {
      const deleteButtons = document.querySelectorAll('.btn-danger');
      deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
          if (!confirm('Are you sure you want to delete this expense?')) {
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