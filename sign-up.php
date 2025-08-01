<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

include('includes/db-connection.php');
include('includes/reset-tables.php');
include('includes/create-tuples.php');
include('includes/print-tuples.php');
connectToDB();


// The next tag tells the web server to stop parsing the text as PHP. Use the
// pair of tags wherever the content switches to PHP
?>

<html>

<head>
	<title>Language Exchange</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
	<?php include 'includes/header.php'; ?>

	<div class="container col-xl-10 col-xxl-8 px-4 py-5"> 
		<div class="row align-items-center g-lg-5 py-5"> 
			<div class="col-lg-7 text-center text-lg-start"> 
				<h1 class="display-4 fw-bold lh-1 text-body-emphasis mb-3">Vertically centered hero sign-up form</h1> 
				<p class="col-lg-10 fs-4">Below is an example form built entirely with Bootstrap’s form controls. Each required form group has a validation state that can be triggered by attempting to submit the form without completing it.</p> 
			</div> 
			<div class="col-md-10 mx-auto col-lg-5"> 
				<form action="sign-up.php" method="POST" class="p-4 p-md-5 border rounded-3 bg-body-tertiary"> 
					<div class="form-floating mb-3"> 
						<input type="text" class="form-control" id="user_id" name="user_id" placeholder="U001" required> 
						<label for="user_id">User ID</label> 
					</div> 
					<div class="form-floating mb-3"> 
						<input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required> 
						<label for="email">Email Address</label> 
					</div> 
					<div class="checkbox mb-3"> 
						<label> 
							<input type="checkbox" value="remember-me"> Remember me
						</label>
					</div> 
					<button type="submit" name="insertSubmit" value="true" class="w-100 btn btn-lg btn-primary">Sign up</button> 
					<hr class="my-4"> 
					<small class="text-body-secondary">By clicking Sign up, you agree to the terms of use.</small>
				</form> 
			</div> 
		</div> 
	</div>


	<h2>Reset</h2>
	<p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>

	<form method="POST" action="sign-up.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Display Tuples in Users</h2>
	<form method="GET" action="sign-up.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>


	<?php
	// The following code will be parsed as PHP

	function handleResetRequest()
	{
		resetUsersTable();
		insertUsersData();
	}

	function showAlertAndFade($id, $message) {
		echo '<div id="' . htmlspecialchars($id) . '" class="alert alert-danger d-flex align-items-center fixed-top w-100 justify-content-center" role="alert">';
		echo '<div>' . htmlspecialchars($message) . '</div>';
		echo '</div>';
		echo <<<EOT
		<script>
		setTimeout(function() {
			const alert = document.getElementById('$id');
			if (alert) {
				alert.style.transition = 'opacity 0.5s ease-out';
				alert.style.opacity = '0';
				setTimeout(() => alert.remove(), 500);
			}
		}, 2000);
		</script>
		EOT;
	}

	function checkUserIDOrEmailExists()
	{
		global $db_conn;
		$user_id = $_POST['user_id'];
		$email = $_POST['email'];

		$checkUser = executePlainSQL("SELECT COUNT(*) FROM Users WHERE user_id = '" . $user_id . "'");
		$rowUser = oci_fetch_row($checkUser);
		if ($rowUser[0] > 0) {
			showAlertAndFade('userAlertMessage', 'User ID already exists. Please choose another.');
			return true;
		}

		$checkEmail = executePlainSQL("SELECT COUNT(*) FROM Users WHERE email = '" . $email . "'");
		$rowEmail = oci_fetch_row($checkEmail);
		if ($rowEmail[0] > 0) {
			showAlertAndFade('emailAlertMessage', 'Email already exists. Please choose another.');
			return true;
		}
		return false;
	}

	function handleInsertRequest()
	{
		global $db_conn;
		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['user_id'],
			":bind2" => $_POST['email']
		);
		$alltuples = array($tuple);
		if (!checkUserIDOrEmailExists()) {
			session_start();
			$_SESSION['user_id'] = $_POST['user_id'];
			$_SESSION['email'] = $_POST['email'];
			echo '<div class="alert alert-success d-flex align-items-center fixed-top w-100 justify-content-center" role="alert">';
			echo '<div class="spinner-border text-success me-2" role="status" aria-hidden="true"></div>';
			echo '<div>User ID and Email are available. Please continue to the next step to complete your registration.</div>';
			echo '</div>';
			echo "<script> setTimeout(function() {window.location.href = 'index.php';}, 3000);</script>";
			exit;
		}
		else {
			executeBoundSQL("insert into Users (user_id, email) values (:bind1, :bind2)", $alltuples);
		}
		oci_commit($db_conn);
	}

	function handleDisplayRequest()
	{
		printUsers();
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
			else if (array_key_exists('insertSubmit', $_POST))
				handleInsertRequest();
			disconnectFromDB();
		}
	}

	// HANDLE ALL GET ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('displayTuples', $_GET))
				handleDisplayRequest();
			disconnectFromDB();
		}
	}

	if (isset($_POST['reset']) || isset($_POST['insertSubmit'])) 
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();

	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
