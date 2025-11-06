<?php
include("session.php");

// Handle form submissions
if (isset($_POST['add_income'])) {
    $amount = $_POST['amount'];
    $income_date = $_POST['income_date'];
    $source = $_POST['source'];
    $description = $_POST['description'];
    $income_type = $_POST['income_type'] ?? 'salary';
    
    $sql = "INSERT INTO income (user_id, amount, income_date, source, description, income_type) 
            VALUES ('$userid', '$amount', '$income_date', '$source', '$description', '$income_type')";
    mysqli_query($con, $sql);
}

if (isset($_GET['delete_income'])) {
    $income_id = $_GET['delete_income'];
    $sql = "DELETE FROM income WHERE income_id = '$income_id' AND user_id = '$userid'";
    mysqli_query($con, $sql);
}

// Get user income
$income_query = "SELECT * FROM income WHERE user_id = '$userid' ORDER BY income_date DESC";
$income_result = mysqli_query($con, $income_query);

// Get total income
$total_income_query = "SELECT SUM(amount) as total FROM income WHERE user_id = '$userid'";
$total_income = mysqli_fetch_assoc(mysqli_query($con, $total_income_query))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Income Management - Expense Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <!-- Your existing sidebar -->
        <?php include("sidebar.php"); ?>
        
        <div class="main-content">
            <div class="header">
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Income Management</h1>
                <a href="index.php" class="btn">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

            <div class="content-area">
                <!-- Income Stats -->
                <div class="budget-stats">
                    <div class="stat-card">
                        <h3>₹<?php echo number_format($total_income, 2); ?></h3>
                        <p>Total Income</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo mysqli_num_rows($income_result); ?></h3>
                        <p>Income Records</p>
                    </div>
                </div>

                <!-- Add Income Form -->
                <div class="card">
                    <h3 style="margin-bottom: 1rem; color: #333;">
                        <i class="fas fa-plus-circle"></i> Add New Income
                    </h3>
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label class="form-label">Amount (₹)</label>
                                    <input type="number" class="form-input" name="amount" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label class="form-label">Date</label>
                                    <input type="date" class="form-input" name="income_date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label class="form-label">Source</label>
                                    <input type="text" class="form-input" name="source" placeholder="Salary, Freelance, etc." required>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label class="form-label">Income Type</label>
                                    <select class="form-select" name="income_type">
                                        <option value="salary">Salary</option>
                                        <option value="freelance">Freelance</option>
                                        <option value="business">Business</option>
                                        <option value="investment">Investment</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea class="form-textarea" name="description" placeholder="Additional details about this income"></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="submit" name="add_income" class="btn">
                                <i class="fas fa-plus-circle"></i> Add Income
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Income List -->
                <div class="card">
                    <h3 style="margin-bottom: 1rem; color: #333;">
                        <i class="fas fa-money-bill-wave"></i> Income History
                    </h3>
                    <?php if(mysqli_num_rows($income_result) > 0): ?>
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Source</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($income = mysqli_fetch_assoc($income_result)): ?>
                                    <tr>
                                        <td><?php echo date('M j, Y', strtotime($income['income_date'])); ?></td>
                                        <td><span class="period-cell"><?php echo $income['source']; ?></span></td>
                                        <td><span class="badge"><?php echo ucfirst($income['income_type']); ?></span></td>
                                        <td class="amount-cell">₹<?php echo number_format($income['amount'], 2); ?></td>
                                        <td><?php echo $income['description'] ?: '-'; ?></td>
                                        <td>
                                            <a href="?delete_income=<?php echo $income['income_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this income record?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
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
            </div>
        </div>
    </div>
</body>
</html>