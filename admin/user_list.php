<?php include 'db_connect.php' ?>
<div class="d-flex align-items-center mb-2">

</div>
<div class="col-lg-12">
	<div class="card">

		<div class="card-body">
			<h4 class="mb-4 text-primary">Withdrawal Lists</h4>

			<table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>User Status</th>
						<th>Name</th>
						<th>Gender</th>
						<th>Address</th>
						<th>Contact</th>
						<th>RFID</th>
						<th>Email</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;

					$qry = $conn->query("SELECT *, concat(sl.firstname,' ',sl.lastname) as name FROM user_list sl
					
					 order by concat(sl.firstname,' ',sl.lastname) asc");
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
							<td><?php echo $row['gender'] ?></td>
							<td><?php echo $row['fulladdress'] ?></td>
							<td><?php echo $row['contactNo'] ?></td>
							<td>
								<?php
								if ($row['userStatus'] == 'active') { ?>
									<a class="btn btn-sm btn-info assign_rfid" href="javascript:void(0)"
										data-id="<?php echo $row['id'] ?>">Assign RFID</a>
								<?php } else {
									echo '<span class="badge badge-secondary">N/A</span>';
								}

								?>
							</td>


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
									href="./index.php?page=edit_user&id=<?php echo $row['id'] ?>">Edit</a>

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
				id: $id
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
						location.href = 'index.php?page=user_list';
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
				id: $id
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
						location.href = 'index.php?page=user_list';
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
				id: $id
			},
			success: function(resp) {
				if (resp == 1) {
					end_load()
					Swal.fire({
						title: 'Success!',
						text: 'User Activated Successfully! You may now assign RFID.',
						type: 'success', // Updated to 'icon' instead of 'type' for newer versions of SweetAlert2
						showConfirmButton: false, // Hides the confirmation button
						timer: 2500, // Automatically closes the modal after 1.5 seconds
						timerProgressBar: true // Adds a progress bar to show the countdown
					}).then(function() {
						// Redirect after the timer ends
						location.href = 'index.php?page=user_list';
					});

				}
			}
		})
	}

	$(document).on('click', '.assign_rfid', function() {
		var userId = $(this).data('id');

		Swal.fire({
			title: 'Assign RFID',
			text: 'Please enter the RFID number:',
			input: 'text',
			inputAttributes: {
				autocapitalize: 'off',
				autofocus: 'autofocus'
			},
			showCancelButton: true,
			confirmButtonText: 'Assign RFID',
			cancelButtonText: 'Cancel',
			reverseButtons: true,
			preConfirm: (rfid_no) => {
				if (!rfid_no) {
					Swal.showValidationMessage('RFID cannot be empty');
					return false;
				}
				return rfid_no;
			}
		}).then((result) => {
			if (result.value) {
				assign_rfid(userId, result.value);
			} else if (result.dismiss === Swal.DismissReason.cancel) {
				Swal.fire(
					'Cancelled',
					'RFID assignment cancelled',
					'error'
				);
			}
		});
	});

	function assign_rfid(userId, rfid_no) {
		start_load();
		$.ajax({
			url: 'ajax.php?action=assign_rfid',
			method: 'POST',
			data: {
				id: userId,
				rfid_no: rfid_no
			},
			success: function(resp) {
				if (resp == 1) {
					end_load();
					Swal.fire({
						title: 'Success!',
						text: 'RFID assigned successfully!',
						type: 'success',
						showConfirmButton: false,
						timer: 1500,
						timerProgressBar: true
					}).then(function() {
						location.reload();
					});
				} else {
					end_load();
					Swal.fire(
						'Error!',
						'RFID already assigned to another user!',
						'error'
					);
				}
			},
			error: function() {
				end_load();
				Swal.fire(
					'Error!',
					'Request failed. Please try again.',
					'error'
				);
			}
		});
	}
</script>