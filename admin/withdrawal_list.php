<div class="row">
    <div class="col-sm">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4 text-primary">Withdrawals List</h4>
                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Item</th>
                            <th>Points Used</th>
                            <th>Contact Info</th>
                            <th>Delivery Address</th>
                            <th>Date Requested</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $qry = $conn->query("SELECT w.*, u.*, concat(u.firstname,' ',u.lastname) as user_name, u.email, p.category as item_name, p.worth 
                                            FROM withdrawals w 
                                            LEFT JOIN user_list u ON w.user_id = u.id 
                                            LEFT JOIN points_equivalent_setup p ON w.item_id = p.pes_id 
                                            ORDER BY w.withdrawal_date DESC");
                        while ($row = $qry->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td>
                                    <strong><?php echo $row['user_name'] ?? 'N/A'; ?></strong><br>
                                    <small class="text-muted"><?php echo $row['email'] ?? ''; ?></small>
                                </td>
                                <td>
                                    <strong><?php echo $row['item_name'] ?? 'N/A'; ?></strong><br>
                                    <small class="text-muted">Worth: <?php echo $row['worth'] ?? '0'; ?></small>
                                </td>
                                <td><?php echo $row['points_used']; ?></td>
                                <td><?php echo $row['contactNo']; ?></td>
                                <td><?php echo $row['fulladdress']; ?></td>
                                <td><?php echo date('M d, Y h:i A', strtotime($row['withdrawal_date'])); ?></td>
                                <td>
                                    <?php
                                    $status = $row['status'];
                                    $badge_class = 'secondary';
                                    if ($status == 'approved') $badge_class = 'success';
                                    if ($status == 'rejected') $badge_class = 'danger';
                                    if ($status == 'pending') $badge_class = 'warning';
                                    ?>
                                    <span class="badge badge-<?php echo $badge_class; ?>">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($status == 'pending'): ?>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-success approve_withdrawal"
                                                data-id="<?php echo $row['withdrawal_id']; ?>"
                                                data-user="<?php echo htmlspecialchars($row['user_name'] ?? 'User', ENT_QUOTES); ?>"
                                                data-item="<?php echo htmlspecialchars($row['item_name'] ?? 'Item', ENT_QUOTES); ?>">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                            <button type="button" class="btn btn-danger reject_withdrawal"
                                                data-id="<?php echo $row['withdrawal_id']; ?>"
                                                data-user="<?php echo htmlspecialchars($row['user_name'] ?? 'User', ENT_QUOTES); ?>"
                                                data-item="<?php echo htmlspecialchars($row['item_name'] ?? 'Item', ENT_QUOTES); ?>">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" disabled>
                                            Processed
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize DataTable
      


        // Approve withdrawal - Simplified version
        $(document).on('click', '.approve_withdrawal', function() {
            var withdrawal_id = $(this).data('id');
            var user_name = $(this).data('user');
            var item_name = $(this).data('item');

            // // Use basic confirm first to test
            // if (confirm('Are you sure you want to approve withdrawal for ' + user_name + ' - ' + item_name + '?')) {
            //     processWithdrawalAction(withdrawal_id, 'approve');
            // }

            Swal.fire({
                title: 'Confirmation',
                text: 'Are you sure you want to approve withdrawal for ' + user_name + ' - ' + item_name + '? This action cannot be undone!',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, confirm!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true
            }).then((result) => {
                // Use result.value instead of result.isConfirmed
                if (result.value) { // Check if the user clicked "Yes"

                    processWithdrawalAction(withdrawal_id, 'approve'); // Call the function with the correct id
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire(
                        'Cancelled',
                        'Record is safe :)',
                        'error'
                    );
                }
            });


        });

        // Reject withdrawal - Simplified version
        $(document).on('click', '.reject_withdrawal', function() {
            var withdrawal_id = $(this).data('id');
            var user_name = $(this).data('user');
            var item_name = $(this).data('item');

            // Use basic confirm first to test
            // if (confirm('Are you sure you want to reject withdrawal for ' + user_name + ' - ' + item_name + '?')) {
            //     processWithdrawalAction(withdrawal_id, 'reject');
            // }



            Swal.fire({
                title: 'Confirmation',
                text: 'Are you sure you want to reject withdrawal for ' + user_name + ' - ' + item_name + '? This action cannot be undone!',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, confirm!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true
            }).then((result) => {
                // Use result.value instead of result.isConfirmed
                if (result.value) { // Check if the user clicked "Yes"

                    processWithdrawalAction(withdrawal_id, 'reject');

                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire(
                        'Cancelled',
                        'Record is safe :)',
                        'error'
                    );
                }
            });

        });

        function processWithdrawalAction(withdrawal_id, action) {
            // Show basic loading
            $('body').append('<div class="loading-overlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;color:white;font-size:18px;">Processing...</div>');

            $.ajax({
                url: 'ajax.php?action=process_withdrawal_admin',
                method: 'POST',
                data: {
                    withdrawal_id: withdrawal_id,
                    action: action
                },
                success: function(resp) {
                    $('.loading-overlay').remove();
                    try {
                        const response = JSON.parse(resp);

                        if (response.success) {
                            alert('Success: ' + response.message);
                            location.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    } catch (e) {
                        alert('Error parsing response: ' + resp);
                    }
                },
                error: function(xhr, status, error) {
                    $('.loading-overlay').remove();
                    alert('Server error occurred. Please try again.');
                }
            });
        }

       });

    
</script>

<style>
    .border-radius-15 {
        border-radius: 15px !important;
    }

    .btn-group-sm>.btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .table th {
        background-color: #f8f9fa;
        border-top: none;
    }

    .badge {
        font-size: 0.75em;
        padding: 0.35em 0.65em;
    }
</style>