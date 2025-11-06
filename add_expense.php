<?php
include("session.php");
$update = false;
$del = false;
$amount = "";
$transaction_date = date("Y-m-d");
$category_id = "";
$description = "";

if (isset($_POST['add'])) {
    $amount = $_POST['amount'];
    $transaction_date = $_POST['transaction_date'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];

    // Insert into transactions table with transaction_type = 'expense'
    $sql = "INSERT INTO transactions (user_id, category_id, amount, transaction_type, transaction_date, description) 
            VALUES ('$userid', '$category_id', '$amount', 'expense', '$transaction_date', '$description')";
    $result = mysqli_query($con, $sql) or die("Something Went Wrong!");
    header('location: add_expense.php');
}

if (isset($_POST['update'])) {
    $id = $_GET['edit'];
    $amount = $_POST['amount'];
    $transaction_date = $_POST['transaction_date'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];

    $sql = "UPDATE transactions SET amount='$amount', transaction_date='$transaction_date', category_id='$category_id', description='$description' 
            WHERE user_id='$userid' AND transaction_id='$id' AND transaction_type='expense'";
    if (mysqli_query($con, $sql)) {
        echo "Records were updated successfully.";
    } else {
        echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
    }
    header('location: manage_expense.php');
}

if (isset($_POST['delete'])) {
    $id = $_GET['delete'];
    $amount = $_POST['amount'];
    $transaction_date = $_POST['transaction_date'];
    $category_id = $_POST['category_id'];

    $sql = "DELETE FROM transactions WHERE user_id='$userid' AND transaction_id='$id' AND transaction_type='expense'";
    if (mysqli_query($con, $sql)) {
        echo "Records were updated successfully.";
    } else {
        echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
    }
    header('location: manage_expense.php');
}

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update = true;
    $record = mysqli_query($con, "SELECT * FROM transactions WHERE user_id='$userid' AND transaction_id=$id AND transaction_type='expense'");
    if (mysqli_num_rows($record) == 1) {
        $n = mysqli_fetch_array($record);
        $amount = $n['amount'];
        $transaction_date = $n['transaction_date'];
        $category_id = $n['category_id'];
        $description = $n['description'];
    } else {
        echo ("WARNING: AUTHORIZATION ERROR: Trying to Access Unauthorized data");
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $del = true;
    $record = mysqli_query($con, "SELECT * FROM transactions WHERE user_id='$userid' AND transaction_id=$id AND transaction_type='expense'");

    if (mysqli_num_rows($record) == 1) {
        $n = mysqli_fetch_array($record);
        $amount = $n['amount'];
        $transaction_date = $n['transaction_date'];
        $category_id = $n['category_id'];
        $description = $n['description'];
    } else {
        echo ("WARNING: AUTHORIZATION ERROR: Trying to Access Unauthorized data");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Expense - Expense Tracker</title>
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

    .btn-warning {
      background: linear-gradient(135deg, #ffb74d, #ffa726);
    }

    .btn-danger {
      background: linear-gradient(135deg, #ff6b6b, #ff5252);
    }

    /* Form Container */
    .form-container {
      flex: 1;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding-top: 1rem;
    }

    .form-card {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      border: none;
      width: 100%;
      max-width: 420px;
    }

    .form-title {
      font-size: 1.5rem;
      font-weight: 600;
      color: #333;
      margin-bottom: 0.5rem;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .form-subtitle {
      color: #666;
      text-align: center;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
    }

    .form-group {
      margin-bottom: 1.25rem;
    }

    .form-label {
      display: block;
      font-weight: 500;
      color: #555;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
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
      transform: translateY(-1px);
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
      transform: translateY(-1px);
    }

    .form-textarea {
      width: 100%;
      padding: 0.875rem 1rem;
      border: 2px solid #e2e8f0;
      border-radius: 14px;
      font-size: 0.9rem;
      resize: vertical;
      min-height: 90px;
      font-family: 'Poppins', sans-serif;
      transition: all 0.3s ease;
    }

    .form-textarea:focus {
      outline: none;
      border-color: #ff7b54;
      box-shadow: 0 0 0 3px rgba(255, 123, 84, 0.1);
      transform: translateY(-1px);
    }

    .form-actions {
      display: flex;
      gap: 0.75rem;
      justify-content: center;
      margin-top: 1.5rem;
    }

    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      font-size: 1.25rem;
      color: #64748b;
      cursor: pointer;
    }

    .input-icon {
      position: relative;
    }

    .input-icon i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #999;
      font-size: 0.9rem;
    }

    .input-icon .form-input,
    .input-icon .form-select {
      padding-left: 2.5rem;
    }

    .input-icon .form-textarea {
      padding-left: 2.5rem;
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
      
      .form-card {
        padding: 1.5rem;
        margin: 0.5rem 0;
        max-width: 100%;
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
        <a href="add_expense.php" class="nav-item active">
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
        <h1 class="page-title">Add Expense</h1>
        <a href="manage_expense.php" class="btn">
          <i class="fas fa-list"></i>View All
        </a>
      </div>

      <div class="form-container">
        <div class="form-card">
          <h2 class="form-title">
            <?php if ($update == true): ?>
              <i class="fas fa-edit"></i> Edit Expense
            <?php elseif ($del == true): ?>
              <i class="fas fa-trash"></i> Delete Expense
            <?php else: ?>
              <i class="fas fa-plus-circle"></i> Add Expense
            <?php endif; ?>
          </h2>
          <p class="form-subtitle">
            <?php if ($update == true): ?>
              Update your expense details
            <?php elseif ($del == true): ?>
              Confirm deletion of this expense
            <?php else: ?>
              Enter your expense details
            <?php endif; ?>
          </p>

          <form action="" method="POST">
            <div class="form-group input-icon">
              <i class="fas fa-rupee-sign"></i>
              <label for="amount" class="form-label">Amount</label>
              <input type="number" class="form-input" value="<?php echo $amount; ?>" id="amount" name="amount" placeholder="0.00" required step="0.01">
            </div>
            
            <div class="form-group input-icon">
              <i class="fas fa-calendar"></i>
              <label for="transaction_date" class="form-label">Date</label>
              <input type="date" class="form-input" value="<?php echo $transaction_date; ?>" name="transaction_date" id="transaction_date" required>
            </div>
            
            <div class="form-group input-icon">
              <i class="fas fa-tags"></i>
              <label for="category_id" class="form-label">Category</label>
              <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Choose a category</option>
                <?php
                // Get only expense categories from the categories table
                $categories_query = "SELECT * FROM categories WHERE category_type = 'expense'";
                $categories_result = mysqli_query($con, $categories_query);

                while ($row = mysqli_fetch_assoc($categories_result)) {
                    $category_id_val = $row['category_id'];
                    $category_name = $row['category_name'];
                    $selected = ($category_id_val == $category_id) ? 'selected' : '';
                    echo "<option value=\"$category_id_val\" $selected>$category_name</option>";
                }
                ?>
              </select>
            </div>
            
            <div class="form-group input-icon">
              <i class="fas fa-sticky-note"></i>
              <label for="description" class="form-label">Description</label>
              <textarea class="form-textarea" id="description" name="description" placeholder="Add a note about this expense..."><?php echo $description; ?></textarea>
            </div>

            <div class="form-actions">
              <?php if ($update == true) : ?>
                <button class="btn btn-warning" type="submit" name="update">
                  <i class="fas fa-sync-alt"></i>Update
                </button>
                <a href="add_expense.php" class="btn" style="background: linear-gradient(135deg, #6c757d, #868e96);">
                  <i class="fas fa-times"></i>Cancel
                </a>
              <?php elseif ($del == true) : ?>
                <button class="btn btn-danger" type="submit" name="delete">
                  <i class="fas fa-trash"></i>Delete
                </button>
                <a href="add_expense.php" class="btn" style="background: linear-gradient(135deg, #6c757d, #868e96);">
                  <i class="fas fa-times"></i>Cancel
                </a>
              <?php else : ?>
                <button type="submit" name="add" class="btn">
                  <i class="fas fa-plus-circle"></i>Add Expense
                </button>
              <?php endif ?>
            </div>
          </form>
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

    // Focus on amount field when page loads for new expenses
    <?php if (!$update && !$del): ?>
      document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('amount').focus();
      });
    <?php endif; ?>
  </script>

  <!-- Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>