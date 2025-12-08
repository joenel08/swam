<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include_once("partials/_header.php"); ?>

<body>
    <div class="account-pages mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-body p-4 text-center" style="align-items:center;">
                            <a href="user_home.php" class="btn btn-primary float-left">
                                <i class="mdi mdi-keyboard-return"></i>
                            </a>
                            <div class="text-center">
                                <a href="index.html">
                                    <span><img src="\swam\assets\images\cabagan.png" alt="" height="100"></span>
                                </a>
                                <h3>Welcome <?php echo $_SESSION['user_name']; ?>!</h3>
                                <h4 class="btn btn-primary p-2">View Balance</h4>
                                <p class="text-muted mb-4">View your accumulated points and available balance for withdrawals.</p>
                            </div>

                            <?php
                            // Calculate user's points balance
                            $user_id = $_SESSION['user_id']; // Assuming current user ID is 1
                            
                            // Calculate total points earned
                            $points_query = "SELECT SUM(points) as total_points FROM user_points WHERE user_id = $user_id";
                            $points_result = $conn->query($points_query);
                            $points_row = $points_result->fetch_assoc();
                            $total_points_earned = $points_row['total_points'] ?? 0;
                            
                            // Calculate total points withdrawn (approved withdrawals only)
                            $withdrawn_query = "SELECT SUM(points_used) as total_withdrawn FROM withdrawals WHERE user_id = $user_id AND status = 'approved'";
                            $withdrawn_result = $conn->query($withdrawn_query);
                            $withdrawn_row = $withdrawn_result->fetch_assoc();
                            $total_points_withdrawn = $withdrawn_row['total_withdrawn'] ?? 0;
                            
                            // Calculate available points
                            $available_points = $total_points_earned - $total_points_withdrawn;
                            if ($available_points < 0) $available_points = 0;
                            
                            // Calculate pending withdrawals
                            $pending_query = "SELECT SUM(points_used) as total_pending FROM withdrawals WHERE user_id = $user_id AND status = 'pending'";
                            $pending_result = $conn->query($pending_query);
                            $pending_row = $pending_result->fetch_assoc();
                            $total_pending = $pending_row['total_pending'] ?? 0;
                            ?>

                            <!-- Points Summary Cards -->
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body">
                                            <h5 class="card-title text-white font-weight-bold">Total Points Earned</h5>
                                            <h2 class="display-4 text-white font-weight-bold"><?php echo $total_points_earned; ?></h2>
                                            <p class="card-text">All points from disposal</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <h5 class="card-title text-white font-weight-bold">Available Points</h5>
                                            <h2 class="display-4 text-white font-weight-bold"><?php echo $available_points; ?></h2>
                                            <p class="card-text">Ready for withdrawal</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-warning text-dark">
                                        <div class="card-body">
                                            <h5 class="card-title text-white font-weight-bold">Pending Withdrawals</h5>
                                            <h2 class="display-4 text-white font-weight-bold"><?php echo $total_pending; ?></h2>
                                            <p class="card-text">Awaiting approval</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Withdrawal Link -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h4 class="card-title">Ready to Withdraw?</h4>
                                            <p class="card-text">Use your points to get amazing items and rewards!</p>
                                            <a href="withdraw.php" class="btn btn-primary btn-lg">
                                                <i class="mdi mdi-gift-outline"></i> Go to Withdrawal Page
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Points History -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Recent Points History</h5>
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Description</th>
                                                            <th>Points</th>
                                                            <th>Type</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        // Get recent points history
                                                        $history_query = "SELECT * FROM user_points WHERE user_id = $user_id ORDER BY date_added DESC LIMIT 10";
                                                        $history_result = $conn->query($history_query);
                                                        
                                                        if ($history_result->num_rows > 0) {
                                                            while($history_row = $history_result->fetch_assoc()) {
                                                                echo "<tr>";
                                                                echo "<td>" . date('M d, Y', strtotime($history_row['date_added'])) . "</td>";
                                                                echo "<td>Waste Disposal</td>";
                                                                echo "<td>" . $history_row['points'] . "</td>";
                                                                echo "<td><span class='badge badge-success'>Earned</span></td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='4' class='text-center'>No points history found</td></tr>";
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Withdrawals -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Recent Withdrawal Requests</h5>
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Item</th>
                                                            <th>Points</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        // Get recent withdrawal requests
                                                        $withdrawal_history_query = "SELECT w.*, p.category 
                                                                                  FROM withdrawals w 
                                                                                  LEFT JOIN points_equivalent_setup p ON w.item_id = p.pes_id 
                                                                                  WHERE w.user_id = $user_id 
                                                                                  ORDER BY w.withdrawal_date DESC LIMIT 5";
                                                        $withdrawal_history_result = $conn->query($withdrawal_history_query);
                                                        
                                                        if ($withdrawal_history_result->num_rows > 0) {
                                                            while($withdrawal_row = $withdrawal_history_result->fetch_assoc()) {
                                                                $status = $withdrawal_row['status'];
                                                                $badge_class = 'secondary';
                                                                if ($status == 'approved') $badge_class = 'success';
                                                                if ($status == 'rejected') $badge_class = 'danger';
                                                                if ($status == 'pending') $badge_class = 'warning';
                                                                
                                                                echo "<tr>";
                                                                echo "<td>" . date('M d, Y', strtotime($withdrawal_row['withdrawal_date'])) . "</td>";
                                                                echo "<td>" . ($withdrawal_row['category'] ?? 'N/A') . "</td>";
                                                                echo "<td>" . $withdrawal_row['points_used'] . "</td>";
                                                                echo "<td><span class='badge badge-$badge_class'>" . ucfirst($status) . "</span></td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='4' class='text-center'>No withdrawal requests found</td></tr>";
                                                        }
                                                        
                                                        $conn->close();
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer footer-alt">
        2025 &copy; <a href="" class="text-muted">Municipality of Cabagan - SWAM: A Smart Waste Management Solutions for
            Efficient Collection and Recycling Incentives</a>
    </footer>

    <?php include_once("partials/_footerPlugins.php"); ?>
</body>
</html>