<?php
include 'db_connect.php';
$qry = $conn->query("SELECT * FROM price_equivalent_setup where pres_id = ".$_GET['pres_id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
include 'price_equivalent_setup.php';
?>