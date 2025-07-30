<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database access configuration
$config["dbuser"] = "ora_gj4xup6";			// change "cwl" to your own CWL
$config["dbpassword"] = "a33850538";	// change to 'a' + your student number
$config["dbserver"] = "dbhost.students.cs.ubc.ca:1522/stu";
$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors

$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

// The next tag tells the web server to stop parsing the text as PHP. Use the
// pair of tags wherever the content switches to PHP
?>

<html>

<head>
	<title>CPSC 304 PHP/Oracle Demonstration</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
	<?php include 'header.php'; ?>

	<div class="container my-4">
	<h2>Your Partners</h2>
	<div class="row">

		<div class="col-md-4">
			<div class="card mb-3">
				<div class="card-body">
				<h5 class="card-title">Alice</h5>
				<p><strong>Country:</strong> Canada</p>
				<p><strong>City:</strong> Vancouver</p>
				<p><strong>Availability:</strong> Weekdays 6pm - 9pm</p>
				<p><strong>Time Zone:</strong> America/Vancouver</p>
				<button
					class="btn btn-primary"
					data-bs-toggle="modal"
					data-bs-target="#inviteModal"
					data-partner-name="Alice"
					data-partner-country="Canada"
					data-partner-city="Vancouver"
					data-partner-availability="Weekdays 6pm - 9pm"
					data-partner-timezone="America/Vancouver"
				>Invite Session</button>
				</div>
			</div>
		</div>

		<div class="col-md-4">
			<div class="card mb-3">
				<div class="card-body">
				<h5 class="card-title">Bob</h5>
				<p><strong>Country:</strong> France</p>
				<p><strong>City:</strong> Paris</p>
				<p><strong>Availability:</strong> Weekends 10am - 2pm</p>
				<p><strong>Time Zone:</strong> Europe/Paris</p>
				<button
					class="btn btn-primary"
					data-bs-toggle="modal"
					data-bs-target="#inviteModal"
					data-partner-name="Bob"
					data-partner-country="France"
					data-partner-city="Paris"
					data-partner-availability="Weekends 10am - 2pm"
					data-partner-timezone="Europe/Paris"
				>Invite Session</button>
				</div>
			</div>
		</div>

		<div class="col-md-4">
			<div class="card mb-3">
				<div class="card-body">
				<h5 class="card-title">Charlie</h5>
				<p><strong>Country:</strong> Japan</p>
				<p><strong>City:</strong> Tokyo</p>
				<p><strong>Availability:</strong> Evenings 7pm - 10pm</p>
				<p><strong>Time Zone:</strong> Asia/Tokyo</p>
				<button
					class="btn btn-primary"
					data-bs-toggle="modal"
					data-bs-target="#inviteModal"
					data-partner-name="Charlie"
					data-partner-country="Japan"
					data-partner-city="Tokyo"
					data-partner-availability="Evenings 7pm - 10pm"
					data-partner-timezone="Asia/Tokyo"
				>Invite Session</button>
				</div>
			</div>
		</div>

	</div>
	</div>

	<!-- Modal -->
	<div class="modal fade" id="inviteModal" tabindex="-1" aria-labelledby="inviteModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form id="inviteForm">
		<div class="modal-content">
			<div class="modal-header">
			<h5 class="modal-title" id="inviteModalLabel">Invite Session</h5>
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
			<p>Invite partner: <strong><span id="partnerName"></span></strong></p>
			<p><strong>Country:</strong> <span id="partnerCountry"></span></p>
			<p><strong>City:</strong> <span id="partnerCity"></span></p>
			<p><strong>Availability:</strong> <span id="partnerAvailability"></span></p>
			<p><strong>Time Zone:</strong> <span id="partnerTimezone"></span></p>

			<div class="mb-3">
				<label for="sessionDatetime" class="form-label">Session Date & Time</label>
				<input type="datetime-local" class="form-control" id="sessionDatetime" required>
			</div>
			</div>
			<div class="modal-footer">
			<button type="submit" class="btn btn-primary">Send Invite</button>
			<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
			</div>
		</div>
		</form>
	</div>
	</div>

	<script>
		const inviteModal = document.getElementById('inviteModal');
		const partnerNameSpan = document.getElementById('partnerName');
		const partnerCountrySpan = document.getElementById('partnerCountry');
		const partnerCitySpan = document.getElementById('partnerCity');
		const partnerAvailabilitySpan = document.getElementById('partnerAvailability');
		const partnerTimezoneSpan = document.getElementById('partnerTimezone');

		inviteModal.addEventListener('show.bs.modal', event => {
			const button = event.relatedTarget;
			partnerNameSpan.textContent = button.getAttribute('data-partner-name');
			partnerCountrySpan.textContent = button.getAttribute('data-partner-country');
			partnerCitySpan.textContent = button.getAttribute('data-partner-city');
			partnerAvailabilitySpan.textContent = button.getAttribute('data-partner-availability');
			partnerTimezoneSpan.textContent = button.getAttribute('data-partner-timezone');
		});

		document.getElementById('inviteForm').addEventListener('submit', e => {
			e.preventDefault();
			alert('Session invite sent!');
			const modal = bootstrap.Modal.getInstance(inviteModal);
			modal.hide();
		});
	</script>



	<h2>Reset</h2>
	<p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>

	<form method="POST" action="session.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Insert Values into Session</h2>
	<form method="POST" action="session.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Number: <input type="text" name="insNo"> <br /><br />
		Name: <input type="text" name="insName"> <br /><br />


		<input type="submit" value="Insert" name="insertSubmit"></p>
	</form>

	<hr />

	<h2>Update Name in Session</h2>
	<p>The values are case sensitive and if you enter in the wrong case, the update statement will not do anything.</p>

	<form method="POST" action="session.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">
		Old Name: <input type="text" name="oldName"> <br /><br />
		New Name: <input type="text" name="newName"> <br /><br />

		<input type="submit" value="Update" name="updateSubmit"></p>
	</form>

	<hr />

	<h2>Count the Tuples in Session</h2>
	<form method="GET" action="session.php">
		<input type="hidden" id="countTupleRequest" name="countTupleRequest">
		<input type="submit" name="countTuples"></p>
	</form>

	<hr />

	<h2>Display Tuples in Session</h2>
	<form method="GET" action="session.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>


	<?php
	// The following code will be parsed as PHP

	function debugAlertMessage($message)
	{
		global $show_debug_alert_messages;

		if ($show_debug_alert_messages) {
			echo "<script type='text/javascript'>alert('" . $message . "');</script>";
		}
	}

	function executePlainSQL($cmdstr)
	{ //takes a plain (no bound variables) SQL command and executes it
		//echo "<br>running ".$cmdstr."<br>";
		global $db_conn, $success;

		$statement = oci_parse($db_conn, $cmdstr);
		//There are a set of comments at the end of the file that describe some of the OCI specific functions and how they work

		if (!$statement) {
			echo "<br>Cannot parse the following command: " . $cmdstr . "<br>";
			$e = OCI_Error($db_conn); // For oci_parse errors pass the connection handle
			echo htmlentities($e['message']);
			$success = False;
		}

		$r = oci_execute($statement, OCI_DEFAULT);
		if (!$r) {
			echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
			$e = oci_error($statement); // For oci_execute errors pass the statementhandle
			echo htmlentities($e['message']);
			$success = False;
		}

		return $statement;
	}

	function executeBoundSQL($cmdstr, $list)
	{
		/* Sometimes the same statement will be executed several times with different values for the variables involved in the query.
		In this case you don't need to create the statement several times. Bound variables cause a statement to only be
		parsed once and you can reuse the statement. This is also very useful in protecting against SQL injection.
		See the sample code below for how this function is used */

		global $db_conn, $success;
		$statement = oci_parse($db_conn, $cmdstr);

		if (!$statement) {
			echo "<br>Cannot parse the following command: " . $cmdstr . "<br>";
			$e = OCI_Error($db_conn);
			echo htmlentities($e['message']);
			$success = False;
		}

		foreach ($list as $tuple) {
			foreach ($tuple as $bind => $val) {
				//echo $val;
				//echo "<br>".$bind."<br>";
				oci_bind_by_name($statement, $bind, $val);
				unset($val); //make sure you do not remove this. Otherwise $val will remain in an array object wrapper which will not be recognized by Oracle as a proper datatype
			}

			$r = oci_execute($statement, OCI_DEFAULT);
			if (!$r) {
				echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
				$e = OCI_Error($statement); // For oci_execute errors, pass the statementhandle
				echo htmlentities($e['message']);
				echo "<br>";
				$success = False;
			}
		}
	}

	function printResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table demoTable:<br>";
		echo "<table>";
		echo "<table border='1'>";
		echo "<thead><tr>
			<th>Session ID</th>
			<th>Pair ID</th>
			<th>Confirmed</th>
			<th>Time</th>
			<th>Access Link</th>
		</tr></thead>";
		echo "<tbody>";
		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr>";
			echo "<td>" . $row["SESSION_ID"] . "</td>";
			echo "<td>" . $row["PAIR_ID"] . "</td>";
			echo "<td>" . $row["CONFIRMED"] . "</td>";
			echo "<td>" . $row["TIME"] . "</td>";
			echo "<td>" . $row["ACCESS_LINK"] . "</td>";
			echo "</tr>";
		}
		echo "</tbody></table>";
	}

	function connectToDB()
	{
		global $db_conn;
		global $config;

		// Your username is ora_(CWL_ID) and the password is a(student number). For example,
		// ora_platypus is the username and a12345678 is the password.
		// $db_conn = oci_connect("ora_cwl", "a12345678", "dbhost.students.cs.ubc.ca:1522/stu");
		$db_conn = oci_connect("ora_gj4xup6", "a33850538", "dbhost.students.cs.ubc.ca:1522/stu");

		if ($db_conn) {
			debugAlertMessage("Database is Connected");
			return true;
		} else {
			debugAlertMessage("Cannot connect to Database");
			$e = OCI_Error(); // For oci_connect errors pass no handle
			echo htmlentities($e['message']);
			return false;
		}
	}

	function disconnectFromDB()
	{
		global $db_conn;

		debugAlertMessage("Disconnect from Database");
		oci_close($db_conn);
	}

	function handleUpdateRequest()
	{
		global $db_conn;

		$old_name = $_POST['oldName'];
		$new_name = $_POST['newName'];

		// you need the wrap the old name and new name values with single quotations
		executePlainSQL("UPDATE demoTable SET name='" . $new_name . "' WHERE name='" . $old_name . "'");
		oci_commit($db_conn);
	}

	function handleResetRequest()
	{
		global $db_conn;
		// Drop old table
		$onlineCheckResult = executePlainSQL("SELECT table_name FROM user_tables WHERE table_name = 'ONLINESESSION'");
		$onlineTableExists = false;
		while (($row = oci_fetch_row($onlineCheckResult)) != false) {
			if ($row[0] == 'ONLINESESSION') {
				$onlineTableExists = true;
				break;
			}
		}
		if ($onlineTableExists) {
			executePlainSQL("DROP TABLE OnlineSession");
			echo "<br>Dropped existing OnlineSession table<br>";
		}

		// Create new table
		echo "<br> creating new table <br>";
		executePlainSQL("CREATE TABLE OnlineSession (session_id varchar (20) PRIMARY KEY,
													pair_id char(30),
													confirmed char (1) DEFAULT '0' CHECK (confirmed IN ('0', '1')) NOT NULL,
													time TIMESTAMP WITH TIME ZONE DEFAULT SYSTIMESTAMP,
													access_link varchar (255)
													)");
		insertSampleUserData();
		oci_commit($db_conn);
	}

	function insertSampleUserData()
	{
		global $db_conn;
		// Insert 5 online session sample tuples
		executePlainSQL("INSERT INTO OnlineSession VALUES ('SID001', 'PAIR_A', '1', SYSTIMESTAMP, 'https://link1.com')");
		executePlainSQL("INSERT INTO OnlineSession VALUES ('SID002', 'PAIR_B', '0', SYSTIMESTAMP, 'https://link2.com')");
		executePlainSQL("INSERT INTO OnlineSession VALUES ('SID003', 'PAIR_C', '1', SYSTIMESTAMP, 'https://link3.com')");
		executePlainSQL("INSERT INTO OnlineSession VALUES ('SID004', 'PAIR_D', '0', SYSTIMESTAMP, 'https://link4.com')");
		executePlainSQL("INSERT INTO OnlineSession VALUES ('SID005', 'PAIR_E', '1', SYSTIMESTAMP, 'https://link5.com')");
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

		executeBoundSQL("insert into demoTable values (:bind1, :bind2)", $alltuples);
		oci_commit($db_conn);
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM OnlineSession");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in demoTable: " . $row[0] . "<br>";
		}
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM OnlineSession");
		printResult($result);
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST)) {
				handleResetRequest();
			} else if (array_key_exists('updateQueryRequest', $_POST)) {
				handleUpdateRequest();
			} else if (array_key_exists('insertQueryRequest', $_POST)) {
				handleInsertRequest();
			}

			disconnectFromDB();
		}
	}

	// HANDLE ALL GET ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('countTuples', $_GET)) {
				handleCountRequest();
			} elseif (array_key_exists('displayTuples', $_GET)) {
				handleDisplayRequest();
			}

			disconnectFromDB();
		}
	}

	if (isset($_POST['reset']) || isset($_POST['updateSubmit']) || isset($_POST['insertSubmit'])) {
		handlePOSTRequest();
	} else if (isset($_GET['countTupleRequest']) || isset($_GET['displayTuplesRequest'])) {
		handleGETRequest();
	}

	// End PHP parsing and send the rest of the HTML content
	?>


</body>

</html>
