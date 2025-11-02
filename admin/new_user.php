<?php
// Check if this is an update operation
$is_edit = isset($id);
?>

<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_user">
				<span id="msg"></span>
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
				
				<div class="row">
					<div class="col-md-6 border-right">
						<div class="form-group">
							<label for="" class="control-label">Last Name <span class="text-danger">*</span></label>
							<input type="text" name="lastname" class="form-control form-control-sm" required
								value="<?php echo isset($lastname) ? $lastname : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">First Name <span class="text-danger">*</span></label>
							<input type="text" name="firstname" class="form-control form-control-sm" required
								value="<?php echo isset($firstname) ? $firstname : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Middle Name <span class="text-danger">*</span></label>
							<input type="text" name="middlename" class="form-control form-control-sm" required
								value="<?php echo isset($middlename) ? $middlename : '' ?>">
						</div>
						<div class="row">
							<div class="col-6">
								<div class="form-group">
									<label for="" class="control-label">Extension Name</label>
									<input type="text" name="extname" class="form-control form-control-sm"
										value="<?php echo isset($extname) ? $extname : '' ?>">
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label for="" class="control-label">Gender <span class="text-danger">*</span></label>
									<select name="gender" class="form-control form-control-sm" required>
										<option value="male" <?php echo (isset($gender) && $gender == 'male') ? 'selected' : '' ?>>Male</option>
										<option value="female" <?php echo (isset($gender) && $gender == 'female') ? 'selected' : '' ?>>Female</option>
									</select>
								</div>
							</div>
						</div>
					</div>
					
					<div class="col-md-6">
						<div class="form-group">
							<label for="" class="control-label">Full Address <span class="text-danger">*</span></label>
							<input type="text" name="fulladdress" class="form-control form-control-sm" required
								value="<?php echo isset($fulladdress) ? $fulladdress : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Email <span class="text-danger">*</span></label>
							<input type="email" name="email" class="form-control form-control-sm" required
								value="<?php echo isset($email) ? $email : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Contact Number <span class="text-danger">*</span></label>
							<input type="text" name="contactNo" class="form-control form-control-sm" required
								value="<?php echo isset($contactNo) ? $contactNo : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">RFID No.</label>
							<input type="text" name="rfid_no" class="form-control form-control-sm"
								value="<?php echo isset($rfid_no) ? $rfid_no : '' ?>" <?php echo !$is_edit ? 'required' : '' ?>>
						</div>
						<div class="form-group">
							<label for="" class="control-label">User Status</label>
							<select name="userStatus" class="form-control form-control-sm">
								<option value="1" <?php echo (isset($userStatus) && $userStatus == 1) ? 'selected' : '' ?>>Active</option>
								<option value="0" <?php echo (isset($userStatus) && $userStatus == 0) ? 'selected' : '' ?>>Inactive</option>
							</select>
						</div>
					</div>
				</div>
				
				<hr>
				<div class="col-lg-12 text-right justify-content-center d-flex">
					<button class="btn btn-primary mr-2"><?php echo $is_edit ? 'Update' : 'Save' ?></button>
					<button class="btn btn-secondary" type="button"
						onclick="location.href = 'index.php?page=user_list'">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<style>
	img#cimg {
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100% 100%;
	}
</style>

<script>
	$('#manage_user').submit(function (e) {
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		
		$.ajax({
			url: 'ajax.php?action=save_user',
			data: new FormData($(this)[0]),
			cache: false,
			contentType: false,
			processData: false,
			method: 'POST',
			type: 'POST',
			success: function (resp) {
				if (resp == 1) {
					end_load()
					Swal.fire({
						title: 'Success!',
						text: 'Information <?php echo $is_edit ? 'Updated' : 'Saved' ?> Successfully',
						type: 'success',
						showConfirmButton: false,
						timer: 1500,
						timerProgressBar: true
					}).then(function () {
						location.href = 'index.php?page=user_list';
					});
				} else if (resp == 2) {
					$('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
					$('[name="email"]').addClass("border-danger")
					end_load()
				} else if (resp == 3) {
					$('#msg').html("<div class='alert alert-danger'>User with the same name already exist.</div>");
					$('[name="lastname"]').addClass("border-danger")
					$('[name="firstname"]').addClass("border-danger")
					$('[name="middlename"]').addClass("border-danger")
					end_load()
				} else if (resp == 4) {
					$('#msg').html("<div class='alert alert-danger'>RFID number already exist.</div>");
					$('[name="rfid_no"]').addClass("border-danger")
					end_load()
				}
			}
		})
	})
</script>