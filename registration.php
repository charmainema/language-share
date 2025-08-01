<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// parameters
session_start();
$user_id = $_SESSION['user_id'] ?? '';
$email = $_SESSION['email'] ?? '';
$error = $_SESSION['error'] ?? '';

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

    <form method="POST" class="container mt-4">
		<!-- Language Section -->
		<fieldset class="mb-4 p-4 border rounded shadow-sm">
			<legend class="w-auto px-2 fw-bold">Languages</legend>

			<div class="mb-3">
				<label for="nativeLanguage" class="form-label">Native Language</label>
				<select class="form-select" name="nativeLanguage" id="nativeLanguage" required>
					<option selected disabled value="">Choose...</option>
					<option>English</option>
				</select>
			</div>

			<div class="mb-3">
				<label for="languagePractice" class="form-label">Language to Practice</label>
				<select class="form-select" name="languagePractice" id="languagePractice" required>
					<option selected disabled value="">Choose...</option>
					<option>English</option>
				</select>
			</div>
		</fieldset>

		<!-- Exchange Type Section -->
		<fieldset class="mb-4 p-4 border rounded shadow-sm">
			<legend class="w-auto px-2 fw-bold">Type of Exchange Wanted</legend>
			<div class="form-check form-switch mb-2">
				<input class="form-check-input" type="checkbox" id="textChatToggle" name="exchange[]" value="text" checked>
				<label class="form-check-label" for="textChatToggle">Text Chat</label>
			</div>
			<div class="form-check form-switch mb-2">
				<input class="form-check-input" type="checkbox" id="onlineToggle" name="exchange[]" value="online" checked>
				<label class="form-check-label" for="onlineToggle">Online</label>
			</div>
			<div class="form-check form-switch">
				<input class="form-check-input" type="checkbox" id="inPersonToggle" name="exchange[]" value="inperson" checked>
				<label class="form-check-label" for="inPersonToggle">In-Person</label>
			</div>
		</fieldset>

		<!-- Basic Info Section -->
		<fieldset class="mb-4 p-4 border rounded shadow-sm">
			<legend class="w-auto px-2 fw-bold">Basic Info</legend>

			<div class="mb-3">
				<label for="user_name" class="form-label">Name</label>
				<input type="text" class="form-control" id="user_name" name="user_name" required>
			</div>

			<div class="row">
				<div class="col-md-6 mb-3">
					<label class="form-label">Gender</label><br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="gender" id="male" value="M" required>
						<label class="form-check-label" for="male">Male</label>
					</div>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="gender" id="female" value="F">
						<label class="form-check-label" for="female">Female</label>
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<label for="age" class="form-label">Age</label>
					<input type="number" class="form-control" id="age" name="age" required>
				</div>
			</div>

			<div class="row">
				<div class="col-md-6 mb-3">
					<label for="country" class="form-label">Country</label>
					<input type="text" class="form-control" id="country" name="country" required>
				</div>
				<div class="col-md-6 mb-3">
					<label for="city" class="form-label">City</label>
					<input type="text" class="form-control" id="city" name="city" required>
				</div>
			</div>

			<div class="mb-3">
				<label for="bio" class="form-label">Biography</label>
				<small class="form-text text-muted d-block mb-1">Do not write your email</small>
				<textarea class="form-control" name="bio" id="bio" rows="4" required></textarea>
			</div>
		</fieldset>

		<!-- Readonly Info -->
		<div class="mb-3">
			<label for="user_id" class="form-label">User ID</label>
			<input type="text" class="form-control" id="user_id" name="user_id" required 
				value="<?= htmlspecialchars($user_id) ?>" readonly>
		</div>

		<div class="mb-4">
			<label for="email" class="form-label">Email Address</label>
			<input type="email" class="form-control" id="email" name="email" required 
				value="<?= htmlspecialchars($email) ?>" readonly>
		</div>

		<button type="submit" class="btn btn-primary px-4" name="submit_profile">Submit</button>
	</form>



	<h2>Reset</h2>
	<p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>

	<form method="POST" action="registration.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Display Tuples in Users</h2>
	<form method="GET" action="registration.php">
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

	function handleInsertRequest()
	{
		global $db_conn;
		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['insNo'],
			":bind2" => $_POST['insName']
		);
		$alltuples = array(
			$tuple
		);
		executeBoundSQL("insert into Users values (:bind1, :bind2)", $alltuples);
		oci_commit($db_conn);
	}

	function handleDisplayRequest()
	{
		printUsers();
	}

	function handleProfileSubmission()
	{
		global $db_conn;
		$tuple = array(
			":bind1" => $_POST['user_id'],
			":bind2" => $_POST['user_name'],
			":bind3" => $_POST['email'],
			":bind4" => $_POST['country'],
			":bind5" => $_POST['city'],
			":bind6" => $_POST['age'],
			":bind7" => $_POST['gender'],
			":bind8" => $_POST['bio']
		);
		$alltuples = array($tuple);

		try{
			executeBoundSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio)
						VALUES (:bind1, :bind2, :bind3, :bind4, :bind5, :bind6, :bind7, :bind8)
						", $alltuples);
			oci_commit($db_conn);
			echo '<div class="alert alert-success d-flex align-items-center fixed-top w-100 justify-content-center" role="alert">';
			echo '<div class="spinner-border text-success me-2" role="status" aria-hidden="true"></div>';
			echo '<div>Registration successful! You will be redirected to the homepage in 5 seconds.</div>';
			echo '</div>';
			echo "<script> setTimeout(function() {window.location.href = 'index.php';}, 5000);  // Redirect after 3 seconds</script>";
		} catch (Exception $e) {
			echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
		}
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
			if (array_key_exists('submit_profile', $_POST))
				handleProfileSubmission();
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

	if (isset($_POST['reset']) || isset($_POST['submit_profile']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();


	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
