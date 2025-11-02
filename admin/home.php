<div class="row">
    

    <div class="col-xl-3 col-md-6">
        <div class="card-box widget-icon">
            <div class="avatar-lg float-left">
                <i class="mdi mdi-account-circle-outline text-primary avatar-title display-4 m-0"></i>
            </div>
            <div class="wid-icon-info text-right">
                <p class="text-muted mb-1 font-13 text-uppercase">Total User List</p>
                <h4 class="mb-1 counter"> <?php echo $conn->query("SELECT * FROM user_list ")->num_rows; ?></h4>
                <small class="text-success"><b><a href="./index.php?page=user_list">View</a></b></small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card-box widget-icon">
            <div class="avatar-lg float-left">
                <i class=" mdi mdi-scale text-success avatar-title display-4 m-0"></i>
            </div>
            <div class="wid-icon-info text-right">
                <p class="text-muted mb-1 font-13 text-uppercase">Total Waste Disposed</p>
                <h4 class="mb-1 counter"> <?php echo $conn->query("SELECT * FROM user_points ")->num_rows; ?></h4>
                <small class="text-info"><b><a href="./index.php?page=#">View</a></b></small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card-box widget-icon">
            <div class="avatar-lg float-left">
                <i class=" mdi mdi-cash-multiple text-warning avatar-title display-4 m-0"></i>
            </div>
            <div class="wid-icon-info text-right">
                <p class="text-muted mb-1 font-13 text-uppercase">Total Withdrawal</p>
                <h4 class="mb-1 counter">₱ <?php echo $conn->query("SELECT * FROM withdrawals ")->num_rows; ?></h4>
                <small class="text-danger"><b><a href="./index.php?page=withdrawal_list">View</a></b></small>
            </div>
        </div>
    </div>

    


</div>
<?php
$currentYear = date('Y');
$startYear = 2024;
?>

<!-- Chart Container -->
<div class="card mt-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="mdi mdi-chart-line"></i> Garbage Disposal by Month & Year (Male vs Female)</span>
        <div>
            <select id="monthFilter" class="form-select form-select-sm form-control d-inline-block" style="width:auto;">
                <option value="all">All Months</option>
                <?php 
                $months = [
                    1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
                    7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'
                ];
                foreach ($months as $num => $name): ?>
                    <option value="<?php echo $num; ?>"><?php echo $name; ?></option>
                <?php endforeach; ?>
            </select>

            <select id="yearFilter" class="form-select form-select-sm form-control d-inline-block" style="width:auto;">
                <?php for ($y = $startYear; $y <= $currentYear; $y++): ?>
                    <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </div>
    <div class="card-body">
        <canvas id="trendChart" height="130"></canvas>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let trendChart;

// Function to fetch chart data dynamically
function fetchTrendData(month = 'all', year = new Date().getFullYear()) {
    fetch(`ajax.php?action=fetch_monthly_data&month=${month}&year=${year}`)
        .then(response => response.json())
        .then(data => {
            updateTrendChart(data);
        });
}

// Function to update or recreate the chart
function updateTrendChart(data) {
    const ctx = document.getElementById('trendChart').getContext('2d');
    if (trendChart) trendChart.destroy();

    trendChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: 'Male',
                    data: data.male,
                    backgroundColor: '#007bff'
                },
                {
                    label: 'Female',
                    data: data.female,
                    backgroundColor: '#e83e8c'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: data.title }
            },
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Items Disposed' } }
            }
        }
    });
}

// Event listeners for dropdowns
document.getElementById('monthFilter').addEventListener('change', function() {
    const month = this.value;
    const year = document.getElementById('yearFilter').value;
    fetchTrendData(month, year);
});

document.getElementById('yearFilter').addEventListener('change', function() {
    const month = document.getElementById('monthFilter').value;
    const year = this.value;
    fetchTrendData(month, year);
});

// Load initial data (current year, all months)
fetchTrendData('all', new Date().getFullYear());
</script>
