<div class="row">
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4 text-center">Price Equivalent Setup</h4>
                <form id="pointsForm">
                    <input type="hidden" name="pres_id" id="pres_id"
                        value="<?php echo isset($pres_id) ? $pres_id : '' ?>">

                    <div class="mb-3">
                        <label for="worth" class="form-label">Waste Category</label>
                        <select name="waste_category" id="waste_category" class="form-control">
                            <option value="metal" <?php echo (isset($waste_category) && $waste_category == 'metal') ? 'selected' : ''; ?>>Metal</option>
                            <option value="non-metal" <?php echo (isset($waste_category) && $waste_category == 'non-metal') ? 'selected' : ''; ?>>Non-Metal</option>
                            <option value="plastic" <?php echo (isset($waste_category) && $waste_category == 'plastic') ? 'selected' : ''; ?>>Plastic</option>
                        </select>

                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Item Count</label>
                        <input type="number" class="form-control" id="item_count" name="item_count"
                            value="<?php echo isset($item_count) ? $item_count : '' ?>" required>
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
                <h4 class="mb-4 text-center">Price Equivalent Lists</h4>
                <table class="table table-hover mt-3" id="list">

                    </colgroup>
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Waste Category</th>
                            <th class="text-center">Item Count</th>
                            <th class="text-center">Points Equivalent</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $i = 1;
                        $qry = $conn->query("SELECT * FROM price_equivalent_setup");
                        while ($row = $qry->fetch_assoc()):
                            ?>
                            <tr class="text-center">
                                <th class="text-center"><?php echo $i++ ?></th>
                                <td class="text-uppercase"> <b><?php echo $row['waste_category'] ?></b> </td>

                                <td>
                                    <b><?php echo $row['item_count'] ?></b>
                                </td>
                                <td>
                                    <b><?php echo $row['points_equivalent'] ?></b>
                                </td>
                                <td>

                                    <a href="./index.php?page=edit_price&pres_id=<?php echo $row['pres_id'] ?>"
                                        class="btn btn-success text-white btn-sm btn-flat">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" data-id="<?php echo $row['pres_id'] ?>"
                                        class="delete_price btn btn-danger btn-sm  btn-flat ">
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


        $(document).on('click', '.delete_price', function () {
            var pres_id = $(this).data('id'); // Capture the data-id

            Swal.fire({
                title: 'Confirmation',
                text: 'Are you sure you want to delete this price equivalent? This action cannot be undone!',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true
            }).then((result) => {
                // Use result.value instead of result.isConfirmed
                if (result.value) {  // Check if the user clicked "Yes"

                    delete_price(pres_id);  // Call the function with the correct id
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire(
                        'Cancelled',
                        'Price record is safe :)',
                        'error'
                    );
                }
            });
        });
        function delete_price($id) {
            start_load()
            $.ajax({
                url: 'ajax.php?action=delete_price',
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
                            location.href = 'index.php?page=price_equivalent_setup';
                        });

                    }
                }
            })
        }
    })
    $('#pointsForm').on('submit', function (e) {
        e.preventDefault();

        const pres_id = $('#pres_id').val();
        const waste_category = $('#waste_category').val();
        const item_count = $('#item_count').val();
        const points_equivalent = $('#points_equivalent').val();

        $.ajax({
            url: "ajax.php?action=save_price",
            type: "POST",
            data: {
                pres_id: pres_id,
                waste_category: waste_category,
                item_count: item_count,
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
                        location.href = 'index.php?page=price_equivalent_setup';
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