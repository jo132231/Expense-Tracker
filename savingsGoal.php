<?php
include("session.php");

// Handle form submissions
if (isset($_POST['add_savings'])) {
    $savings_name = $_POST['savings_name'];
    $target_amount = $_POST['target_amount'];
    $target_date = $_POST['target_date'];
    
    $sql = "INSERT INTO savings (user_id, savings_name, target_amount, target_date) 
            VALUES ('$userid', '$savings_name', '$target_amount', '$target_date')";
    mysqli_query($con, $sql);
}

if (isset($_POST['add_to_savings'])) {
    $savings_id = $_POST['savings_id'];
    $amount = $_POST['amount'];
    
    $sql = "UPDATE savings SET current_amount = current_amount + $amount WHERE savings_id = '$savings_id' AND user_id = '$userid'";
    mysqli_query($con, $sql);
}

if (isset($_GET['delete_savings'])) {
    $savings_id = $_GET['delete_savings'];
    $sql = "DELETE FROM savings WHERE savings_id = '$savings_id' AND user_id = '$userid'";
    mysqli_query($con, $sql);
}

// Get user savings
$savings_query = "SELECT * FROM savings WHERE user_id = '$userid' ORDER BY created_at DESC";
$savings_result = mysqli_query($con, $savings_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Savings Goals - Expense Tracker</title>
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

    .btn-danger {
      background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
    }

    .btn-success {
      background: linear-gradient(135deg, #81c784, #4caf50);
    }

    .btn-sm {
      padding: 8px 16px;
      font-size: 0.9rem;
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

    /* Savings Cards */
    .savings-card {
      background: white;
      border-radius: 16px;
      padding: 1.5rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      margin-bottom: 1rem;
      border-left: 4px solid #81c784;
      transition: transform 0.3s ease;
    }

    .savings-card:hover {
      transform: translateY(-2px);
    }

    .progress {
      height: 8px;
      background-color: #ffe0b2;
      border-radius: 10px;
      overflow: hidden;
      margin: 10px 0;
    }

    .progress-bar {
      height: 8px;
      background: linear-gradient(135deg, #81c784, #4caf50);
      border-radius: 10px;
      transition: width 0.3s ease;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin: 1rem 0;
    }

    .stat-item {
      text-align: center;
      padding: 1rem;
      background: #f8f9fa;
      border-radius: 12px;
    }

    .stat-value {
      font-size: 1.5rem;
      font-weight: 600;
      color: #ff7b54;
      margin-bottom: 0.25rem;
    }

    .stat-label {
      color: #666;
      font-size: 0.9rem;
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
      
      .stats-grid {
        grid-template-columns: 1fr;
      }
      
      .form-actions {
        flex-direction: column;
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
        <a href="savings.php" class="nav-item active">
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
        <h1 class="page-title">Savings Goals</h1>
        <a href="index.php" class="btn">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
      </div>

      <!-- Create New Savings Goal -->
      <div class="card">
        <h3 style="margin-bottom: 1rem; color: #333;">
          <i class="fas fa-bullseye"></i> Create New Savings Goal
        </h3>
        <form method="POST" action="">
          <div class="row">
            <div class="col">
              <div class="form-group">
                <label class="form-label">Goal Name</label>
                <input type="text" class="form-input" name="savings_name" placeholder="Emergency Fund, Vacation, etc." required>
              </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="form-label">Target Amount (₹)</label>
                <input type="number" class="form-input" name="target_amount" step="0.01" min="0" required>
              </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="form-label">Target Date</label>
                <input type="date" class="form-input" name="target_date" required>
              </div>
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" name="add_savings" class="btn btn-success">
              <i class="fas fa-bullseye"></i> Create Goal
            </button>
          </div>
        </form>
      </div>

      <!-- Add to Savings -->
      <?php if(mysqli_num_rows($savings_result) > 0): ?>
      <div class="card">
        <h3 style="margin-bottom: 1rem; color: #333;">
          <i class="fas fa-piggy-bank"></i> Add to Savings
        </h3>
        <form method="POST" action="">
          <div class="row">
            <div class="col">
              <div class="form-group">
                <label class="form-label">Select Goal</label>
                <select class="form-select" name="savings_id" required>
                  <option value="">Choose a goal</option>
                  <?php 
                  mysqli_data_seek($savings_result, 0);
                  while($savings = mysqli_fetch_assoc($savings_result)): 
                    if($savings['status'] == 'active'):
                  ?>
                    <option value="<?php echo $savings['savings_id']; ?>">
                      <?php echo $savings['savings_name']; ?> (₹<?php echo $savings['current_amount']; ?>/₹<?php echo $savings['target_amount']; ?>)
                    </option>
                  <?php 
                    endif;
                  endwhile; 
                  ?>
                </select>
              </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="form-label">Amount to Add (₹)</label>
                <input type="number" class="form-input" name="amount" step="0.01" min="0" required>
              </div>
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" name="add_to_savings" class="btn">
              <i class="fas fa-plus"></i> Add to Savings
            </button>
          </div>
        </form>
      </div>
      <?php endif; ?>

      <!-- Your Savings Goals -->
      <div class="card">
        <h3 style="margin-bottom: 1rem; color: #333;">
          <i class="fas fa-trophy"></i> Your Savings Goals
        </h3>
        <?php if(mysqli_num_rows($savings_result) > 0): ?>
          <?php 
          mysqli_data_seek($savings_result, 0);
          while($savings = mysqli_fetch_assoc($savings_result)): 
            $percentage = ($savings['current_amount'] / $savings['target_amount']) * 100;
            $days_remaining = ceil((strtotime($savings['target_date']) - time()) / (60 * 60 * 24));
          ?>
            <div class="savings-card">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <div>
                  <h4 style="color: #333; margin-bottom: 0.5rem;"><?php echo $savings['savings_name']; ?></h4>
                  <p style="color: #666; font-size: 0.9rem;">
                    Target: ₹<?php echo number_format($savings['target_amount'], 2); ?> • 
                    Due: <?php echo date('M j, Y', strtotime($savings['target_date'])); ?>
                    <?php if($days_remaining > 0): ?>
                      • <?php echo $days_remaining; ?> days left
                    <?php endif; ?>
                  </p>
                </div>
                <a href="?delete_savings=<?php echo $savings['savings_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this savings goal?')">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
              
              <div class="stats-grid">
                <div class="stat-item">
                  <div class="stat-value" style="color: #81c784;">₹<?php echo number_format($savings['current_amount'], 2); ?></div>
                  <div class="stat-label">Saved</div>
                </div>
                <div class="stat-item">
                  <div class="stat-value" style="color: #ff7b54;">₹<?php echo number_format($savings['target_amount'] - $savings['current_amount'], 2); ?></div>
                  <div class="stat-label">Remaining</div>
                </div>
                <div class="stat-item">
                  <div class="stat-value" style="color: #64b5f6;"><?php echo number_format($percentage, 1); ?>%</div>
                  <div class="stat-label">Complete</div>
                </div>
              </div>
              
              <div class="progress">
                <div class="progress-bar" style="width: <?php echo min($percentage, 100); ?>%"></div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="empty-state">
            <i class="fas fa-trophy"></i>
            <h3>No Savings Goals</h3>
            <p>Start by creating your first savings goal above!</p>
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
  </script>

  <!-- Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>