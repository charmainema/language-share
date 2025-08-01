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

<html lang="en" data-bs-theme="dark">

<head>
	<title>Language Exchange</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-body-tertiary py-4">
	<?php include 'includes/header.php'; ?>

    <main class="d-flex flex-column justify-content-center align-items-center" style="min-height: 60vh;">
        <section class="form-signin w-100 m-auto" style="max-width: 420px;">
            <form action="login-in.php" method="POST"> 
                <img class="mb-4" src="/docs/5.3/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57"> 
                <h1 class="h3 mb-3 fw-normal">Please sign in</h1> 
                <div class="form-floating"> 
                    <input type="text" class="form-control" id="user_id" name="user_id" placeholder="U001"> 
                    <label for="user_id">User ID</label> 
                </div> 
                <div class="form-floating"> 
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com"> 
                    <label for="email">Email Address</label> 
                </div> 
                <div class="form-check text-start my-3"> 
                    <input class="form-check-input" type="checkbox" value="remember-me" id="checkDefault"> 
                    <label class="form-check-label" for="checkDefault">Remember me</label> 
                </div> 
                <button type="submit" name="insertSubmit" value="true" class="btn btn-primary w-100 py-2">Sign in</button> 
                <p class="mt-5 mb-3 text-body-secondary">© 2017–2025</p> 
            </form>
        </section>

        <section class="form-signin w-100 m-auto" style="max-width: 420px;">
            <h2>Reset</h2>
            <p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>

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

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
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
