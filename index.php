<?php session_start() ?>
<?php
if (!isset($_SESSION['login_id']))
  header('location:home.php');
include 'db_connect.php';

?>
<!DOCTYPE html>
<html lang="en">
<?php include_once("partials/_header.php");

?>

<body>


  <div id="wrapper">
    <?php include_once("partials/_navbar.php"); ?>

    <?php include $_SESSION['login_view_folder'] . '_sidebar.php' ?>

    <div class="content-page">
      <div class="content">
        <!-- Start Content-->
        <div class="container-fluid">
          <!-- start page title -->
          <!-- start page title -->
          <div class="row">
            <div class="col-12">
              <div class="page-title-box">
                <div class="page-title-right">
                  <ol class="breadcrumb m-0">
                    <!-- <li class="breadcrumb-item">S.Y. <?php echo $_SESSION['academic']['year'].', '.$_SESSION['academic']['semester'] ?> Sem</li> -->
                    <li class="breadcrumb-item"><a href="javascript: void(0);">SWAM:</a></li>
                    <li class="breadcrumb-item active">
                      <?php
                      $page = isset($_GET['page']) ? $_GET['page'] : 'home';
                      echo $page != 'home' ? $title : 'Dashboard';
                      ?>
                    </li>
                  </ol>
                </div>

                <div class="d-flex align-items-center">
                  <h4 class="text-primary"><?php if (isset($_SESSION['login_societyName'])){
                    echo $_SESSION['login_societyName'];
                  }else{
                    echo 'Administrator';
                  } ?></h4> <span><i class="font-18 text-muted remixicon-arrow-right-s-line"></i></span> 
                <h4 class="page-title">
                  <?php echo $page != 'home' ? $title : 'Dashboard'; ?>
                </h4>
                </div>
              </div>
            </div>
          </div>
          <!-- end page title -->
          <!-- end page title -->



          <!-- Main content -->
          <section class="content">
            <div class="container-fluid">
              <?php
              $page = isset($_GET['page']) ? $_GET['page'] : 'home';
              if (!file_exists($_SESSION['login_view_folder'] . $page . ".php")) {
                include 'pages-404.html';
              } else {
                include $_SESSION['login_view_folder'] . $page . '.php';

              }
              ?>
            </div><!--/. container-fluid -->



            <!-- /.modal -->
            <div id="uni_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
              aria-hidden="true" style="display: none;">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h4 class="modal-title text-primary"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                  </div>
                  <div class="modal-body">
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-info waves-effect waves-light"
                      onclick="$('#uni_modal form').submit()">Save changes</button>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.modal -->
          </section>
          <!-- /.content -->
        </div>
      </div>
    </div>

  </div>






  <?php include_once("partials/_footer.php"); ?>

  <?php include_once("partials/_footerPlugins.php"); ?>
</body>

</html>