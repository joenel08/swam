<div class="row">
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4 text-center">Points Equivalent Setup</h4>
                <form id="pointsForm">
                    <input type="hidden" name="pes_id" id="pes_id" value="<?php echo isset($pes_id) ? $pes_id : '' ?>">
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category" name="category"
                            value="<?php echo isset($category) ? $category : '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="worth" class="form-label">Worth (in pesos)</label>
                        <input type="number" class="form-control" id="worth" name="worth"
                            value="<?php echo isset($worth) ? $worth : '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="points_equivalent" class="form-label">Points Equivalent</label>
                        <input type="number" class="form-control" id="points_equivalent" name="points_equivalent"
                            value="<?php echo isset($points_equivalent) ? $points_equivalent : '' ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-sm-8">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4 text-center">Points Equivalent Lists</h4>
                <table class="table table-hover mt-3" id="list">

                    </colgroup>
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Category</th>
                            <th class="text-center">Worth</th>
                            <th class="text-center">Points Equivalent</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $i = 1;
                        $qry = $conn->query("SELECT * FROM points_equivalent_setup");
                        while ($row = $qry->fetch_assoc()):
                            ?>
                            <tr class="text-center">
                                <th class="text-center"><?php echo $i++ ?></th>
                                <td> <b><?php echo $row['category'] ?></b> </td>

                                <td>
                                    <b><?php echo $row['worth'] ?></b>
                                </td>
                                <td>
                                    <b><?php echo $row['points_equivalent'] ?></b>
                                </td>
                                <td>

                                    <a href="./index.php?page=edit_points&pes_id=<?php echo $row['pes_id'] ?>"
                                        class="btn btn-success text-white btn-sm btn-flat">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" data-id="<?php echo $row['pes_id'] ?>"
                                        class="delete_points btn btn-danger btn-sm  btn-flat ">
                                        <i class="fas fa-trash"></i>
                                    </a>

                                </td>

                            </tr>
                        <?php endwhile;
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>

    $(document).ready(function () {
        $('#list').dataTable();

        
    $(document).on('click', '.delete_points', function () {
            var pes_id = $(this).data('id'); // Capture the data-id

            Swal.fire({
                title: 'Confirmation',
                text: 'Are you sure you want to delete this points equivalent? This action cannot be undone!',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true
            }).then((result) => {
                // Use result.value instead of result.isConfirmed
                if (result.value) {  // Check if the user clicked "Yes"

                    delete_points(pes_id);  // Call the function with the correct id
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire(
                        'Cancelled',
                        'Points record is safe :)',
                        'error'
                    );
                }
            });
        });
        function delete_points($id) {
            start_load()
            $.ajax({
                url: 'ajax.php?action=delete_points',
                method: 'POST',
                data: { id: $id },
                success: function (resp) {
                    if (resp == 1) {
                        end_load()
                        Swal.fire({
                            title: 'Success!',
                            text: 'Information deleted Successfully',
                            type: 'warning',  // Updated to 'icon' instead of 'type' for newer versions of SweetAlert2
                            showConfirmButton: false,  // Hides the confirmation button
                            timer: 1500,  // Automatically closes the modal after 1.5 seconds
                            timerProgressBar: true  // Adds a progress bar to show the countdown
                        }).then(function () {
                            // Redirect after the timer ends
                            location.href = 'index.php?page=points_equivalent_setup';
                        });

                    }
                }
            })
        }
    })
    $('#pointsForm').on('submit', function (e) {
        e.preventDefault();

        const pes_id = $('#pes_id').val();
        const category = $('#category').val();
        const worth = $('#worth').val();
        const points_equivalent = $('#points_equivalent').val();

        $.ajax({
            url: "ajax.php?action=save_points",
            type: "POST",
            data: {
                pes_id: pes_id,
                category: category,
                worth: worth,
                points_equivalent: points_equivalent
            },
            dataType: "json",
            success: function (res) {
                if (res.status === 'success') {
                   
                    Swal.fire({
                        title: 'Saved!',
                        text: res.message,
                        type: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                         location.href = 'index.php?page=points_equivalent_setup';
                    });
                } else {
                    Swal.fire('Error!', res.message, 'error');
                }
            },
            error: function (xhr) {
                Swal.fire('Error!', 'Server error occurred.', 'error');
            }
        });
    });
</script>