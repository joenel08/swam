<?php
session_start();
ini_set('display_errors', 1);
class Action
{
	private $db;

	public function __construct()
	{
		ob_start();
		include 'db_connect.php';

		$this->db = $conn;
	}
	function __destruct()
	{
		$this->db->close();
		ob_end_flush();
	}
	function login()
	{
		extract($_POST);

		// Helper function to handle the login process
		function processLogin($qry, $loginType, $viewFolder, $db)
		{
			if ($qry->num_rows > 0) {
				foreach ($qry->fetch_array() as $key => $value) {
					if ($key != 'password' && !is_numeric($key)) {
						$_SESSION['login_' . $key] = $value;
					}
				}
				$_SESSION['login_type'] = $loginType;
				$_SESSION['login_view_folder'] = $viewFolder;

				return 1;
			}
			return 0;
		}

		// Use $this->db to access the database connection
		$db = $this->db;

		// Query for admin user
		$qry = $this->db->query("SELECT *, CONCAT(firstname, ' ', lastname) as name FROM admin_users_list WHERE username = '" . $username . "' AND password = '" . md5($password) . "'");
		if (processLogin($qry, 1, 'admin/', $db)) {
			return 1;
		}

		// // Query for student user with LEFT JOIN to fetch organization info
		// $qry = $this->db->query("
		// SELECT 
		//     s.*, 
		//     CONCAT(s.firstname, ' ', s.lastname) as name, 
		//     o.o_id, o.societyAbbrv, o.societyName, o.societyLogo, o.isSBO 
		// FROM 
		//     student_list s 
		// LEFT JOIN 
		//     organization_list o 
		// ON 
		//     s.org_id = o.o_id 
		// WHERE 
		//     s.username = '" . $username . "' 
		// AND 
		//     s.password = '" . md5($password) . "'");

		// if (processLogin($qry, 2, 'student/', $db)) {
		// 	return 1;
		// }

		return 2; // Invalid login
	}


	function logout()
	{
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:pages-logout.html");
	}
	function login2()
	{
		extract($_POST);
		$qry = $this->db->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM students where student_code = '" . $student_code . "' ");
		if ($qry->num_rows > 0) {
			foreach ($qry->fetch_array() as $key => $value) {
				if ($key != 'password' && !is_numeric($key))
					$_SESSION['rs_' . $key] = $value;
			}
			return 1;
		} else {
			return 3;
		}
	}
	function save_user()
	{
		extract($_POST);
		$data = "";
		foreach ($_POST as $k => $v) {
			if (empty($data)) {
				$data .= " $k='" . $this->db->real_escape_string($v) . "' ";
			} else {
				$data .= ", $k='" . $this->db->real_escape_string($v) . "' ";
			}
		}


		// Email check
		$checkEmail = $this->db->query("SELECT * FROM user_list WHERE email = '$email' " . (!empty($id) ? " AND id != {$id}" : ""))->num_rows;
		if ($checkEmail > 0) {
			return 2; // email already exists
			exit;
		}

		$sql = "
    SELECT * FROM user_list 
    WHERE id != '" . (!empty($id) ? $id : 0) . "'
    AND (
        LOWER(CONCAT_WS(' ', lastname, firstname, middlename, extname)) = LOWER(CONCAT_WS(' ', '$lastname', '$firstname', '$middlename', '$extname'))
        OR LOWER(CONCAT_WS(' ', firstname, middlename, lastname, extname)) = LOWER(CONCAT_WS(' ', '$firstname', '$middlename', '$lastname', '$extname'))
        OR LOWER(CONCAT_WS(' ', middlename, firstname, lastname, extname)) = LOWER(CONCAT_WS(' ', '$middlename', '$firstname', '$lastname', '$extname'))
    )
";
		$result = $this->db->query($sql);

		if (!$result) {
			die("SQL Error: " . $this->db->error . "<br> Query: " . $sql);
		}

		$nameCheck = $result->num_rows;


		if ($nameCheck > 0) {
			return 3; // duplicate full name
			exit;
		}

		// Save or update
		if (empty($id)) {
			$save = $this->db->query("INSERT INTO user_list SET $data");
		} else {
			$save = $this->db->query("UPDATE user_list SET $data WHERE id = $id");
		}

		if ($save) {
			return 1;
		} else {
			die("SQL Error: " . $this->db->error . "<br> Query: " . $sql);
		}
	}


	function save_janitor()
	{
		extract($_POST);
		$data = "";
		foreach ($_POST as $k => $v) {
			if (empty($data)) {
				$data .= " $k='" . $this->db->real_escape_string($v) . "' ";
			} else {
				$data .= ", $k='" . $this->db->real_escape_string($v) . "' ";
			}
		}


		// Email check
		$checkEmail = $this->db->query("SELECT * FROM janitor_list WHERE email = '$email' " . (!empty($id) ? " AND id != {$id}" : ""))->num_rows;
		if ($checkEmail > 0) {
			return 2; // email already exists
			exit;
		}

		$sql = "
    SELECT * FROM user_list 
    WHERE id != '" . (!empty($id) ? $id : 0) . "'
    AND (
        LOWER(CONCAT_WS(' ', lastname, firstname, middlename)) = LOWER(CONCAT_WS(' ', '$lastname', '$firstname', '$middlename'))
        OR LOWER(CONCAT_WS(' ', firstname, middlename, lastname)) = LOWER(CONCAT_WS(' ', '$firstname', '$middlename', '$lastname'))
        OR LOWER(CONCAT_WS(' ', middlename, firstname, lastname)) = LOWER(CONCAT_WS(' ', '$middlename', '$firstname', '$lastname'))
    )
";
		$result = $this->db->query($sql);

		if (!$result) {
			die("SQL Error: " . $this->db->error . "<br> Query: " . $sql);
		}

		$nameCheck = $result->num_rows;


		if ($nameCheck > 0) {
			return 3; // duplicate full name
			exit;
		}

		// Save or update
		if (empty($id)) {
			$save = $this->db->query("INSERT INTO janitor_list SET $data");
		} else {
			$save = $this->db->query("UPDATE janitor_list SET $data WHERE id = $id");
		}

		if ($save) {
			return 1;
		} else {
			die("SQL Error: " . $this->db->error . "<br> Query: " . $sql);
		}
	}
	function signup()
	{
		extract($_POST);
		$data = "";
		foreach ($_POST as $k => $v) {
			if (!in_array($k, array('id', 'cpass')) && !is_numeric($k)) {
				if ($k == 'password') {
					if (empty($v))
						continue;
					$v = md5($v);
				}
				if (empty($data)) {
					$data .= " $k='$v' ";
				} else {
					$data .= ", $k='$v' ";
				}
			}
		}

		$check = $this->db->query("SELECT * FROM users where email ='$email' " . (!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if ($check > 0) {
			return 2;
			exit;
		}
		if (isset($_FILES['img']) && $_FILES['img']['tmp_name'] != '') {
			$fname = strtotime(date('y-m-d H:i')) . '_' . $_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'], 'assets/uploads/' . $fname);
			$data .= ", avatar = '$fname' ";
		}
		if (empty($id)) {
			$save = $this->db->query("INSERT INTO users set $data");
		} else {
			$save = $this->db->query("UPDATE users set $data where id = $id");
		}

		if ($save) {
			if (empty($id))
				$id = $this->db->insert_id;
			foreach ($_POST as $key => $value) {
				if (!in_array($key, array('id', 'cpass', 'password')) && !is_numeric($key))
					$_SESSION['login_' . $key] = $value;
			}
			$_SESSION['login_id'] = $id;
			if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name']))
				$_SESSION['login_avatar'] = $fname;
			return 1;
		}
	}

	function update_user()
	{
		extract($_POST);
		$data = "";
		$type = array("", "users", "faculty_list", "student_list");
		foreach ($_POST as $k => $v) {
			if (!in_array($k, array('id', 'cpass', 'table', 'password')) && !is_numeric($k)) {

				if (empty($data)) {
					$data .= " $k='$v' ";
				} else {
					$data .= ", $k='$v' ";
				}
			}
		}
		$check = $this->db->query("SELECT * FROM {$type[$_SESSION['login_type']]} where email ='$email' " . (!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if ($check > 0) {
			return 2;
			exit;
		}
		if (isset($_FILES['img']) && $_FILES['img']['tmp_name'] != '') {
			$fname = strtotime(date('y-m-d H:i')) . '_' . $_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'], 'assets/uploads/' . $fname);
			$data .= ", avatar = '$fname' ";
		}
		if (!empty($password))
			$data .= " ,password=md5('$password') ";

		if (empty($id)) {
			$save = $this->db->query("INSERT INTO {$type[$_SESSION['login_type']]} set $data");
		} else {
			echo "UPDATE {$type[$_SESSION['login_type']]} set $data where id = $id";
			$save = $this->db->query("UPDATE {$type[$_SESSION['login_type']]} set $data where id = $id");
		}

		if ($save) {
			foreach ($_POST as $key => $value) {
				if ($key != 'password' && !is_numeric($key))
					$_SESSION['login_' . $key] = $value;
			}
			if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name']))
				$_SESSION['login_avatar'] = $fname;
			return 1;
		}
	}
	function delete_user()
	{
		extract($_POST);
		if (isset($_POST['usertype'])) {
			$delete = $this->db->query("DELETE FROM janitor_list where id = " . $id);
		} else {
			$delete = $this->db->query("DELETE FROM users_list where id = " . $id);
		}
		if ($delete)
			return 1;
	}


	function activate_user()
	{
		extract($_POST);
		if (isset($_POST['usertype'])) {
			$update = $this->db->query("UPDATE janitor_list set userStatus = 'active' where id = " . $id);
		} else {
			$update = $this->db->query("UPDATE user_list set userStatus = 'active' where id = " . $id);
		}
		if ($update)
			return 1;
	}


	function deactivate_user()
	{
		extract($_POST);
		if (isset($_POST['usertype'])) {
			$update = $this->db->query("UPDATE janitor_list set userStatus = 'inactive' where id = " . $id);
		} else {
			$update = $this->db->query("UPDATE user_list set userStatus = 'inactive' where id = " . $id);
		}
		if ($update)
			return 1;
	}

	// function assign_rfid()
	// {
	// 	extract($_POST);
	// 	$rfid_no = $this->db->real_escape_string($rfid_no);

	// 	// Check if RFID already exists
	// 	$check = $this->db->query("SELECT id FROM user_list WHERE rfid_no = '$rfid_no' AND id != '$id'");
	// 	if ($check->num_rows > 0) {
	// 		return 2; // RFID already assigned
	// 	}

	// 	// Assign RFID
	// 	$save = $this->db->query("UPDATE user_list SET rfid_no = '$rfid_no', userStatus = 1 WHERE id = '$id'");

	// 	if ($save) {
	// 		return 1; // success
	// 	}
	// 	return 0; // fail
	// }


	function assign_rfid()
	{
		extract($_POST);
		$rfid_no = $this->db->real_escape_string($rfid_no);

		// Check if RFID already exists
		$check = $this->db->query("SELECT id FROM user_list WHERE rfid_no = '$rfid_no' AND id != '$id'");
		if ($check->num_rows > 0) {
			return json_encode(['status' => 'error', 'message' => 'RFID already assigned to another user']);
		}

		// Get user details before update
		$user_query = $this->db->query("SELECT * FROM user_list WHERE id = '$id'");
		if ($user_query->num_rows == 0) {
			return json_encode(['status' => 'error', 'message' => 'User not found']);
		}

		$user = $user_query->fetch_assoc();
		$user_phone = $user['contactNo'];
		$user_email = $user['email'];
		$user_name = $user['firstname'] . ' ' . $user['lastname'];

		// Assign RFID
		$save = $this->db->query("UPDATE user_list SET rfid_no = '$rfid_no', userStatus = 1 WHERE id = '$id'");

		if ($save) {
			// Generate OTP (6 digits)
			$otp = rand(100000, 999999);

			// Save OTP to database (optional, for verification later)
			$this->db->query("UPDATE user_list SET otp = '$otp', otp_expiry = DATE_ADD(NOW(), INTERVAL 10 MINUTE) WHERE id = '$id'");

			// Send SMS
			$sms_result = $this->sendRFIDReadySMS($user_phone, $user_name, $rfid_no, $otp);

			// Send Email
			$email_result = $this->sendRFIDReadyEmail($user_email, $user_name, $rfid_no, $otp);

			return json_encode([
				'status' => 'success',
				'message' => 'RFID assigned successfully. Notifications sent.',
				'sms_sent' => $sms_result['success'],
				'email_sent' => $email_result['success'],
				'user_name' => $user_name
			]);
		}

		return json_encode(['status' => 'error', 'message' => 'Failed to assign RFID']);
	}




	function sendRFIDReadySMS($phone, $user_name, $rfid_no, $otp)
	{
		// Format phone number (Philippines format: +63XXXXXXXXXX)
		$phone = $this->formatPhoneNumber($phone);

		$message = "Hello $user_name! Your RFID ($rfid_no) is ready for pickup at LGU-Cabagan, Municipal Hall. OTP: $otp. Thank you!";

		$url = "https://rest.clicksend.com/v3/sms/send";

		$data = [
			'messages' => [
				[
					'body' => $message,
					'to' => $phone,
					'from' => 'LGU-Cabagan' // Change to your preferred sender ID
				]
			]
		];

		$username = 'joenelespejo6@gmail.com';
		$api_key = '0BDC9A9B-FF42-A4A7-85F4-BABD46C4788C';

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Authorization: Basic ' . base64_encode($username . ':' . $api_key)
		]);

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curl_error = curl_error($ch);
		curl_close($ch);

		error_log("ClickSend SMS to $phone - HTTP Code: $http_code");

		return [
			'success' => ($http_code === 200),
			'http_code' => $http_code,
			'response' => json_decode($response, true),
			'message_sent' => $message
		];
	}

	function formatPhoneNumber($phone)
	{
		// Remove all non-numeric characters
		$phone = preg_replace('/[^0-9]/', '', $phone);

		// If starts with 0, replace with +63
		if (substr($phone, 0, 1) === '0') {
			$phone = '+63' . substr($phone, 1);
		}
		// If starts with 63 but doesn't have +, add it
		elseif (substr($phone, 0, 2) === '63') {
			$phone = '+' . $phone;
		}
		// If starts with 9 (Philippines mobile without country code)
		elseif (strlen($phone) === 10 && substr($phone, 0, 1) === '9') {
			$phone = '+63' . $phone;
		}

		return $phone;
	}

	function sendRFIDReadyEmail($email, $user_name, $rfid_no, $otp)
	{
		try {
			// Load PHPMailer
			require_once 'vendor/autoload.php'; // Adjust path as needed

			// Load mail configuration
			$mail_config = require 'config/mail_config.php';

			$mail = new PHPMailer\PHPMailer\PHPMailer(true);

			// Server settings
			$mail->isSMTP();
			$mail->Host       = $mail_config['smtp']['host'];
			$mail->SMTPAuth   = true;
			$mail->Username   = $mail_config['smtp']['username'];
			$mail->Password   = $mail_config['smtp']['password'];
			$mail->SMTPSecure = $mail_config['smtp']['encryption'];
			$mail->Port       = $mail_config['smtp']['port'];

			// Recipients
			$mail->setFrom($mail_config['smtp']['from_email'], $mail_config['smtp']['from_name']);
			$mail->addAddress($email, $user_name);

			// Content
			$mail->isHTML(true);
			$mail->Subject = 'Your RFID Card is Ready for Pickup - LGU Cabagan';

			// HTML Email Body
			$mail->Body = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                .content { background-color: #f9f9f9; padding: 30px; border-radius: 0 0 5px 5px; }
                .otp-box { background-color: #e9ecef; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; margin: 20px 0; border-radius: 5px; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
                .important { color: #dc3545; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>LGU - Cabagan Municipal Hall</h2>
                    <h3>SWAM System - RFID Notification</h3>
                </div>
                <div class="content">
                    <p>Dear <strong>' . htmlspecialchars($user_name) . '</strong>,</p>
                    
                    <p>We are pleased to inform you that your RFID card has been successfully registered and is now ready for pickup.</p>
                    
                    <div style="background-color: #e9f7fe; padding: 15px; border-left: 4px solid #007bff; margin: 20px 0;">
                        <h4 style="margin-top: 0;">RFID Details:</h4>
                        <p><strong>RFID Number:</strong> ' . htmlspecialchars($rfid_no) . '</p>
                        <p><strong>Pickup Location:</strong> LGU-Cabagan, Municipal Hall</p>
                        <p><strong>Office Hours:</strong> Monday to Friday, 8:00 AM - 5:00 PM</p>
                    </div>
                    
                    <p><strong>One-Time Password (OTP) for verification:</strong></p>
                    <div class="otp-box">' . $otp . '</div>
                    <p class="important">Note: This OTP is valid for 10 minutes only.</p>
                    
                    <p><strong>Required Documents for Pickup:</strong></p>
                    <ul>
                        <li>Valid ID (Government-issued)</li>
                        <li>This OTP for verification</li>
                        <li>Reference Number (if applicable)</li>
                    </ul>
                    
                    <p>Please present this OTP along with your valid ID when claiming your RFID card.</p>
                    
                    <p>If you have any questions or concerns, please contact our office at:</p>
                    <p>📞 <strong>Contact Number:</strong> (078) 123-4567</p>
                    <p>📧 <strong>Email:</strong> lgucabagan@example.com</p>
                    <p>📍 <strong>Address:</strong> Municipal Hall, Cabagan, Isabela</p>
                    
                    <p>Thank you for being part of our Smart Waste Management System!</p>
                    
                    <p>Best regards,<br>
                    <strong>LGU-Cabagan SWAM Team</strong></p>
                </div>
                <div class="footer">
                    <p>This is an automated message. Please do not reply to this email.</p>
                    <p>© ' . date('Y') . ' Municipality of Cabagan - SWAM System. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ';

			// Plain text version for non-HTML email clients
			$mail->AltBody = "Dear $user_name,\n\n" .
				"Your RFID ($rfid_no) is ready for pickup at LGU-Cabagan, Municipal Hall.\n\n" .
				"OTP: $otp\n" .
				"Valid for 10 minutes.\n\n" .
				"Please bring valid ID when claiming.\n\n" .
				"Thank you,\n" .
				"LGU-Cabagan SWAM Team";

			$mail->send();

			error_log("Email sent successfully to: $email");
			return [
				'success' => true,
				'message' => 'Email sent successfully'
			];
		} catch (Exception $e) {
			error_log("Email sending failed to $email: " . $mail->ErrorInfo);
			return [
				'success' => false,
				'error' => $mail->ErrorInfo
			];
		}
	}









	function save_student()
	{
		extract($_POST);
		$data = "";
		foreach ($_POST as $k => $v) {
			if (!in_array($k, array('id', 'cpass', 'password')) && !is_numeric($k)) {
				if (empty($data)) {
					$data .= " $k='$v' ";
				} else {
					$data .= ", $k='$v' ";
				}
			}
		}
		if (!empty($password)) {
			$data .= ", password=md5('$password') ";
		}
		$position = $_POST['position'];
		$org_id = $_POST['org_id'];
		// Check if student with same org_id and position already exists
		$check_query = $this->db->query("SELECT * FROM student_list WHERE org_id = '$org_id' AND position = '$position' " . (!empty($id) ? "AND id != $id" : ""));

		if ($check_query->num_rows > 0) {
			return 3;
		}

		$check = $this->db->query("SELECT * FROM student_list where username ='$username' " . (!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if ($check > 0) {
			return 2;
			exit;
		}
		if (isset($_FILES['img']) && $_FILES['img']['tmp_name'] != '') {
			$fname = strtotime(date('y-m-d H:i')) . '_' . $_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'], 'assets/uploads/' . $fname);
			$data .= ", avatar = '$fname' ";
		}
		if (empty($id)) {
			$save = $this->db->query("INSERT INTO student_list set $data");
		} else {
			$save = $this->db->query("UPDATE student_list set $data where id = $id");
		}

		if ($save) {
			return 1;
		}
	}



	function fetch_notifications()
	{
		$notifications = [];

		// Notifications for newly registered users (inactive users)
		$inactive_users_query = $this->db->query("
            SELECT `id`, `lastname`, `firstname`, `middlename`, `userStatus`, `date_registered` 
            FROM `user_list` 
            WHERE userStatus = 'inactive'
            ORDER BY date_registered DESC
            LIMIT 10
        ");

		// Check if query was successful
		if ($inactive_users_query && $inactive_users_query->num_rows > 0) {
			while ($row = $inactive_users_query->fetch_assoc()) {
				$notifications[] = [
					'type' => 'new_user',
					'user_id' => $row['id'],
					'title' => 'New User Registration',
					'message' => $row['firstname'] . ' ' . $row['lastname'] . ' has registered and needs approval',
					'timestamp' => $row['date_registered']
				];
			}
		}

		// Notifications for withdrawals
		$withdrawals_query = $this->db->query("
            SELECT w.withdrawal_id, w.user_id, w.item_id, w.points_used, w.withdrawal_date, w.status,
                   u.firstname, u.lastname, i.item_name
            FROM `withdrawals` w
            LEFT JOIN `user_list` u ON w.user_id = u.id
            LEFT JOIN `item_list` i ON w.item_id = i.item_id
            WHERE w.status = 'pending'
            ORDER BY w.withdrawal_date DESC
            LIMIT 10
        ");

		// Check if query was successful
		if ($withdrawals_query && $withdrawals_query->num_rows > 0) {
			while ($row = $withdrawals_query->fetch_assoc()) {
				$notifications[] = [
					'type' => 'withdrawal',
					'withdrawal_id' => $row['withdrawal_id'],
					'title' => 'Withdrawal Request',
					'message' => $row['firstname'] . ' ' . $row['lastname'] . ' requested to withdraw ' . $row['item_name'],
					'points' => $row['points_used'],
					'timestamp' => $row['withdrawal_date']
				];
			}
		}

		// Sort notifications by timestamp (newest first)
		usort($notifications, function ($a, $b) {
			return strtotime($b['timestamp']) - strtotime($a['timestamp']);
		});

		echo json_encode($notifications);
	}

	function fetch_notification_count()
	{
		$unread_count = 0;

		// Count inactive users
		$user_count_query = $this->db->query("
            SELECT COUNT(*) as count FROM `user_list` 
            WHERE userStatus = 'inactive'
        ");

		if ($user_count_query) {
			$user_count = $user_count_query->fetch_assoc()['count'];
			$unread_count += $user_count;
		}

		// Count pending withdrawal requests
		$withdrawal_count_query = $this->db->query("
            SELECT COUNT(*) as count FROM `withdrawals` 
            WHERE status = 'pending'
        ");

		if ($withdrawal_count_query) {
			$withdrawal_count = $withdrawal_count_query->fetch_assoc()['count'];
			$unread_count += $withdrawal_count;
		}

		echo json_encode(['unread_count' => $unread_count]);
	}

	function mark_notification()
	{
		$data = json_decode(file_get_contents('php://input'), true);

		// Check if the 'file_id' is present in the parsed data

		$file_id = $data['file_id'];
		// Proceed with your logic for marking the notification as read


		$query = "UPDATE fileuploads SET is_read = 1 WHERE file_id = ?";
		$stmt = $this->db->prepare($query);
		$stmt->bind_param('i', $file_id);
		$stmt->execute();

		echo json_encode(['status' => 'success']);
	}

	function mark_all_notification()
	{
		$query = "UPDATE fileuploads SET is_read = 1 WHERE is_read = 0"; // Assuming read_status = 0 means unread
		$result = mysqli_query($this->db, $query);

		// Check if the query was successful
		if ($result) {
			echo json_encode(['status' => 'success']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Failed to mark all notifications as read']);
		}
	}

	// function fetch_bin_status()
	// {
	// 	$category = $_GET['category'] ?? '';

	// 	$stmt = $this->db->prepare("SELECT bin_distance FROM bin_status WHERE bin_category = ? ORDER BY date_fetch DESC LIMIT 1");
	// 	$stmt->bind_param("s", $category);
	// 	$stmt->execute();
	// 	$result = $stmt->get_result();

	// 	if ($row = $result->fetch_assoc()) {
	// 		echo json_encode(["bin_distance" => $row["bin_distance"]]);
	// 	} else {
	// 		echo json_encode(["bin_distance" => 0]);
	// 	}
	// }




	function save_points()
	{

		extract($_POST);
		$data = "";
		foreach ($_POST as $k => $v) {
			if (empty($data)) {
				$data .= " $k='$v' ";
			} else {
				$data .= ", $k='$v' ";
			}
		}
		if (empty($pes_id)) {
			$save = $this->db->query("INSERT INTO points_equivalent_setup set $data");
		} else {

			$save = $this->db->query("UPDATE points_equivalent_setup set $data where pes_id = $pes_id");
		}

		if ($save) {
			echo json_encode(['status' => 'success', 'message' => 'Points equivalent saved successfully!']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Failed to save.']);
			echo $this->db->error;
		}
	}

	function delete_points()
	{
		extract($_POST);
		$delete = $this->db->query("DELETE FROM points_equivalent_setup where pes_id = " . $id);
		if ($delete)
			return 1;
	}

	function save_price()
	{

		extract($_POST);
		$data = "";
		foreach ($_POST as $k => $v) {
			if (empty($data)) {
				$data .= " $k='$v' ";
			} else {
				$data .= ", $k='$v' ";
			}
		}
		if (empty($pres_id)) {
			$save = $this->db->query("INSERT INTO price_equivalent_setup set $data");
		} else {

			$save = $this->db->query("UPDATE price_equivalent_setup set $data where pres_id = $pres_id");
		}

		if ($save) {
			echo json_encode(['status' => 'success', 'message' => 'Price equivalent saved successfully!']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Failed to save.']);
			echo $this->db->error;
		}
	}

	function delete_price()
	{
		extract($_POST);
		$delete = $this->db->query("DELETE FROM price_equivalent_setup where pres_id = " . $id);
		if ($delete)
			return 1;
	}


	// function check_rfid()
	// {
	// 	$rfid = $this->db->real_escape_string($_POST['rfid']);
	// 	$qry = $this->db->query("SELECT * FROM user_list WHERE rfid_no = '$rfid' AND userStatus = 1");

	// 	if ($qry && $qry->num_rows > 0) {
	// 		$user = $qry->fetch_assoc();

	// 		// Save session for user
	// 		session_start();
	// 		$_SESSION['user_id'] = $user['id'];
	// 		$_SESSION['user_name'] = $user['firstname'] . " " . $user['middlename'] . " " . $user['lastname'] . " " . $user['extname'];

	// 		echo json_encode([
	// 			"valid" => true,
	// 			"message" => "RFID recognized",
	// 			"user" => [
	// 				"id" => $user['id'],
	// 				"name" => $_SESSION['user_name'],
	// 				"email" => $user['email']
	// 			]
	// 		]);
	// 	} else {
	// 		echo json_encode([
	// 			"valid" => false,
	// 			"message" => "RFID not found or user not active."
	// 		]);
	// 	}
	// }
	function check_rfid()
	{
		try {
			// Check if RFID is provided
			if (!isset($_POST['rfid']) || empty(trim($_POST['rfid']))) {
				return json_encode([
					"valid" => false,
					"message" => "No RFID provided"
				]);
			}

			$rfid = trim($_POST['rfid']);

			// Debug log
			error_log("Original RFID received: " . $rfid);

			// Clean input - remove non-numeric
			$rfid = preg_replace('/[^0-9]/', '', $rfid);

			// Check for duplicate pattern (20 chars -> 10 chars)
			if (strlen($rfid) == 20) {
				$first_half = substr($rfid, 0, 10);
				$second_half = substr($rfid, 10);

				if ($first_half === $second_half) {
					$rfid = $first_half; // Use only first half
					error_log("Duplicate detected, using: " . $rfid);
				}
			}

			// If still not 10 digits, try to get last 10 digits
			if (strlen($rfid) > 10) {
				$rfid = substr($rfid, -10);
				error_log("Trimming to last 10 digits: " . $rfid);
			}

			error_log("Final RFID to check: " . $rfid);

			// Escape for SQL
			$rfid_clean = $this->db->real_escape_string($rfid);

			// Query with exact match first
			$qry = $this->db->query("SELECT * FROM user_list WHERE rfid_no = '$rfid_clean' AND userStatus = 1");

			if ($qry && $qry->num_rows > 0) {
				$user = $qry->fetch_assoc();

				// Start session if not already started
				if (session_status() == PHP_SESSION_NONE) {
					session_start();
				}

				$_SESSION['user_id'] = $user['id'];
				$_SESSION['user_name'] = trim($user['firstname'] . " " . $user['middlename'] . " " . $user['lastname'] . " " . $user['extname']);

				return json_encode([
					"valid" => true,
					"message" => "RFID recognized",
					"user" => [
						"id" => $user['id'],
						"name" => $_SESSION['user_name'],
						"email" => $user['email']
					]
				]);
			} else {
				// Try partial match as fallback
				$qry2 = $this->db->query("SELECT * FROM user_list WHERE rfid_no LIKE '%$rfid_clean%' AND userStatus = 1");

				if ($qry2 && $qry2->num_rows > 0) {
					$user = $qry2->fetch_assoc();

					if (session_status() == PHP_SESSION_NONE) {
						session_start();
					}

					$_SESSION['user_id'] = $user['id'];
					$_SESSION['user_name'] = trim($user['firstname'] . " " . $user['middlename'] . " " . $user['lastname'] . " " . $user['extname']);

					return json_encode([
						"valid" => true,
						"message" => "RFID recognized (partial match)",
						"user" => [
							"id" => $user['id'],
							"name" => $_SESSION['user_name'],
							"email" => $user['email']
						]
					]);
				}

				return json_encode([
					"valid" => false,
					"message" => "RFID not found or user not active."
				]);
			}
		} catch (Exception $e) {
			error_log("RFID check error: " . $e->getMessage());
			return json_encode([
				"valid" => false,
				"message" => "Server error: " . $e->getMessage()
			]);
		}
	}
	function process_withdrawal()
	{
		$user_id = $_SESSION['user_id'];
		$item_id = $_POST['item_id'];
		$points_used = $_POST['points_used'];

		// Get user's total points
		$points_query = "SELECT SUM(points) as total_points FROM user_points WHERE user_id = $user_id";
		$points_result = $this->db->query($points_query);
		$points_row = $points_result->fetch_assoc();
		$total_points = $points_row['total_points'];

		// Check if user has enough points
		if ($total_points >= $points_used) {
			// Get user information (assuming you have a users table)

			// Insert withdrawal record
			$insert_query = "INSERT INTO withdrawals (user_id, item_id, points_used) 
                         VALUES ($user_id, $item_id, $points_used)";

			if ($this->db->query($insert_query)) {
				// Success
				echo json_encode(['success' => true, 'message' => 'Withdrawal request submitted successfully']);
			} else {
				// Error
				echo json_encode(['success' => false, 'message' => 'Database error: ' . $this->db->error]);
			}
		} else {
			echo json_encode(['success' => false, 'message' => 'User information not found']);
		}
	}

	function process_withdrawal_admin()
	{
		$withdrawal_id = $_POST['withdrawal_id'];
		$action = $_POST['action'];

		// Get withdrawal details
		$qry = $this->db->query("SELECT * FROM withdrawals WHERE withdrawal_id = '$withdrawal_id'");
		if ($qry->num_rows == 0) {
			echo json_encode(['success' => false, 'message' => 'Withdrawal request not found.']);
			exit;
		}

		$withdrawal = $qry->fetch_assoc();
		$user_id = $withdrawal['user_id'];
		$points_used = $withdrawal['points_used'];

		if ($action == 'approve') {
			// Update withdrawal status
			$this->db->query("UPDATE withdrawals SET status = 'approved' WHERE withdrawal_id = '$withdrawal_id'");

			// Optionally, you can deduct points from user_points table here
			// $conn->query("UPDATE user_points SET ... WHERE user_id = '$user_id'");
			$this->db->query("UPDATE withdrawals SET status = 'approved' WHERE withdrawal_id = '$withdrawal_id'");


			echo json_encode(['success' => true, 'message' => 'Withdrawal request approved successfully.']);
		} elseif ($action == 'reject') {
			// Update withdrawal status
			$this->db->query("UPDATE withdrawals SET status = 'rejected' WHERE withdrawal_id = '$withdrawal_id'");

			echo json_encode(['success' => true, 'message' => 'Withdrawal request rejected successfully.']);
		} else {
			echo json_encode(['success' => false, 'message' => 'Invalid action.']);
		}

		exit;
	}

	function fetch_monthly_data()
	{



		$month = isset($_GET['month']) ? $_GET['month'] : 'all';
		$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

		// Build SQL condition
		$where = "WHERE YEAR(p.date_added) = '$year'";
		if ($month !== 'all') {
			$where .= " AND MONTH(p.date_added) = '$month'";
		}

		// Query: total disposed grouped by gender and day (for that month)
		$query = $this->db->query("
    SELECT 
        u.gender,
        DATE(p.date_added) AS label,
        SUM(p.item_count) AS total_disposed
    FROM user_points p
    INNER JOIN user_list u ON p.user_id = u.id
    $where
    GROUP BY u.gender, label
    ORDER BY label ASC
");

		$data = [
			'male' => [],
			'female' => [],
			'labels' => []
		];

		while ($row = $query->fetch_assoc()) {
			$label = date('M d', strtotime($row['label']));
			if (!in_array($label, $data['labels'])) $data['labels'][] = $label;

			$gender = strtolower($row['gender']);
			$data[$gender][$label] = $row['total_disposed'];
		}

		// Normalize values
		foreach ($data['labels'] as $label) {
			if (!isset($data['male'][$label])) $data['male'][$label] = 0;
			if (!isset($data['female'][$label])) $data['female'][$label] = 0;
		}

		$title = ($month === 'all')
			? "Garbage Disposal Trends for Year $year (Male vs Female)"
			: "Garbage Disposal Trends for " . date("F", mktime(0, 0, 0, $month, 1)) . " $year (Male vs Female)";

		$response = [
			'labels' => $data['labels'],
			'male' => array_values($data['male']),
			'female' => array_values($data['female']),
			'title' => $title
		];


		return $response;
	}













	function fetch_bin_status()
{
    $category = $_GET['category'] ?? '';
    
    // Validate category
    $valid_categories = ['metal', 'non-Metal', 'plastic bottle'];
    if (!in_array($category, $valid_categories)) {
        echo json_encode(["bin_distance" => 0, "error" => "Invalid category"]);
        return;
    }

    // Get latest bin distance
    $stmt = $this->db->prepare("SELECT bin_distance, bin_id, date_fetch FROM bin_status WHERE bin_category = ? ORDER BY date_fetch DESC LIMIT 1");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $bin_distance = $row["bin_distance"];
        $bin_id = $row["bin_id"];
        $last_updated = $row["date_fetch"];
        
        // Check if bin is 90% or more full
        if ($bin_distance >= 90) {
            // Check if we've already sent notification in the last hour
            $one_hour_ago = date('Y-m-d H:i:s', strtotime('-1 hour'));
            $check_stmt = $this->db->prepare("
                SELECT COUNT(*) as notification_count 
                FROM bin_notifications 
                WHERE bin_category = ? 
                AND bin_distance >= 90 
                AND sent_at > ?
            ");
            $check_stmt->bind_param("ss", $category, $one_hour_ago);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result()->fetch_assoc();
            
            // Only send notification if none sent in last hour
            if ($check_result['notification_count'] == 0) {
                $this->notifyJanitors($category, $bin_distance, $bin_id);
            }
        }
        
        echo json_encode([
            "bin_distance" => $bin_distance,
            "bin_id" => $bin_id,
            "last_updated" => $last_updated,
            "status" => $this->getBinStatus($bin_distance)
        ]);
    } else {
        echo json_encode(["bin_distance" => 0, "status" => "No data"]);
    }
}

function getBinStatus($distance)
{
    if ($distance >= 90) return 'CRITICAL';
    if ($distance >= 75) return 'FULL';
    if ($distance >= 10) return 'HALF FULL';
    return 'EMPTY';
}

function notifyJanitors($bin_category, $bin_distance, $bin_id = null)
{
    // Get all active janitors
    $janitors_stmt = $this->db->query("
        SELECT id, firstname, lastname, contact_no, email 
        FROM janitor_list 
        WHERE userStatus = 1 
        AND (contact_no IS NOT NULL OR email IS NOT NULL)
    ");
    
    $notification_results = [
        'sms_sent' => 0,
        'email_sent' => 0,
        'total_janitors' => 0,
        'failed_attempts' => []
    ];
    
    $bin_display_names = [
        'metal' => 'Metal Bin',
        'non-Metal' => 'Non-Metal Bin', 
        'plastic bottle' => 'Plastic Bottle Bin'
    ];
    
    $bin_name = $bin_display_names[$bin_category] ?? $bin_category;
    
    while ($janitor = $janitors_stmt->fetch_assoc()) {
        $notification_results['total_janitors']++;
        $janitor_name = $janitor['firstname'] . ' ' . $janitor['lastname'];
        
        // Prepare message
        $message = "ALERT: {$bin_name} is {$bin_distance}% full (CRITICAL LEVEL). Immediate emptying required.";
        
        // Send SMS if contact number exists
        if (!empty($janitor['contact_no'])) {
            $sms_result = $this->sendBinAlertSMS($janitor['contact_no'], $janitor_name, $bin_name, $bin_distance);
            
            if ($sms_result['success']) {
                $notification_results['sms_sent']++;
                
                // Log SMS notification
                $this->logNotification($bin_category, $bin_distance, 'sms', $janitor['id'], $janitor['contact_no'], $message);
            } else {
                $notification_results['failed_attempts'][] = [
                    'janitor' => $janitor_name,
                    'type' => 'sms',
                    'error' => $sms_result['error'] ?? 'Unknown error'
                ];
            }
        }
        
        // Send Email if email exists
        if (!empty($janitor['email'])) {
            $email_result = $this->sendBinAlertEmail($janitor['email'], $janitor_name, $bin_name, $bin_distance, $bin_id);
            
            if ($email_result['success']) {
                $notification_results['email_sent']++;
                
                // Log email notification
                $this->logNotification($bin_category, $bin_distance, 'email', $janitor['id'], $janitor['email'], $message);
            } else {
                $notification_results['failed_attempts'][] = [
                    'janitor' => $janitor_name,
                    'type' => 'email',
                    'error' => $email_result['error'] ?? 'Unknown error'
                ];
            }
        }
    }
    
    // Log overall notification result
    error_log("Bin Alert Notification: {$bin_name} at {$bin_distance}% - SMS: {$notification_results['sms_sent']}, Email: {$notification_results['email_sent']}, Total: {$notification_results['total_janitors']}");
    
    return $notification_results;
}

function logNotification($bin_category, $bin_distance, $type, $janitor_id, $sent_to, $message)
{
    $stmt = $this->db->prepare("
        INSERT INTO bin_notifications 
        (bin_category, bin_distance, notification_type, janitor_id, sent_to, message) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sdssss", $bin_category, $bin_distance, $type, $janitor_id, $sent_to, $message);
    $stmt->execute();
}
function sendBinAlertSMS($phone, $janitor_name, $bin_name, $bin_distance)
{
    // Format phone number
    $phone = $this->formatPhoneNumber($phone);
    
    $message = "URGENT: {$bin_name} is {$bin_distance}% full (CRITICAL). Please empty immediately. - LGU Cabagan SWAM System";
    
    $url = "https://rest.clicksend.com/v3/sms/send";
    
    $data = [
        'messages' => [
            [
                'body' => $message,
                'to' => $phone,
                'from' => 'LGU-Cabagan'
            ]
        ]
    ];
    
    $username = 'joenelespejo6@gmail.com';
    $api_key = '0BDC9A9B-FF42-A4A7-85F4-BABD46C4788C';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($username . ':' . $api_key)
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    if ($curl_error) {
        error_log("Bin Alert SMS Error to {$phone}: " . $curl_error);
        return [
            'success' => false,
            'error' => $curl_error
        ];
    }
    
    $success = ($http_code === 200);
    
    if (!$success) {
        error_log("Bin Alert SMS Failed to {$phone}: HTTP {$http_code}, Response: {$response}");
    }
    
    return [
        'success' => $success,
        'http_code' => $http_code,
        'response' => json_decode($response, true),
        'message' => $message
    ];
}

function sendBinAlertEmail($email, $janitor_name, $bin_name, $bin_distance, $bin_id = null)
{
    try {
        // Load PHPMailer
        require_once 'vendor/autoload.php';
        
        // Load mail configuration
        $mail_config = require 'config/mail_config.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = $mail_config['smtp']['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $mail_config['smtp']['username'];
        $mail->Password   = $mail_config['smtp']['password'];
        $mail->SMTPSecure = $mail_config['smtp']['encryption'];
        $mail->Port       = $mail_config['smtp']['port'];
        
        // Recipients
        $mail->setFrom($mail_config['smtp']['from_email'], $mail_config['smtp']['from_name']);
        $mail->addAddress($email, $janitor_name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = "URGENT: {$bin_name} Needs Immediate Attention - LGU Cabagan SWAM";
        
        // HTML Email Body
        $mail->Body = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #dc3545; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                .content { background-color: #fff; padding: 30px; border: 1px solid #ddd; border-radius: 0 0 5px 5px; }
                .alert-box { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 20px 0; border-radius: 5px; }
                .bin-info { background-color: #f8f9fa; padding: 15px; margin: 20px 0; border-left: 4px solid #dc3545; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
                .urgent { color: #dc3545; font-weight: bold; }
                .action-btn { display: inline-block; padding: 10px 20px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>🚨 URGENT BIN ALERT</h2>
                    <h3>LGU - Cabagan SWAM System</h3>
                </div>
                <div class="content">
                    <p>Dear <strong>' . htmlspecialchars($janitor_name) . '</strong>,</p>
                    
                    <div class="alert-box">
                        <h3 style="color: #dc3545; margin-top: 0;">⚠️ IMMEDIATE ACTION REQUIRED</h3>
                        <p>One of the waste bins has reached a critical fill level and requires immediate emptying.</p>
                    </div>
                    
                    <div class="bin-info">
                        <h4 style="margin-top: 0;">Bin Details:</h4>
                        <p><strong>Bin Name:</strong> ' . htmlspecialchars($bin_name) . '</p>
                        <p><strong>Current Fill Level:</strong> <span class="urgent">' . $bin_distance . '%</span></p>
                        <p><strong>Status:</strong> <span class="urgent">CRITICAL - Needs Emptying</span></p>
                        ' . ($bin_id ? '<p><strong>Bin ID:</strong> ' . htmlspecialchars($bin_id) . '</p>' : '') . '
                        <p><strong>Alert Time:</strong> ' . date('F j, Y, g:i a') . '</p>
                    </div>
                    
                    <p><strong>Required Action:</strong></p>
                    <ul>
                        <li>Proceed to the bin location immediately</li>
                        <li>Empty the bin completely</li>
                        <li>Ensure proper waste segregation</li>
                        <li>Update bin status in the system after emptying</li>
                    </ul>
                    
                    <p><strong>Standard Operating Procedure:</strong></p>
                    <ol>
                        <li>Wear appropriate PPE (gloves, mask)</li>
                        <li>Check waste segregation (metal, non-metal, plastic)</li>
                        <li>Empty bin into designated collection vehicle</li>
                        <li>Clean the bin area if necessary</li>
                        <li>Mark as emptied in the SWAM system</li>
                    </ol>
                    
                    <p>For any issues or if the bin has already been emptied, please contact:</p>
                    <p>📞 <strong>Supervisor:</strong> (078) 123-4567</p>
                    <p>📧 <strong>Email:</strong> waste.management@lgucabagan.gov.ph</p>
                    
                    <p>Thank you for your prompt attention to this matter.</p>
                    
                    <p>Best regards,<br>
                    <strong>LGU-Cabagan Waste Management Team</strong></p>
                </div>
                <div class="footer">
                    <p>This is an automated alert from the Smart Waste Management System.</p>
                    <p>© ' . date('Y') . ' Municipality of Cabagan. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ';
        
        // Plain text version
        $mail->AltBody = "URGENT BIN ALERT\n\n" .
                        "Dear {$janitor_name},\n\n" .
                        "{$bin_name} is at {$bin_distance}% capacity (CRITICAL LEVEL).\n\n" .
                        "IMMEDIATE ACTION REQUIRED: Please empty this bin immediately.\n\n" .
                        "Bin: {$bin_name}\n" .
                        "Level: {$bin_distance}%\n" .
                        "Status: CRITICAL\n" .
                        "Time: " . date('F j, Y, g:i a') . "\n\n" .
                        "Contact Supervisor if any issues: (078) 123-4567\n\n" .
                        "LGU-Cabagan Waste Management Team";
        
        $mail->send();
        
        error_log("Bin alert email sent to: {$email} for {$bin_name}");
        return [
            'success' => true,
            'message' => 'Email sent successfully'
        ];
        
    } catch (Exception $e) {
        error_log("Bin alert email failed to {$email}: " . $e->getMessage());
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}
}
