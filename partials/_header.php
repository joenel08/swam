<head>
  <meta charset="utf-8">
  <title>SWAM: A Smart Waste Management Solutions for Efficient Collection and Recycling Incentives</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description">
  <meta content="Coderthemes" name="author">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- App favicon -->
  <link rel="shortcut icon" href="\swam\assets\images\cabagan.png">
  <link rel="stylesheet" href="\swam\assets\css\style.css">

  <!-- Sweet Alert-->
  <link href="\swam\assets\libs\sweetalert2\sweetalert2.min.css" rel="stylesheet" type="text/css">
  <!-- Custom box css -->
  <link href="\swam\assets\libs\custombox\custombox.min.css" rel="stylesheet">
  <!-- App css -->
  <link href="\swam\assets\css\bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="\swam\assets\css\icons.min.css" rel="stylesheet" type="text/css">
  <link href="\swam\assets\css\app.min.css" rel="stylesheet" type="text/css">

  
  <!--jquery-->
  <script src="\swam\assets\jquery\jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="\swam\assets\jquery-ui\jquery-ui.min.js"></script>

  <!-- Plugins css-->
  <link href="\swam\assets\libs\bootstrap-tagsinput\bootstrap-tagsinput.css" rel="stylesheet">
  <link href="\swam\assets\libs\switchery\switchery.min.css" rel="stylesheet" type="text/css">
  <link href="\swam\assets\libs\multiselect\multi-select.css" rel="stylesheet" type="text/css">
  <link href="\swam\assets\libs\select2\select2.min.css" rel="stylesheet" type="text/css">
  <link href="\swam\assets\libs\bootstrap-select\bootstrap-select.min.css" rel="stylesheet" type="text/css">
  <link href="\swam\assets\libs\bootstrap-touchspin\jquery.bootstrap-touchspin.min.css" rel="stylesheet">

  <!-- third party css -->
  <link href="assets\libs\datatables\dataTables.bootstrap4.css" rel="stylesheet" type="text/css">
  <link href="assets\libs\datatables\responsive.bootstrap4.css" rel="stylesheet" type="text/css">
  <link href="assets\libs\datatables\buttons.bootstrap4.css" rel="stylesheet" type="text/css">
  <link href="assets\libs\datatables\select.bootstrap4.css" rel="stylesheet" type="text/css">
  <!-- third party css end -->

  <!-- <link rel="shortcut icon" href="\swam\assets\images\favicon.ico"> -->

  <!-- Plugins css -->
  <link href="\swam\assets\libs\dropzone\dropzone.min.css" rel="stylesheet" type="text/css">

  <!-- App css -->
  <link href="assets\css\bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="assets\css\icons.min.css" rel="stylesheet" type="text/css">
  <link href="assets\css\app.min.css" rel="stylesheet" type="text/css">

  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  
    <!-- Plugin css -->
    <!-- <link href="\swam\assets\libs\fullcalendar\fullcalendar.min.css" rel="stylesheet" type="text/css"> -->

  <?php
  date_default_timezone_set("Asia/Manila");
  if (!(isset($_SESSION)))
    include 'db_connect.php';
  ob_start();
  $title = isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : "Home";
  ?>
</head>