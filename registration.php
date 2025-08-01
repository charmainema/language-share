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

    <form>
        <!-- Native Language -->
        <div class="mb-3">
            <label for="nativeLanguage" class="form-label">Native Language</label>
            <select name="form-select" id="nativeLanguage">
                <option selected disabled value="">Choose...</option>
                <option>English</option>
            </select>
        </div>
        <!-- Language to Practice -->
        <div lass="mb-3">
            <label for="languagePractice" class="form-label">Language to Practice</label>
            <select id="languagePractice" class="form-select" required>
                <option selected disabled value="">Choose...</option>
                <option>English</option>
            </select>
        </div>
        <!-- Type of Exchange Wanted -->
        <fieldset class="mb-3">
            <legend>Type of Exchange Wanted</legend>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="textChatToggle" checked>
                <label class="form-check-label" for="textChatToggle">Text Chat</label>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="onlineToggle" checked>
                <label class="form-check-label" for="onlineToggle">Online</label>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="inPersonToggle" checked>
                <label class="form-check-label" for="inPersonToggle">In-Person</label>
            </div>
        </fieldset>
        <div class="mb-3">
            <label for="bio" class="form-label">Biography</label>
            <small class="form-text text muted">Do not write you email</small class>
            <textarea class="form-control" name="bio" id="bio" rows="4" required></textarea>
        </div>
        <!-- UserID and Email-->
        <div class="mb-3">
            <label for="user_id" class="form-label">User ID</label>
            <input type="text" class="form-control" id="user_id" name="user_id" required value="<?= htmlspecialchars($user_id) ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="email" class="form-control">Email Address</label>
            <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($email) ?>" readonly>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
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
	
	function printResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table demoTable:<br>";
		echo "<table>";
		echo "<tr><th>ID</th><th>Name</th></tr>";
		while ($row = OCI_Fetch_Array($result, OCI_ASSOC))
			echo "<tr><td>" . $row["ID"] . "</td><td>" . $row["NAME"] . "</td></tr>"; //or just use "echo $row[0]"
		echo "</table>";
	}

	function handleResetRequest()
	{
		global $db_conn;
		// Drop old table
		executePlainSQL("DROP TABLE Users");
		// Create new table
		echo "<br> creating new table <br>";
		executePlainSQL("CREATE TABLE Users (id int PRIMARY KEY, name char(30))");
		oci_commit($db_conn);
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

	function handleCountRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT Count(*) FROM demoTable");
		if (($row = oci_fetch_row($result)) != false)
			echo "<br> The number of tuples in Users: " . $row[0] . "<br>";
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM Users");
		printResult($result);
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

	if (isset($_POST['reset']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();
	
	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
