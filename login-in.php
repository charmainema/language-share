https://getbootstrap.com/docs/5.3/examples/sign-in/

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

include('includes/db-connection.php');
include('handlers/reset-tables.php');
include('handlers/create-tuples.php');
include('handlers/print-tuples.php');
include('handlers/queries.php');
include('includes/alerts.php');
connectToDB();
?>


<!--
    This HTML structure is adapted from the Bootstrap 5.3 Album example:
    https://getbootstrap.com/docs/5.3/examples/sign-in/
  -->
<html lang="en" data-bs-theme="dark">
<head>
	<title>Language Exchange</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
	<?php include 'includes/header.php'; ?>

    <main class="d-flex flex-column justify-content-center align-items-center" style="min-height: 60vh;">
        <section class="form-signin w-100 m-auto" style="max-width: 420px;">
            <form action="login-in.php" method="POST"> 
                <img class="mb-4" src="/docs/5.3/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57"> 
                <h1 class="h3 mb-3 fw-normal">Please sign in</h1> 
                <div class="form-floating"> 
                    <input type="text" class="form-control" id="user_id" name="user_id" value="U001"> 
                    <label for="user_id">User ID</label> 
                </div> 
                <div class="form-floating"> 
                    <input type="email" class="form-control" id="email" name="email" value="alice@example.com"> 
                    <label for="email">Email Address</label> 
                </div> 
                <button type="submit" name="loginBtn" value="true" class="btn btn-primary w-100 py-2">Sign in</button> 
                <p class="mt-5 mb-3 text-body-secondary">© 2017–2025</p> 
            </form>
        </section>

        <section class="form-signin w-100 m-auto" style="max-width: 420px;">
            <h2>Reset</h2>
            <form method="POST" action="login-in.php">
                <!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
                <input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
                <p><input type="submit" value="Reset" name="reset"></p>
            </form>
            <hr />
            <h2>Display Tuples in Users</h2>
            <form method="GET" action="login-in.php">
                <input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
                <input type="submit" name="displayTuples"></p>
            </form>
        </section>
    </main>

	<?php
	// The following code will be parsed as PHP

	function handleResetRequest()
	{
		resetUsersTable();
		insertUsersData();
	}

	function handleDisplayRequest()
	{
		printUsers();
	}

	function handleLoginRequest()
	{
		global $db_conn;
		$cmdStr = getUserCountQueryByUserIDAndEmail($_POST['user_id'], $_POST['email']);
		#echo "<p>SQL syntax $cmdStr</p>";
		$result = executePlainSQL($cmdStr);
		if (($row = oci_fetch_row($result)) != false) {
			if ($row[0] > 0) {
				session_start();
				$_SESSION['logged_in_user_id'] = $_POST['user_id'];
				echo '<div class="alert alert-success d-flex align-items-center fixed-top w-100 justify-content-center" role="alert">';
				echo '<div class="spinner-border text-success me-2" role="status" aria-hidden="true"></div>';
				echo '<div>Login in...</div>';
				echo '</div>';
				echo "<script> setTimeout(function() {window.location.href = 'index.php';}, 500);</script>";
			}
			else {
				showAlertAndFade('login-error-alert', "Account does not exist. Please check your User ID and Email.", 2000, 500);
			}
		}
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
			else if (array_key_exists('loginBtn', $_POST))
				handleLoginRequest();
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

	if (isset($_POST['reset']) || isset($_POST['loginBtn']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();

	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
