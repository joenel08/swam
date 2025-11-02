<!DOCTYPE html>
<html lang="en">
<?php include_once("partials/_header.php"); ?>


<body>
    <div class="account-pages mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card">

                        <div class="card-body p-4 text-center">

                            <div class="text-center">
                                <a href="index.php">
                                    <!-- <span><img src="assets\images\logo-dark.png" alt="" height="22"></span> -->
                                    <span><img src="\swam\assets\images\cabagan.png" alt="" height="100"></span>
                                </a>
                                <h3>Welcome to SWAM: A Smart Waste Management Solutions for
                                    Efficient Collection and Recycling Incentives</h3>
                                <p class="text-muted">Please fill-up the following information to obtain an
                                    RFID card.</p>
                            </div>

                            <!-- <form action="" id="rfid_tap"> -->


                            <div class="form-group mb-0 mt-0">

                                <form action="" id="manage_user">
                                        <input type="hidden" name="id" class="form-control" id="">

                                    <div class="form-group">
                                        <label for="" class="text-left w-100">Lastname <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="lastname" class="form-control" id="">
                                    </div>
                                    <div class="form-group">
                                        <label for="" class="text-left w-100">Firstname <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="firstname" class="form-control" id="">
                                    </div>
                                    <div class="form-group">
                                        <label for="" class="text-left w-100">Middlename <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="middlename" class="form-control" id="">
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="" class="text-left w-100">Extension Name</label>
                                                <input type="text" name="extname" class="form-control" id="">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="" class="text-left w-100">Gender <span
                                                        class="text-danger">*</span></label>
                                                <select name="gender" id="" class="form-control">
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="" class="control-label text-left w-100">Full Address <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="fulladdress" class="form-control" id="">
                                    </div>
                                    <div class="form-group">
                                        <label for="" class="text-left w-100">Email <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="email" class="form-control" id="">
                                    </div>
                                    <div class="form-group">
                                        <label for="" class="text-left w-100">Contact Number <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="contactNo" class="form-control" id="">
                                    </div>

                                    <div class="col-lg-12 text-right justify-content-center d-flex">
                                        <button class="btn btn-primary mr-2">Submit</button>
                                        <button class="btn btn-secondary" type="button"
                                            onclick="location.href = 'index.php'">Cancel</button>
                                    </div>
                                </form>

                            </div>


                            <!-- </form> -->
                        </div> <!-- end card-body -->
                    </div>

                    <!-- end row -->

                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->


    <footer class="footer footer-alt">
        2025 &copy; <a href="" class="text-muted">Municipality of Cabagan - SWAM: A Smart Waste Management Solutions for
            Efficient Collection and Recycling Incentives</a>
    </footer>

    <?php include_once("partials/_footerPlugins.php"); ?>
    <script>

        $('#manage_user').submit(function (e) {
            e.preventDefault()
            $('input').removeClass("border-danger")
            start_load()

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
                            text: 'Information Saved Successfully! Please wait for the confirmation of your registration.',
                            type: 'success',  
                            showConfirmButton: false,  // Hides the confirmation button
                            timer: 2500,  
                            timerProgressBar: true  // Adds a progress bar to show the countdown
                        }).then(function () {
                            // Redirect after the timer ends
                            location.href = 'index.php';
                        });
                    } else if (resp == 2) {
                        $('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
                        $('[name="email"]').addClass("border-danger")
                        end_load()
                    }
                    else if (resp == 3) {
                        $('#msg').html("<div class='alert alert-danger'>Officer with the same name already exist.</div>");
                        $('[name="lastname"]').addClass("border-danger")
                        $('[name="firstname"]').addClass("border-danger")
                        $('[name="middlename"]').addClass("border-danger")
                        end_load()
                    }
                }
            })
        })
    </script>
</body>

</html>