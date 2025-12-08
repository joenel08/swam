<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'db_connect.php';

// If request is AJAX (fetch), return JSON
if (isset($_GET['item_count'])) {
    header('Content-Type: application/json');

    $item_count = floatval($_GET['item_count']);
    $user_id = $_SESSION['user_id'];
    $points = 0;

    // Fetch conversion rate
    $qry = $conn->query("SELECT points_equivalent FROM price_equivalent_setup WHERE waste_category = 'plastic' LIMIT 1");
    if ($qry && $qry->num_rows > 0) {
        $row = $qry->fetch_assoc();
        $points = $item_count * $row['points_equivalent'];
    }

    // Save record
    $stmt = $conn->prepare("INSERT INTO user_points (user_id, item_count, points, date_added) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("idd", $user_id, $item_count, $points);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Points earned successfully.",
            "data" => [
                "user_id" => $user_id,
                "item_count" => $item_count,
                "points" => $points,
                "total_points" => getTotalPoints($conn, $user_id),
                "total_item_count" => getTotalKg($conn, $user_id)
            ]
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Database insert failed."
        ]);
    }
    exit; // stop rendering HTML when JSON is returned
}

if (!isset($_GET['item_count']) && isset($_GET['load'])) {
    header('Content-Type: application/json');
    $user_id = 1;
    echo json_encode([
        "success" => true,
        "data" => [
            "total_points" => getTotalPoints($conn, $user_id),
            "total_item_count" => getTotalKg($conn, $user_id)
        ]
    ]);
    exit;
}

// ------- Functions -------
function getTotalPoints($conn, $user_id)
{
    $qry = $conn->query("SELECT SUM(points) as total FROM user_points WHERE user_id = $user_id");
    $row = $qry->fetch_assoc();
    return $row['total'] ?? 0;
}
function getTotalKg($conn, $user_id)
{
    $qry = $conn->query("SELECT SUM(item_count) as total FROM user_points WHERE user_id = $user_id");
    $row = $qry->fetch_assoc();
    return $row['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once("partials/_header.php"); ?>

<style>
    .bin-wrapper {
        width: 120px;
        height: 190px;
        /* Increased to accommodate both lids */
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: auto !important;
        position: relative;
    }

    .lid-container {
        width: 120px;
        height: 30px;
        /* Space for both lids */
        position: relative;
        margin-bottom: 3px;
    }

    /* Main lid (lower lid) */
    .bin-lid {
        width: 120px;
        height: 15px;
        background: #6d6d6d;
        border-radius: 10px 10px 0 0;
        position: absolute;
        bottom: 0;
        left: 0;
        z-index: 3;
        transform-origin: left center;
    }

    /* Upper lid */
    .bin-lid-top {
        width: 60px;
        height: 10px;
        background: #8a8a8a;
        border-radius: 50px 50px 0 0;
        position: absolute;
        top: 0;
        left: 30px;
        /* Centered */
        z-index: 4;
        /* Always on top */
        transform-origin: left center;
    }

    .bin-container {
        position: relative;
        height: 140px;
        width: 100px;
        background: linear-gradient(to bottom, #7a7a7a, #5a5a5a);
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 20px;
        overflow: hidden;
        clip-path: polygon(0% 0%, 100% 0%, 90% 100%, 10% 100%);
        box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.3);
        z-index: 2;
    }

    /* Rest of your existing styles... */
    .bin-lines {
        width: 60%;
        height: 80px;
        display: flex;
        justify-content: space-between;
        position: absolute;
        top: 30px;
        z-index: 1;
    }

    .bin-lines div {
        width: 8px;
        height: 100%;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 5px;
    }

    .trash {
        position: absolute;
        bottom: 0;
        width: 80%;
        height: 0%;
        background: #4a4a4a;
        transition: height 0.5s ease-in-out;
        border-radius: 0 0 10px 10px;
        z-index: 1;
    }

    .waste {
        width: 30px;
        height: 30px;
        background: #2ecc71;
        position: absolute;
        top: -40px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 5;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        clip-path: polygon(0% 15%, 15% 0%, 35% 10%, 50% 0%,
                65% 10%, 85% 0%, 100% 15%, 90% 35%,
                100% 50%, 85% 65%, 100% 85%, 65% 100%,
                50% 85%, 35% 100%, 15% 85%, 0% 65%,
                10% 50%, 0% 35%);
        opacity: 0;
    }

    @keyframes throwWaste {
        0% {
            top: -40px;
            opacity: 1;
            transform: translateX(-50%) rotate(0deg) scale(1);
        }

        30% {
            transform: translateX(-50%) rotate(180deg) scale(0.9);
        }

        60% {
            top: 30px;
            transform: translateX(-50%) rotate(360deg) scale(0.8);
            opacity: 1;
        }

        80% {
            top: 40px;
            transform: translateX(-50%) rotate(450deg) scale(0.7);
            opacity: 1;
        }

        100% {
            top: 50px;
            opacity: 0;
            transform: translateX(-50%) rotate(540deg) scale(0.6);
        }
    }

    @keyframes openLid {

        0%,
        45% {
            transform: rotate(0deg);
        }

        10%,
        35% {
            transform: rotate(-30deg);
        }

        100% {
            transform: rotate(0deg);
        }
    }

    .status {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        margin-top: 10px;
        color: #333;
    }

    .splash {
        position: absolute;
        width: 60px;
        height: 20px;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 50%;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%) scale(0);
        z-index: 2;
        opacity: 0;
    }

    @keyframes splashEffect {
        0% {
            transform: translateX(-50%) scale(0);
            opacity: 1;
        }

        100% {
            transform: translateX(-50%) scale(1.5);
            opacity: 0;
        }
    }

    /* New waiting animation styles */
    @keyframes waitingPulse {
        0% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(46, 204, 113, 0.7);
        }
        50% {
            transform: scale(1.05);
            box-shadow: 0 0 0 10px rgba(46, 204, 113, 0);
        }
        100% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(46, 204, 113, 0);
        }
    }

    @keyframes lidWaiting {
        0%, 100% {
            transform: rotate(0deg);
        }
        25% {
            transform: rotate(-5deg);
        }
        75% {
            transform: rotate(5deg);
        }
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-5px);
        }
    }

    @keyframes glow {
        0%, 100% {
            filter: brightness(1);
        }
        50% {
            filter: brightness(1.2);
        }
    }

    .bin-container.waiting {
        animation: glow 2s infinite, bounce 3s infinite;
    }

    .bin-lid.waiting, .bin-lid-top.waiting {
        animation: lidWaiting 2s infinite;
    }

    .waste.waiting {
        animation: waitingPulse 2s infinite;
        opacity: 1;
    }

    .status.waiting {
        color: #2ecc71;
        animation: waitingPulse 2s infinite;
    }
</style>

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
                                <h4 class="bg-primary p-2 text-white">Earn Points</h4>
                                <p class="text-muted mb-4">Earn points by throwing waste (metal, non-metal,
                                    plastic) in our KIOSK Automated Trashbin. You will be able to see the total bottle
                                    and the equivalent points.</p>
                            </div>

                            <div class="row">
                                <div class="col-7">
                                    <div class="">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h5>Dispose Waste Now</h5>
                                                <div class="bin-wrapper">
                                                    <div class="lid-container">
                                                        <div class="bin-lid waiting" id="mainLid"></div>
                                                        <div class="bin-lid-top waiting" id="topLid"></div>
                                                    </div>
                                                    <div class="bin-container waiting">
                                                        <div class="bin-lines">
                                                            <div></div>
                                                            <div></div>
                                                            <div></div>
                                                        </div>
                                                        <div class="trash" id="trash"></div>
                                                        <div class="waste waiting" id="waste"></div>
                                                        <div class="splash" id="splash"></div>
                                                    </div>
                                                </div>
                                                <div class="status waiting" id="status">Ready to dispose waste</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <div class="row">
                                        <div class="col">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h3><span class="total-item_count">0</span></h3>
                                                    <label for="" class="text-sm">Total Item</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h3><span class="total-points">0</span> Points</h3>
                                                    <label for="" class="text-sm">Total Points</label>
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
    </div>

    <footer class="footer footer-alt">
        2025 &copy; <a href="" class="text-muted">Municipality of Cabagan - SWAM: A Smart Waste Management Solutions for
            Efficient Collection and Recycling Incentives</a>
    </footer>

    <?php include_once("partials/_footerPlugins.php"); ?>

    <script>
        function addPoints(item_count) {
            // Remove waiting animation
            document.querySelector('.bin-container').classList.remove('waiting');
            document.querySelectorAll('.bin-lid, .bin-lid-top').forEach(el => el.classList.remove('waiting'));
            document.querySelector('.waste').classList.remove('waiting');
            document.querySelector('.status').classList.remove('waiting');
            
            // Animate the waste item
            const waste = document.getElementById('waste');
            waste.style.animation = 'throwWaste 1.5s forwards';
            
            // Animate the lids opening
            document.getElementById('mainLid').style.animation = 'openLid 1.5s forwards';
            document.getElementById('topLid').style.animation = 'openLid 1.5s forwards';
            
            // Show splash effect
            const splash = document.getElementById('splash');
            splash.style.animation = 'splashEffect 0.5s forwards';
            
            // Fill the trash bin
            const trash = document.getElementById('trash');
            trash.style.height = '70%';
            
            // Update status
            document.getElementById('status').textContent = "Processing...";
            
            // Make the API call
            fetch('earn_points.php?item_count=' + item_count)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.querySelector('.total-item_count').innerText = data.data.total_item_count;
                        document.querySelector('.total-points').innerText = data.data.total_points;
                        
                        // Update status with success message
                        document.getElementById('status').textContent = "✅ Added " + data.data.item_count + " items = " + data.data.points + " pts";
                        
                        // Reset animation after a delay
                        setTimeout(() => {
                            resetAnimation();
                        }, 3000);
                    } else {
                        document.getElementById('status').textContent = "❌ " + data.message;
                        setTimeout(() => {
                            resetAnimation();
                        }, 3000);
                    }
                })
                .catch(err => {
                    console.error(err);
                    document.getElementById('status').textContent = "⚠️ Error saving points";
                    setTimeout(() => {
                        resetAnimation();
                    }, 3000);
                });
        }

        function resetAnimation() {
            // Reset all animations
            const waste = document.getElementById('waste');
            waste.style.animation = '';
            
            const lids = document.querySelectorAll('.bin-lid, .bin-lid-top');
            lids.forEach(lid => lid.style.animation = '');
            
            const splash = document.getElementById('splash');
            splash.style.animation = '';
            
            const trash = document.getElementById('trash');
            trash.style.height = '0%';
            
            // Restore waiting animation
            setTimeout(() => {
                document.querySelector('.bin-container').classList.add('waiting');
                document.querySelectorAll('.bin-lid, .bin-lid-top').forEach(el => el.classList.add('waiting'));
                document.querySelector('.waste').classList.add('waiting');
                document.querySelector('.status').classList.add('waiting');
                document.getElementById('status').textContent = "Ready to dispose waste";
            }, 500);
        }

        // function loadTotals() {
        //     fetch('earn_points.php?load=1')
        //         .then(res => res.json())
        //         .then(data => {
        //             if (data.success) {
        //                 document.querySelector('.total-item_count').innerText = data.data.total_item_count;
        //                 document.querySelector('.total-points').innerText = data.data.total_points;
        //             }
        //         });
        // }
        
        // Add click event to simulate throwing waste
        document.addEventListener('DOMContentLoaded', function() {
            // loadTotals();
            
            // Add click event to the bin to simulate throwing waste
            document.querySelector('.bin-wrapper').addEventListener('click', function() {
                addPoints(1); // Add 1 item
            });
            
            // Optional: Add keyboard event to simulate throwing waste with spacebar
            // document.addEventListener('keydown', function(e) {
            //     if (e.code === 'Space') {
            //         addPoints(1); // Add 1 item
            //     }
            // });
        });
    </script>
</body>
</html>