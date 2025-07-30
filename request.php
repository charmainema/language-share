<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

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
	<?php include 'header.php'; ?>

	<div class="container my-4">

		<!-- Nav pills -->
		<ul class="nav nav-pills mb-3" id="requestTabs" role="tablist">
		<li class="nav-item" role="presentation">
			<button class="nav-link active" id="sent-tab" data-bs-toggle="pill" data-bs-target="#sent" type="button" role="tab" aria-controls="sent" aria-selected="true">
			Sent Requests
			</button>
		</li>
		<li class="nav-item" role="presentation">
			<button class="nav-link" id="received-tab" data-bs-toggle="pill" data-bs-target="#received" type="button" role="tab" aria-controls="received" aria-selected="false">
			Received Requests
			</button>
		</li>
		</ul>

		<!-- Tab content -->
		<div class="tab-content" id="requestTabsContent">

		<!-- Sent Requests Tab -->
		<div class="tab-pane fade show active" id="sent" role="tabpanel" aria-labelledby="sent-tab">
			<div class="row">
				<div class="col-md-6">
					<div class="card mb-3">
						<div class="card-body">
							<h5 class="card-title">Request to Bob</h5>
							<p class="card-text">Hi Bob, I'd like to collaborate on your project starting next week. My availability is weekdays after 6 PM.</p>
							<p><strong>Language:</strong> English</p>
							<span class="badge bg-primary">Pending</span>
							<p class="text-muted mt-2">Requested on 2025-07-01</p>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card mb-3">
						<div class="card-body">
							<h5 class="card-title">Request to Alice</h5>
							<p class="card-text">Hello Alice, I'm interested in your offer and available on weekends.</p>
							<p><strong>Language:</strong> Spanish</p>
							<span class="badge bg-success">Accepted</span>
							<p class="text-muted mt-2">Requested on 2025-06-28</p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Received Requests Tab -->
		<div class="tab-pane fade" id="received" role="tabpanel" aria-labelledby="received-tab">
			<div class="row">
				<div class="col-md-6">
					<div class="card mb-3">
						<div class="card-body">
							<h5 class="card-title">Request from Charlie</h5>
							<p class="card-text">Could I join your team for the upcoming sprint? I’m free any time this month.</p>
							<p><strong>Language:</strong> French</p>
							<button class="btn btn-success btn-sm me-2">Approve</button>
							<button class="btn btn-danger btn-sm">Decline</button>
							<p class="text-muted mt-2">Requested on 2025-06-30</p>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card mb-3">
						<div class="card-body">
							<h5 class="card-title">Request from Diana</h5>
							<p class="card-text">I would like to contribute to your documentation. Available mornings.</p>
							<p><strong>Language:</strong> Chinese</p>
							<button class="btn btn-success btn-sm me-2">Approve</button>
							<button class="btn btn-danger btn-sm">Decline</button>
							<p class="text-muted mt-2">Requested on 2025-07-02</p>
						</div>
					</div>
				</div>
			</div>
		</div>
  	</div>

	<h2>Reset</h2>
	<p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>

	<form method="POST" action="request.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Display Tuples in DemoTable</h2>
	<form method="GET" action="request.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>


	<?php
	// The following code will be parsed as PHP
	include('db-connection.php');
	connectToDB();

	function printResult($result)
	{ // Prints results from SELECT * FROM Request
		echo "<br>Retrieved data from table Request:<br>";
		echo "<table border='1'>";
		echo "<tr>
				<th>Request ID</th>
				<th>User ID</th>
				<th>Post ID</th>
				<th>Content</th>
				<th>Availability</th>
				<th>Status</th>
				<th>Requested At</th>
			</tr>";
		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr>";
			echo "<td>" . htmlspecialchars($row["REQUEST_ID"]) . "</td>";
			echo "<td>" . htmlspecialchars($row["USER_ID"]) . "</td>";
			echo "<td>" . htmlspecialchars($row["POST_ID"]) . "</td>";
			$content = is_object($row["CONTENT"]) ? $row["CONTENT"]->load() : $row["CONTENT"];
			$availability = is_object($row["AVAILABILITY"]) ? $row["AVAILABILITY"]->load() : $row["AVAILABILITY"];
			echo "<td>" . htmlspecialchars($content) . "</td>";
			echo "<td>" . htmlspecialchars($availability) . "</td>";
			echo "<td>" . htmlspecialchars($row["STATUS"]) . "</td>";
			echo "<td>" . htmlspecialchars($row["REQUESTED_AT"]) . "</td>";
			echo "</tr>";
		}
		echo "</table>";
	}


	function handleResetRequest()
	{
		global $db_conn;
		// Drop old table
		$checkResult = executePlainSQL("SELECT table_name FROM user_tables WHERE table_name = 'REQUEST'");
		$tableExists = false;
		while (($row = oci_fetch_row($checkResult)) != false) {
			if ($row[0] == 'REQUEST') {
				$tableExists = true;
				break;
			}
		}
		if ($tableExists) {
			executePlainSQL("DROP TABLE REQUEST");
			echo "<br>Dropped existing Request table<br>";
		}
		// Create new table
		echo "<br> creating new table <br>";
		executePlainSQL("CREATE TABLE Request (request_id varchar (10) PRIMARY KEY, 
												user_id char (10),
												post_id varchar (10),
												content clob,
												availability clob,
												status varchar (8) DEFAULT 'Pending' CHECK (status IN ('Pending', 'Declined', 'Accepted')),
												requested_at date
												)");
		insertSampleRequestData();
		oci_commit($db_conn);
	}

	function insertSampleRequestData()
	{
		global $db_conn;
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R001', 'U001', 'P001', 'Looking forward to joining.', 'Evenings', 'Pending', DATE '2025-07-10')");
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R002', 'U002', 'P002', 'Available weekends only.', 'Weekends', 'Declined', DATE '2025-07-11')");
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R003', 'U003', 'P003', 'Serious learner here.', 'Mornings', 'Accepted', DATE '2025-07-12')");
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R004', 'U004', 'P004', 'Need help with pronunciation.', 'Flexible', 'Pending', DATE '2025-07-13')");
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R005', 'U005', 'P005', 'Can offer conversation practice.', 'Evenings', 'Pending', DATE '2025-07-14')");
		oci_commit($db_conn);
		echo "<br>Inserted sample Request records<br>";
	}


	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM Request");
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

	if (isset($_POST['reset']) || isset($_POST['insertSubmit']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();
	
	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
