<?php
ob_start();
date_default_timezone_set("Asia/Manila");

$action = $_GET['action'];
include 'admin_class.php';
$crud = new Action();
if($action == 'login'){
	$login = $crud->login();
	if($login)
		echo $login;
}
if($action == 'login2'){
	$login = $crud->login2();
	if($login)
		echo $login;
}
if($action == 'logout'){
	$logout = $crud->logout();
	if($logout)
		echo $logout;
}
// if($action == 'logout2'){
// 	$logout = $crud->logout2();
// 	if($logout)
// 		echo $logout;
// }

if($action == 'signup'){
	$save = $crud->signup();
	if($save)
		echo $save;
}
if($action == 'save_user'){
	$save = $crud->save_user();
	if($save)
		echo $save;
}
if($action == 'update_user'){
	$save = $crud->update_user();
	if($save)
		echo $save;
}
if($action == 'delete_user'){
	$save = $crud->delete_user();
	if($save)
		echo $save;
}
if($action == 'activate_user'){
	$save = $crud->activate_user();
	if($save)
		echo $save;
}

if($action == 'deactivate_user'){
	$save = $crud->deactivate_user();
	if($save)
		echo $save;
}
if($action == 'assign_rfid'){
	$save = $crud->assign_rfid();
	if($save)
		echo $save;
}

if($action == 'fetch_bin_status'){
	$save = $crud->fetch_bin_status();
	if($save)
		echo $save;
}

if($action == 'save_janitor'){
	$save = $crud->save_janitor();
	if($save)
		echo $save;
}
if($action == 'save_points'){
	$save = $crud->save_points();
	if($save)
		echo $save;
}
if($action == 'delete_points'){
	$save = $crud->delete_points();
	if($save)
		echo $save;
}

if($action == 'save_price'){
	$save = $crud->save_price();
	if($save)
		echo $save;
}
if($action == 'delete_price'){
	$save = $crud->delete_price();
	if($save)
		echo $save;
}

if($action == 'check_rfid'){
	$save = $crud->check_rfid();
	if($save)
		echo $save;
}

if($action == 'process_withdrawal'){
	$save = $crud->process_withdrawal();
	if($save)
		echo $save;
}
if($action == 'process_withdrawal_admin'){
	$save = $crud->process_withdrawal_admin();
	if($save)
		echo $save;
}
if($action == 'fetch_monthly_data'){
	$save = $crud->fetch_monthly_data();
	if($save)
		echo json_encode($save);
}
if($action == 'fetch_notification_count'){
	$save = $crud->fetch_notification_count();
	if($save)
		echo json_encode($save);
}
if($action == 'fetch_notifications'){
	$save = $crud->fetch_notifications();
	if($save)
		echo json_encode($save);
}

ob_end_flush();
?>
