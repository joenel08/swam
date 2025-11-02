<?php
include 'db_connect.php';
$qry = $conn->query("SELECT * FROM points_equivalent_setup where pes_id = ".$_GET['pes_id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
include 'points_equivalent_setup.php';
?>