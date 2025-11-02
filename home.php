<?php
// Start session
session_start();

// Include database connection
include 'db_connect.php';

// If RFID parameter is provided, process as API
if (isset($_GET['rfid']) || isset($_POST['rfid'])) {
    // Set JSON headers only for API calls
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST');
    
    $rfid = isset($_GET['rfid']) ? $_GET['rfid'] : $_POST['rfid'];
    $rfid = $conn->real_escape_string(trim($rfid)); // Fixed: use $conn instead of $this->db
    
    // Check RFID in database
    $qry = $conn->query("SELECT * FROM user_list WHERE rfid_no = '$rfid' AND userStatus = 1");

    if ($qry && $qry->num_rows > 0) {
        $user = $qry->fetch_assoc();

        // Save session for user
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['firstname'] . " " . $user['middlename'] . " " . $user['lastname'] . " " . $user['extname'];

        echo json_encode([
            "success" => true,
            "valid" => true,
            "message" => "RFID recognized",
            "user" => [
                "id" => $user['id'],
                "name" => $_SESSION['user_name'],
                "email" => $user['email']
            ],
            "redirect_url" => "user_home.php"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "valid" => false,
            "message" => "RFID not found or user not active."
        ]);
    }
    exit; // Stop execution after API response
}else{

// If no RFID parameter, show the normal HTML page
// Don't set any headers here - let the browser detect HTML automatically
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once("partials/_header.php"); ?>
<style>
    .bin-wrapper {
        width: 100px;
        height: 170px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        animation: wiggle 1s infinite alternate ease-in-out;
        margin: auto !important;
    }

    .bin-lid {
        width: 120px;
        height: 15px;
        background: gray;
        top: -10px;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 10px 10px 0 0;
        z-index: 3;
        margin-bottom: 3px;
    }

    .bin-lid-top {
        margin-bottom: 3px;
        width: 60px;
        height: 10px;
        background: gray;
        top: -25px;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 50px 50px 0 0;
        z-index: 4;
    }

    .bin-container {
        position: relative;
        height: 140px;
        width: 100px;
        background: gray;
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 20px;
        overflow: hidden;
        clip-path: polygon(0% 0%, 100% 0%, 90% 100%, 10% 100%);
    }

    @keyframes wiggle {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(3deg); }
        50% { transform: rotate(-3deg); }
        75% { transform: rotate(2deg); }
    }

    .bin-lid, .bin-lid-top {
        animation: wiggle 1s infinite alternate ease-in-out;
    }

    .bin-lines {
        width: 60%;
        height: 80px;
        display: flex;
        justify-content: space-between;
        position: absolute;
        top: 30px;
        z-index: 2;
    }

    .bin-lines div {
        width: 8px;
        height: 100%;
        background: white;
        border-radius: 5px;
    }

    .trash {
        position: absolute;
        bottom: 0;
        width: 100%;
        height: 0%;
        background: gray;
        align-items: center;
        justify-content: center;
        transition: height 0.5s ease-in-out, background 0.5s ease-in-out;
        border-radius: 0 0 10px 10px;
        z-index: 1;
        margin: auto !important;
    }

    .status {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
    }

    .qrcode-top-left {
        position: absolute;
        top: 10px;
        left: 10px;
        text-align: left;
        max-width: 200px;
    }
    
    /* API Status Indicator */
    .api-status {
        position: fixed;
        top: 10px;
        right: 10px;
        background: #28a745;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        z-index: 1000;
    }
</style>

<body>
    <div class="api-status">API Ready</div>
    
    <div class="account-pages mt-2 mb-5">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <!-- Floating QR code and text -->
                    <div class="qrcode-top-left">
                        <div class="text-center">
                            <div class="card">
                                <div class="card-body">
                                    <img src="assets/images/User Form.png" class="img-fluid" width="70" alt="">
                                    <p class="m-0 p-0">Don't have an RFID yet? Register now by scanning the qrcode.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center w-50 m-auto">
                        <a href="index.html">
                            <span><img src="/swam/assets/images/cabagan.png" alt="" height="100"></span>
                        </a>
                        <p class="text-primary mt-2 h4 p-0 d-flex align-items-center justify-content-center">
                            <i class="far fa-address-card fa-2x"></i>&nbsp;Tap your RFID to continue
                        </p>
                        <p class="m-0 p-0 text-center text-muted">
                            When you tap your RFID card you will be redirected to your account and you may choose your desired action (View Balance, Earn Points and Withdraw Points)
                        </p>
                        
                        <!-- API Endpoint Info -->
                        <div class="mt-3 p-3 bg-light rounded">
                            <small class="text-muted">
                                <strong>API Endpoint:</strong> <?php echo $_SERVER['PHP_SELF']; ?>?rfid=YOUR_RFID_CODE<br>
                                <strong>Methods:</strong> GET or POST
                            </small>
                        </div>
                    </div>
                    <hr>
                    <h3 class="text-muted text-center">Current Trash Bin Status</h3>
                    <p class="text-muted text-center" id="liveDateTime">Loading...</p>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Metal Bin</h5>
                                    <div class="bin-wrapper">
                                        <div class="bin-lid-top"></div>
                                        <div class="bin-lid"></div>
                                        <div class="bin-container">
                                            <div class="bin-lines">
                                                <div></div>
                                                <div></div>
                                                <div></div>
                                            </div>
                                            <div class="trash" id="trash-metal"></div>
                                        </div>
                                    </div>
                                    <div class="status" id="status-metal">Loading...</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Non-Metal Bin</h5>
                                    <div class="bin-wrapper">
                                        <div class="bin-lid-top"></div>
                                        <div class="bin-lid"></div>
                                        <div class="bin-container">
                                            <div class="bin-lines">
                                                <div></div>
                                                <div></div>
                                                <div></div>
                                            </div>
                                            <div class="trash" id="trash-nonmetal"></div>
                                        </div>
                                    </div>
                                    <div class="status" id="status-nonmetal">Loading...</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Plastic Bottle Bin</h5>
                                    <div class="bin-wrapper">
                                        <div class="bin-lid-top"></div>
                                        <div class="bin-lid"></div>
                                        <div class="bin-container">
                                            <div class="bin-lines">
                                                <div></div>
                                                <div></div>
                                                <div></div>
                                            </div>
                                            <div class="trash" id="trash-plastic"></div>
                                        </div>
                                    </div>
                                    <div class="status" id="status-plastic">Loading...</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer footer-alt">
        2025 &copy; <a href="" class="text-muted">Municipality of Cabagan - SWAM: A Smart Waste Management Solutions for Efficient Collection and Recycling Incentives</a>
    </footer>

    <?php include_once("partials/_footerPlugins.php"); ?>
    
    <script>
        function updateDateTime() {
            const now = new Date();
            const formattedDateTime = now.toLocaleString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('liveDateTime').innerText = formattedDateTime;
        }

        updateDateTime();
        setInterval(updateDateTime, 1000);

        async function fetchBinStatus(category, trashId, statusId) {
            try {
                let response = await fetch(`ajax.php?action=fetch_bin_status&category=${category}`);
                let data = await response.json();
                let percentage = (data.bin_distance / 100) * 100;
                let statusText = 'Empty';
                let trashColor = 'gray';

                if (percentage > 90) {
                    trashColor = 'red';
                    statusText = 'Overfilled';
                } else if (percentage > 75) {
                    trashColor = 'red';
                    statusText = 'Full';
                } else if (percentage > 10) {
                    trashColor = 'orangered';
                    statusText = 'Half Full';
                } 

                document.getElementById(statusId).innerText = statusText;
                document.getElementById(trashId).style.height = `${percentage}%`;
                document.getElementById(trashId).style.background = trashColor;
            } catch (error) {
                console.error(`Error fetching ${category} bin status:`, error);
            }
        }

        function updateAllBins() {
            fetchBinStatus('metal', 'trash-metal', 'status-metal');
            fetchBinStatus('non-Metal', 'trash-nonmetal', 'status-nonmetal');
            fetchBinStatus('plastic bottle', 'trash-plastic', 'status-plastic');
        }

        updateAllBins();
        setInterval(updateAllBins, 5000);
    </script>

    <script>
        $(document).ready(function () {
            let selectedAction = "";

            // When any button is clicked, show the modal and set action type
            $(".action-btn").click(function () {
                selectedAction = $(this).data("action");
                $("#rfidModal").modal("show");
                $("#rfidInput").val("").focus();
            });

            // Handle RFID Input
            $("#rfidInput").on("keypress", function (e) {
                if (e.which === 13) {
                    let rfidValue = $(this).val().trim();
                    if (rfidValue !== "") {
                        checkRFID(rfidValue, selectedAction);
                    }
                }
            });

            // Function to Check RFID in Database
            function checkRFID(rfid, action) {
                $.ajax({
                    url: "ajax.php?action=check_rfid",
                    type: "POST",
                    data: { rfid: rfid },
                    dataType: "json",
                    success: function (response) {
                        if (response.valid) {
                            window.location.href = 'user_home.php';
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Invalid RFID",
                                text: response.message || "RFID is either not registered or invalid!",
                                confirmButtonColor: "#d33"
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Could not connect to server. Try again!",
                            confirmButtonColor: "#d33"
                        });
                    }
                });
            }
        });
    </script>
</body>
</html>
<?php } ?>