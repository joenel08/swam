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
                            <a href="user_home.php" class="btn btn-primary float-left"><i
                                    class="mdi mdi-keyboard-return"></i></a>
                            <div class="text-center">
                                <a href="index.html">
                                    <span><img src="\swam\assets\images\cabagan.png" alt="" height="100"></span>
                                </a>
                                <h3>Welcome <?php echo $_SESSION['user_name']; ?>!</h3>
                                <h4 class="bg-primary p-2 text-white">Withdraw</h4>
                                <p class="text-muted mb-4">Withdraw/Purchase based on your accumulated points. Check equivalent items you can get. Enjoy!</p>
                            </div>

                            <?php
                            // Get user's available points
                            $user_id = $_SESSION['user_id'];
                            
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
                            
                            echo "<div class='alert alert-info'>";
                            echo "<h4>Your Available Points: " . $available_points . "</h4>";
                            echo "<small>Total Earned: " . $total_points_earned . " - Total Withdrawn: " . $total_points_withdrawn . " = Available: " . $available_points . "</small>";
                            echo "</div>";
                            
                            // Display withdrawal requests history
                            displayWithdrawalRequests($conn, $user_id);
                            
                            // Get points equivalent setup
                            $equivalent_query = "SELECT * FROM points_equivalent_setup ORDER BY points_equivalent ASC";
                            $equivalent_result = $conn->query($equivalent_query);
                            
                            if ($equivalent_result->num_rows > 0) {
                                echo "<h5 class='mt-4'>Items You Can Withdraw:</h5>";
                                echo "<div class='table-responsive'>";
                                echo "<table class='table table-striped'>";
                                echo "<thead><tr><th>Item</th><th>Worth</th><th>Points Required</th><th>Action</th></tr></thead>";
                                echo "<tbody>";
                                
                                while($equivalent_row = $equivalent_result->fetch_assoc()) {
                                    $pes_id = $equivalent_row['pes_id'];
                                    $category = $equivalent_row['category'];
                                    $worth = $equivalent_row['worth'];
                                    $points_required = $equivalent_row['points_equivalent'];
                                    
                                    echo "<tr>";
                                    echo "<td>" . $category . "</td>";
                                    echo "<td>" . $worth . "</td>";
                                    echo "<td>" . $points_required . "</td>";
                                    
                                    if ($available_points >= $points_required) {
                                        echo "<td><button class='btn btn-success btn-sm' onclick='withdrawItem(" . $pes_id . ", " . $points_required . ", \"" . $category . "\", " . $worth . ")'>Withdraw</button></td>";
                                    } else {
                                        echo "<td><span class='badge badge-warning'>Insufficient Points</span></td>";
                                    }
                                    
                                    echo "</tr>";
                                }
                                
                                echo "</tbody>";
                                echo "</table>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning'>No withdrawal items available.</div>";
                            }
                            
                            // Show waste categories and their points
                            $waste_query = "SELECT * FROM price_equivalent_setup";
                            $waste_result = $conn->query($waste_query);
                            
                            if ($waste_result->num_rows > 0) {
                                echo "<h5 class='mt-4'>Waste Categories and Points:</h5>";
                                echo "<div class='table-responsive'>";
                                echo "<table class='table table-striped'>";
                                echo "<thead><tr><th>Waste Category</th><th>Points per Item</th></tr></thead>";
                                echo "<tbody>";
                                
                                while($waste_row = $waste_result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $waste_row['waste_category'] . "</td>";
                                    echo "<td>" . $waste_row['points_equivalent'] . "</td>";
                                    echo "</tr>";
                                }
                                
                                echo "</tbody>";
                                echo "</table>";
                                echo "</div>";
                            }
                            
                            $conn->close();
                            
                            // Function to display withdrawal requests
                            function displayWithdrawalRequests($conn, $user_id) {
                                $withdrawal_query = "SELECT w.*, p.category, p.worth 
                                                    FROM withdrawals w 
                                                    LEFT JOIN points_equivalent_setup p ON w.item_id = p.pes_id 
                                                    WHERE w.user_id = $user_id 
                                                    ORDER BY w.withdrawal_date DESC";
                                $withdrawal_result = $conn->query($withdrawal_query);
                                
                                if ($withdrawal_result->num_rows > 0) {
                                    echo "<h5 class='mt-4'>Your Withdrawal Requests:</h5>";
                                    echo "<div class='table-responsive'>";
                                    echo "<table class='table table-striped'>";
                                    echo "<thead><tr><th>Item</th><th>Worth</th><th>Points Used</th><th>Date Requested</th><th>Status</th></tr></thead>";
                                    echo "<tbody>";
                                    
                                    while($withdrawal_row = $withdrawal_result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $withdrawal_row['category'] . "</td>";
                                        echo "<td>" . $withdrawal_row['worth'] . "</td>";
                                        echo "<td>" . $withdrawal_row['points_used'] . "</td>";
                                        echo "<td>" . date('M d, Y h:i A', strtotime($withdrawal_row['withdrawal_date'])) . "</td>";
                                        
                                        // Status badge with different colors
                                        $status = $withdrawal_row['status'];
                                        $badge_class = 'secondary';
                                        if ($status == 'approved') $badge_class = 'success';
                                        if ($status == 'rejected') $badge_class = 'danger';
                                        if ($status == 'pending') $badge_class = 'warning';
                                        
                                        echo "<td><span class='badge badge-$badge_class'>" . ucfirst($status) . "</span></td>";
                                        echo "</tr>";
                                    }
                                    
                                    echo "</tbody>";
                                    echo "</table>";
                                    echo "</div>";
                                } else {
                                    echo "<div class='alert alert-info'>You haven't made any withdrawal requests yet.</div>";
                                }
                            }
                            ?>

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
    
    <script>
        function withdrawItem(itemId, pointsRequired, itemName, itemWorth) {
            Swal.fire({
                title: 'Confirm Withdrawal',
                html: `<div class="text-left">
                          <p><strong>Item:</strong> ${itemName}</p>
                          <p><strong>Worth:</strong> ${itemWorth}</p>
                          <p><strong>Points Required:</strong> ${pointsRequired}</p>
                          <p class="text-muted">Your withdrawal request will be processed and we will contact you using your registered information.</p>
                       </div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Withdraw Now',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    processWithdrawal(itemId, pointsRequired, itemName);
                }
            });
        }
        
        function processWithdrawal(itemId, pointsRequired, itemName) {
            // Show loading state
            Swal.fire({
                title: 'Processing...',
                text: 'Please wait while we process your withdrawal',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // AJAX request to process withdrawal
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'process_withdrawal.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        const response = JSON.parse(xhr.responseText);
                        
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                html: `<div class="text-center">
                                          <p>Your withdrawal request for <strong>${itemName}</strong> has been submitted successfully!</p>
                                          <p class="text-muted">We will contact you shortly using your registered information.</p>
                                       </div>`,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'There was an error processing your request. Please try again.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                }
            };
            
            xhr.send(`item_id=${itemId}&points_used=${pointsRequired}`);
        }
    </script>
</body>
</html>