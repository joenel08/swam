<?php
include 'db_connect.php'; // adjust filename if needed
?>

<div class="container-fluid">
    <div class="card mt-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="mdi mdi-file-chart"></i> Withdrawal Report History</h5>
        </div>

        <div class="card-body">
            <table id="reportTable" class="table table-hover mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Item ID</th>
                        <th>Points Used</th>
                        <th>Withdrawal Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = $conn->query("
                        SELECT 
                            w.withdrawal_id,
                            CONCAT(u.lastname, ', ', u.firstname, ' ', COALESCE(u.middlename,''), ' ', COALESCE(u.extname,'')) AS fullname,
                            u.gender,
                            u.email,
                            u.contactNo,
                            u.fulladdress,
                            w.item_id,
                            w.points_used,
                            w.withdrawal_date,
                            w.status
                        FROM withdrawals w
                        INNER JOIN user_list u ON w.user_id = u.id
                        ORDER BY w.withdrawal_date DESC
                    ");
                    $i = 1;
                    while ($row = $query->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                            <td><?php echo ucfirst($row['gender']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['contactNo']); ?></td>
                            <td><?php echo htmlspecialchars($row['fulladdress']); ?></td>
                            <td><?php echo htmlspecialchars($row['item_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['points_used']); ?></td>
                            <td><?php echo date("M d, Y h:i A", strtotime($row['withdrawal_date'])); ?></td>
                            <td>
                                <?php if ($row['status'] == 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php elseif ($row['status'] == 'declined'): ?>
                                    <span class="badge bg-danger">Declined</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?php echo ucfirst($row['status']); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#list').DataTable({
            "pageLength": 10,
            "order": [
                [6, 'desc']
            ]
        });

    })
</script>