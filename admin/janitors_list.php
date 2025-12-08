<?php include 'db_connect.php' ?>
<div class="d-flex align-items-center mb-2">

</div>
<div class="col-lg-12">
    <div class="card">

        <div class="card-body">
            <div class="card-tools d-flex align-items-center mb-4">
                <h4 class="text-primary mr-3">Withdrawal Lists</h4>

                <a href="./index.php?page=new_janitor" class="btn btn-primary float-right"><i class="remixicon-add-line"></i> Add New</a>
            </div>

            <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>User Status</th>
                        <th>Name</th>

                        <th>Address</th>
                        <th>Contact</th>

                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;

                    $qry = $conn->query("SELECT *, concat(firstname,' ',lastname) as name FROM janitor_list
					
					 order by concat(firstname,' ',lastname) asc");
                    while ($row = $qry->fetch_assoc()):
                    ?>
                        <tr>
                            <th class="text-center"><?php echo $i++ ?></th>
                            <td><?php
                                if ($row['userStatus'] == 'active') {
                                    echo '<span class="ml-2 badge badge-primary">Active</span>';
                                } else {
                                    echo '<span class="ml-2 badge badge-danger">In-active</span>';
                                }

                                ?></td>
                            <td><?php echo ucwords($row['name']) ?></td>

                            <td><?php echo $row['address'] ?></td>
                            <td><?php echo $row['contact_no'] ?></td>


                            <td><?php echo $row['email'] ?></td>

                            <td class="text-center">
                                <?php
                                if ($row['userStatus'] == 'active') { ?>
                                    <a class="btn btn-sm btn-danger deactivate_user" href="javascript:void(0)"
                                        data-id="<?php echo $row['id'] ?>">Deactivate</a>

                                <?php } else { ?>

                                    <a class="btn btn-sm btn-primary activate_user" href="javascript:void(0)"
                                        data-id="<?php echo $row['id'] ?>">Activate User</a>

                                <?php } ?>

                                <a class="btn btn-success btn-sm view_user" href="javascript:void(0)"
                                    data-id="<?php echo $row['id'] ?>">View</a>

                                <a class="btn btn-sm btn-info"
                                    href="./index.php?page=edit_janitor&id=<?php echo $row['id'] ?>">Edit</a>

                                <a class="btn btn-sm btn-danger delete_user" href="javascript:void(0)"
                                    data-id="<?php echo $row['id'] ?>">Delete</a>

                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).on('click', '.view_user', function() {
        uni_modal("<i class='remixicon-user-3-line'></i> User Details", "<?php echo $_SESSION['login_view_folder'] ?>view_user.php?id=" + $(this).attr('data-id'))
    })


    $(document).on('click', '.deactivate_user', function() {
        var sId = $(this).data('id'); // Capture the data-id

        Swal.fire({
            title: 'Confirmation',
            text: 'Are you sure you want to deactivate this user? This action cannot be undone!',
            type: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, deactivate it!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true
        }).then((result) => {
            // Use result.value instead of result.isConfirmed
            if (result.value) { // Check if the user clicked "Yes"

                deactivate_user(sId); // Call the function with the correct id
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                    'Cancelled',
                    'Student record is safe :)',
                    'error'
                );
            }
        });
    });

    function deactivate_user($id) {
        start_load()
        $.ajax({
            url: 'ajax.php?action=deactivate_user',
            method: 'POST',
            data: {
                id: $id,
                usertype: 'janitor',
            },
            success: function(resp) {
                if (resp == 1) {
                    end_load()
                    Swal.fire({
                        title: 'Success!',
                        text: 'User Deactivated Successfully',
                        type: 'warning', // Updated to 'icon' instead of 'type' for newer versions of SweetAlert2
                        showConfirmButton: false, // Hides the confirmation button
                        timer: 1500, // Automatically closes the modal after 1.5 seconds
                        timerProgressBar: true // Adds a progress bar to show the countdown
                    }).then(function() {
                        // Redirect after the timer ends
                        location.href = 'index.php?page=janitors_list';
                    });

                }
            }
        })
    }




    $(document).on('click', '.delete_user', function() {
        var sId = $(this).data('id'); // Capture the data-id

        Swal.fire({
            title: 'Confirmation',
            text: 'Are you sure you want to delete this user? This action cannot be undone!',
            type: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true
        }).then((result) => {
            // Use result.value instead of result.isConfirmed
            if (result.value) { // Check if the user clicked "Yes"

                delete_user(sId); // Call the function with the correct id
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                    'Cancelled',
                    'Student record is safe :)',
                    'error'
                );
            }
        });
    });

    function delete_user($id) {
        start_load()
        $.ajax({
            url: 'ajax.php?action=delete_user',
            method: 'POST',
            data: {
                id: $id,
                usertype: 'janitor',
            },
            success: function(resp) {
                if (resp == 1) {
                    end_load()
                    Swal.fire({
                        title: 'Success!',
                        text: 'Information deleted Successfully',
                        type: 'warning', // Updated to 'icon' instead of 'type' for newer versions of SweetAlert2
                        showConfirmButton: false, // Hides the confirmation button
                        timer: 1500, // Automatically closes the modal after 1.5 seconds
                        timerProgressBar: true // Adds a progress bar to show the countdown
                    }).then(function() {
                        // Redirect after the timer ends
                        location.href = 'index.php?page=janitors_list';
                    });

                }
            }
        })
    }




    $(document).on('click', '.activate_user', function() {
        var sId = $(this).data('id'); // Capture the data-id

        Swal.fire({
            title: 'Confirmation',
            text: 'Are you sure you want to activate this user? This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, activate it!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true
        }).then((result) => {
            // Use result.value instead of result.isConfirmed
            if (result.value) { // Check if the user clicked "Yes"

                activate_user(sId); // Call the function with the correct id
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                    'Cancelled',
                    'User record is safe :)',
                    'error'
                );
            }
        });
    });

    function activate_user($id) {
        start_load()
        $.ajax({
            url: 'ajax.php?action=activate_user',
            method: 'POST',
            data: {
                id: $id,
                  usertype: 'janitor',
            },
            success: function(resp) {
                if (resp == 1) {
                    end_load()
                    Swal.fire({
                        title: 'Success!',
                        text: 'User Activated Successfully!',
                        type: 'success', // Updated to 'icon' instead of 'type' for newer versions of SweetAlert2
                        showConfirmButton: false, // Hides the confirmation button
                        timer: 2500, // Automatically closes the modal after 1.5 seconds
                        timerProgressBar: true // Adds a progress bar to show the countdown
                    }).then(function() {
                        // Redirect after the timer ends
                        location.href = 'index.php?page=janitors_list';
                    });

                }
            }
        })
    }

   </script>