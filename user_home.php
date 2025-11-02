<?php 
session_start();
// $_SESSION['user_id'] = 1;
// $_SESSION['user_name'] = 'Ike C. Tapitan' ;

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
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card">

                        <div class="card-body p-4 text-center" style="align-items:center;">

                            <div class="text-center">
                                <a href="index.php">
                                    <!-- <span><img src="assets\images\logo-dark.png" alt="" height="22"></span> -->
                                    <span><img src="\swam\assets\images\cabagan.png" alt="" height="100"></span>
                                </a>
                                <h3>Welcome <?php echo $_SESSION['user_name']; ?>!</h3>
                                <p class="text-muted mb-4 mt-3">Select one of the available action buttons below to
                                    proceed with your desired task.</p>
                            </div>

                            <!-- <form action="" id="rfid_tap"> -->
                               

                                <div class="form-group mb-0 text-center">
                                 
                                    <a href="earn_points.php" class="btn btn-primary btn-block action-btn">Earn Points</a>
                                    <a href="view_balance.php" class="btn btn-warning btn-block action-btn">View
                                        Balance</a>
                                         <a href="withdraw.php" class="btn btn-success btn-block action-btn">Withdraw</a> <br>
                                         <a href="ajax.php?action=logout" class="mt-3"><i class="mdi mdi-logout"></i> Log-out</a>
                        
                                </div>


                            <!-- </form> -->
                        </div> <!-- end card-body -->
                    </div>
               
                    <!-- end row -->

                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->


    <footer class="footer footer-alt">
        2025 &copy; <a href="" class="text-muted">Municipality of Cabagan - SWAM: A Smart Waste Management Solutions for
            Efficient Collection and Recycling Incentives</a>
    </footer>

    <?php include_once("partials/_footerPlugins.php"); ?>

</body>

</html>