<?php
// Start session
session_start();

// Include database connection
include 'db_connect.php';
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

        0%,
        100% {
            transform: rotate(0deg);
        }

        25% {
            transform: rotate(3deg);
        }

        50% {
            transform: rotate(-3deg);
        }

        75% {
            transform: rotate(2deg);
        }
    }

    .bin-lid,
    .bin-lid-top {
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
</style>

<body>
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
    <!-- RFID Modal -->
    <div class="modal fade" id="rfidModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Scan RFID Card</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <i class="fas fa-rfid fa-4x text-primary mb-3"></i>
                        <p>Please tap your RFID card on the reader</p>
                        <input type="text"
                            class="form-control form-control-lg text-center"
                            id="rfidInput"
                            placeholder="RFID will auto-read"
                            autocomplete="off"
                            style="letter-spacing: 2px; font-weight: bold;">
                        <div class="mt-3">
                            <div class="spinner-border text-primary d-none" id="rfidSpinner" role="status">
                                <span class="visually-hidden">Loading...</span>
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
$(document).ready(function() {
    // Show RFID modal immediately on page load
    // $("#rfidModal").modal({
    //     backdrop: 'static',
    //     keyboard: false
    // }).modal("show");

    // Focus on RFID input
    $("#rfidInput").focus();

    // Track RFID input
    let rfidBuffer = '';
    let processing = false;

    // Handle RFID Input
    $("#rfidInput").on("input", function(e) {
        let rfidValue = $(this).val().trim();
        
        // Clean RFID - handle duplicate issue
        rfidValue = cleanRFID(rfidValue);
        
        // Update input with cleaned value
        $(this).val(rfidValue);
        
        // Auto-process when we have exactly 10 characters
        if (rfidValue.length === 10 && !processing) {
            processRFID(rfidValue);
        }
    });

    // Also handle keypress for RFID reader
    $(document).on('keypress', function(e) {
        // If not focused on input, focus and add the character
        if (!$("#rfidInput").is(':focus')) {
            e.preventDefault();
            $("#rfidInput").focus();
        }
    });

    // Function to clean RFID
    function cleanRFID(rfid) {
        // Remove non-numeric
        rfid = rfid.replace(/\D/g, '');
        
        // Handle the duplicate issue (20 chars -> 10 chars)
        if (rfid.length === 20) {
            const firstHalf = rfid.substring(0, 10);
            const secondHalf = rfid.substring(10);
            
            if (firstHalf === secondHalf) {
                console.log("Fixed duplicate RFID:", rfid, "->", firstHalf);
                return firstHalf;
            }
        }
        
        // If longer than 10, take first 10 digits
        if (rfid.length > 10) {
            rfid = rfid.substring(0, 10);
        }
        
        return rfid;
    }

    // Function to process RFID
    function processRFID(rfid) {
        if (processing) return;
        
        processing = true;
        
        console.log("Processing RFID:", rfid);
        
        // Validate length
        if (rfid.length !== 10) {
            showError("Invalid RFID length. Expected 10 digits, got " + rfid.length);
            processing = false;
            return;
        }

        // Show spinner
        $("#rfidSpinner").removeClass("d-none");

        $.ajax({
            url: "ajax.php?action=check_rfid",
            type: "POST",
            data: {
                rfid: rfid
            },
            dataType: 'json',
            success: function(response) {
                console.log("Server response:", response);
                
                // Check if response is valid JSON object
                if (typeof response !== 'object' || response === null) {
                    console.error("Invalid response format:", response);
                    showError("Invalid server response format");
                    processing = false;
                    $("#rfidSpinner").addClass("d-none");
                    return;
                }
                
                // Hide spinner
                $("#rfidSpinner").addClass("d-none");
                processing = false;

                // Check if valid property exists and is true
                if (response.valid === true) {
                    console.log("RFID is valid, redirecting...");
                    showSuccess("Welcome! Redirecting...", function() {
                        window.location.href = 'user_home.php';
                    });
                } else {
                    console.log("RFID is invalid:", response.message);
                    showError(response.message || "RFID not recognized");
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
                console.error("Status:", status);
                console.error("Response:", xhr.responseText);
                
                // Hide spinner
                $("#rfidSpinner").addClass("d-none");
                processing = false;
                
                // Try to parse error response
                let errorMsg = "Server connection failed";
                try {
                    const errorResponse = JSON.parse(xhr.responseText);
                    errorMsg = errorResponse.message || errorMsg;
                } catch (e) {
                    // If response is HTML instead of JSON
                    if (xhr.responseText.includes('<br')) {
                        errorMsg = "Server error. Check PHP configuration.";
                    }
                }
                
                showError(errorMsg);
            }
        });
    }

    // Helper functions for showing messages
    function showSuccess(message, callback) {
        // Clear any existing modals first
        Swal.close();
        
        Swal.fire({
            type: "success",
            title: "Success!",
            text: message,
            timer: 2000,
            showConfirmButton: false,
            allowOutsideClick: false
        }).then(() => {
            if (callback && typeof callback === 'function') {
                callback();
            }
        });
    }

    function showError(message) {
        // Clear any existing modals first
        Swal.close();
        
        Swal.fire({
            type: "error",
            title: "Error",
            text: message,
            confirmButtonColor: "#d33",
            allowOutsideClick: false
        }).then(() => {
            // Clear input and refocus
            $("#rfidInput").val("").focus();
        });
    }

    // Auto-focus on modal show
    $('#rfidModal').on('shown.bs.modal', function() {
        $('#rfidInput').focus();
    });

    // Clear input when modal is hidden
    $('#rfidModal').on('hidden.bs.modal', function() {
        $('#rfidInput').val('');
        processing = false;
        setTimeout(() => {
            $("#rfidModal").modal("show");
        }, 100);
    });
    
    
});

</script>
</body>

</html>