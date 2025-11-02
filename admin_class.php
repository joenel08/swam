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
		$delete = $this->db->query("DELETE FROM users where id = " . $id);
		if ($delete)
			return 1;
	}


	function activate_user()
	{
		extract($_POST);
		$update = $this->db->query("UPDATE user_list set userStatus = 'active' where id = " . $id);
		if ($update)
			return 1;
	}


	function deactivate_user()
	{
		extract($_POST);
		$update = $this->db->query("UPDATE user_list set userStatus = 'inactive' where id = " . $id);
		if ($update)
			return 1;
	}

	function assign_rfid()
	{
		extract($_POST);
		$rfid_no = $this->db->real_escape_string($rfid_no);

		// Check if RFID already exists
		$check = $this->db->query("SELECT id FROM user_list WHERE rfid_no = '$rfid_no' AND id != '$id'");
		if ($check->num_rows > 0) {
			return 2; // RFID already assigned
		}

		// Assign RFID
		$save = $this->db->query("UPDATE user_list SET rfid_no = '$rfid_no', userStatus = 1 WHERE id = '$id'");

		if ($save) {
			return 1; // success
		}
		return 0; // fail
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
            while($row = $inactive_users_query->fetch_assoc()) {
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
            while($row = $withdrawals_query->fetch_assoc()) {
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
        usort($notifications, function($a, $b) {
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

	function fetch_bin_status()
	{
		$category = $_GET['category'] ?? '';

		$stmt = $this->db->prepare("SELECT bin_distance FROM bin_status WHERE bin_category = ? ORDER BY date_fetch DESC LIMIT 1");
		$stmt->bind_param("s", $category);
		$stmt->execute();
		$result = $stmt->get_result();

		if ($row = $result->fetch_assoc()) {
			echo json_encode(["bin_distance" => $row["bin_distance"]]);
		} else {
			echo json_encode(["bin_distance" => 0]);
		}
	}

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
		$delete = $this->db->query("DELETE FROM price_equivalent_setup where pes_id = " . $id);
		if ($delete)
			return 1;
	}


	function check_rfid()
	{
		$rfid = $this->db->real_escape_string($_POST['rfid']);
		$qry = $this->db->query("SELECT * FROM user_list WHERE rfid_no = '$rfid' AND userStatus = 1");

		if ($qry && $qry->num_rows > 0) {
			$user = $qry->fetch_assoc();

			// Save session for user
			session_start();
			$_SESSION['user_id'] = $user['id'];
			$_SESSION['user_name'] = $user['firstname'] . " " . $user['middlename'] . " " . $user['lastname'] . " " . $user['extname'];

			echo json_encode([
				"valid" => true,
				"message" => "RFID recognized",
				"user" => [
					"id" => $user['id'],
					"name" => $_SESSION['user_name'],
					"email" => $user['email']
				]
			]);
		} else {
			echo json_encode([
				"valid" => false,
				"message" => "RFID not found or user not active."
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
}
