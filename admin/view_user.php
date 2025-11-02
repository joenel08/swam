<?php include '../db_connect.php' ?>
<?php
if (isset($_GET['id'])) {
  $qry = $conn->query("SELECT *, concat(firstname,' ',middlename,' ',lastname,' ',extname) as name from user_list where id = " . $_GET['id'])->fetch_array();
  foreach ($qry as $k => $v) {
    $$k = $v;
  }

}
?>

<div class="card-widget widget-user p-3">




  <div class="text-center">
    <!-- <img src="assets\uploads\<?php echo $avatar ?>" class="rounded-circle avatar-xl img-thumbnail" alt="profile-image"> -->

    <h4 class="mb-0"><?php echo $name ?></h4>
    <p class="text-muted"></p>

    <!-- <button type="button" class="btn btn-success btn-xs waves-effect mb-2 waves-light">Follow</button>
    <button type="button" class="btn btn-danger btn-xs waves-effect mb-2 waves-light">Message</button> -->

    <div class="text-left mt-3">
      <h4 class="font-13 text-uppercase">About User :</h4>
      <p class="text-muted font-13">
      <strong>Gender :</strong>
      <span class="ml-2"> <?php echo $gender; ?></span>
      </p>
      <p class="text-muted font-13">
      <strong>Full Address :</strong>
      <span class="ml-2"> <?php echo $fulladdress; ?></span>
      </p>
      <p class="text-muted mb-2 font-13"><strong>Email :</strong> <span class="ml-2"><?php echo $email ?></span></p>

      <p class="text-muted mb-2 font-13"><strong>Contact No. :</strong><span class="ml-2 text-uppercase"><?php echo $contactNo ?></span></p>

      <p class="text-muted mb-2 font-13"><strong>User Status :</strong> 
    <?php
    if($userStatus == 'active'){
      echo '<span class="ml-2 badge badge-primary">Active</span>';
    }else{
      echo '<span class="ml-2 badge badge-danger">In-active</span>';

    }
    
    ?>

    </p>

    

      <!-- <p class="text-muted mb-1 font-13"><strong>Location :</strong> <span class="ml-2">USA</span></p> -->
    </div>

    
  </div> <!-- end card-box -->
  <style>
    #uni_modal .modal-footer {
      display: none
    }

    #uni_modal .modal-footer.display {
      display: flex
    }
  </style>