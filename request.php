<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())


include('header.php');
include('db-connection.php');
connectToDB();


function printRequestCards($current_user_id, $type) {
	global $db_conn;
	$requestCmdStr = "SELECT * FROM Request WHERE user_id = '" . $current_user_id . "'";
	$requestResult = executePlainSQL($requestCmdStr);

	while ($row = OCI_Fetch_Array($requestResult, OCI_ASSOC + OCI_RETURN_LOBS)) {
		$content = is_object($row["CONTENT"]) ? $row["CONTENT"]->load() : $row["CONTENT"];
		$availability = is_object($row["AVAILABILITY"]) ? $row["AVAILABILITY"]->load() : $row["AVAILABILITY"];
		$status = $row["STATUS"];
		$requested_at = $row["REQUESTED_AT"];
		$post_id = $row["POST_ID"];

		$postCmdStr = "SELECT * FROM Post WHERE post_id = '" . $post_id . "'";
		$postResult = executePlainSQL($postCmdStr);
		$postRow = OCI_Fetch_Array($postResult, OCI_ASSOC);
		if (!$postRow) {
			echo "<p>can't find Post：$post_id</p>";
			continue;
		}
		$poster_user_id = $postRow["USER_ID"]; 

		$userCmdStr = "SELECT * FROM Users WHERE user_id = '" . $poster_user_id . "'";
		$userResult = executePlainSQL($userCmdStr);
		$userRow = OCI_Fetch_Array($userResult, OCI_ASSOC + OCI_RETURN_LOBS);
		if (!$userRow) {
			echo "<p>can't find User：$poster_user_id</p>";
			continue;
		}
		$poster_name = $userRow["NAME"];
		$statusBadgeClass = displayRequestStatus($status);
		echo "
		<div class='card mb-3'>
			<div class='card-body'>
			<h5 class='card-title'> Request to $poster_name </h5>
			<p class='card-text'><strong>Availability:</strong> $availability</p>
			<p class='card-text'><strong>Content:</strong> $content</p>
			<p class='card-text'><strong>Status:</strong> <span class='badge $statusBadgeClass'>" . htmlspecialchars($status) . "</span></p>
			<p class='card-text'><small class='text-muted'>Created at: $requested_at</small></p>
			</div>
		</div>
		";
	}

	oci_commit($db_conn);
}

function displayRequestStatus($status) {
	$statusBadgeClass = '';
	switch ($status) {
		case 'Pending':		$statusBadgeClass = 'bg-primary'; break;
		case 'Cancelled':	$statusBadgeClass = 'bg-danger'; break;
		case 'Accepted':	$statusBadgeClass = 'bg-success'; break;
		default:			$statusBadgeClass = 'bg-secondary';
	}
	return $statusBadgeClass;
}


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
		<div class="tab-pane fade show active" id="sent" role="tabpanel" aria-labelledby="sent-tab">
			<div class="row">
				<?php
					$current_user_id = 'U002';
					printRequestCards($current_user_id, "sent");
				?>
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

	function handleResetRequest()
	{
		global $db_conn;
		// Drop old table
		$checkRequestResult = executePlainSQL("SELECT table_name FROM user_tables WHERE table_name = 'REQUEST'");
		$checkPostResult = executePlainSQL("SELECT table_name FROM user_tables WHERE table_name = 'POST'");
		$tableRequestExists = false;
		$tablePostExists = false;
		while (($row = oci_fetch_row($checkRequestResult)) != false) {
			if ($row[0] == 'REQUEST')
				$tableRequestExists = true;
		}
		while (($row = oci_fetch_row($checkPostResult)) != false) {
			if ($row[0] == 'POST')
				$tablePostExists = true;
		}
		if ($tableRequestExists) {
			executePlainSQL("DROP TABLE REQUEST");
			echo "<br>Dropped existing Request table<br>";
		}
		if ($tablePostExists) {
			executePlainSQL("DROP TABLE POST");
			echo "<br>Dropped existing Post table<br>";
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
		executePlainSQL("CREATE TABLE Post (post_id varchar (10) PRIMARY KEY,
											user_id varchar (10) NULL,
											availability clob NULL,
											learning_language varchar (50) NULL,
											teaching_language varchar (50) NULL,
											content clob NULL,
											created_at date NULL,
											accepted_at date NULL,
											status varchar (9) DEFAULT 'Open' CHECK (status IN ('Open', 'Cancelled', 'Accepted'))
											)");
		insertSampleRequestData();
		oci_commit($db_conn);
	}

	function insertSampleRequestData()
	{
		global $db_conn;

		// Insert into Request table
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R001', 'U001', 'P001', 'Hi Bob, I''d like to collaborate on your project starting next week. My availability is weekdays after 6 PM.', 'Weekdays after 6 PM', 'Pending', DATE '2025-07-10')");

		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R002', 'U002', 'P003', 'Hello, I am interested in learning and am available on weekends.', 'Weekends', 'Declined', DATE '2025-07-11')");
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R006', 'U002', 'P003', 'Hello, I am interested in learning and am available on weekends.', 'Weekends', 'Accepted', DATE '2025-07-11')");
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R007', 'U002', 'P003', 'Hello, I am interested in learning and am available on weekends.', 'Weekends', 'Pending', DATE '2025-07-11')");
		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R003', 'U003', 'P003', 'I am a serious learner eager to improve my skills during mornings.', 'Mornings', 'Accepted', DATE '2025-07-12')");

		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R004', 'U004', 'P004', 'I need help with pronunciation and am flexible with my schedule.', 'Flexible', 'Pending', DATE '2025-07-13')");

		executePlainSQL("INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) 
			VALUES ('R005', 'U005', 'P005', 'I can offer conversation practice during evenings.', 'Evenings', 'Pending', DATE '2025-07-14')");

		echo "<br>Inserted sample Request records<br>";


		// Insert into Post table (each INSERT separately)
		executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
			VALUES ('P001', 'U001', 'Evenings', 'Spanish', 'English', 'Looking for Spanish speakers.', DATE '2025-07-01', NULL, 'Open')");
		executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
			VALUES ('P002', 'U002', 'Weekends', 'French', 'English', 'Can teach English in exchange.', DATE '2025-07-02', NULL, 'Cancelled')");
		executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
			VALUES ('P003', 'U003', 'Mornings', 'Mandarin', 'English', 'Serious learner looking for native Mandarin speakers.', DATE '2025-07-03', DATE '2025-07-05', 'Accepted')");
		executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
			VALUES ('P004', 'U004', 'Flexible', 'Japanese', 'English', 'Beginner level, want help with pronunciation.', DATE '2025-07-04', NULL, 'Open')");
		executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
			VALUES ('P005', 'U005', 'Evenings', 'English', 'Spanish', 'Native Spanish speaker offering conversation practice.', DATE '2025-07-05', NULL, 'Open')");
		echo "<br>Inserted sample Post records<br>";

		oci_commit($db_conn);
	}



	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM Request");
		printResult($result);
		displayPost();
		displayUsers();
	}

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

	function displayPost()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM Post");
		printPostResult($result);
	}

	function printPostResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table Post:<br>";
		echo "<table>";
		echo "<tr><th>POST_ID</th><th>USER_ID</th></tr>";
		while ($row = OCI_Fetch_Array($result, OCI_ASSOC))
			echo "<tr><td>" . $row["POST_ID"] . "</td><td>" . $row["USER_ID"] . "</td></tr>"; //or just use "echo $row[0]"
		echo "</table>";
	}

	function displayUsers()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM Users");
		printUsersResult($result);
	}

	function printUsersResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table Users:<br>";
		echo "<table>";
		echo "<tr><th>ID</th><th>Name</th></tr>";
		while ($row = OCI_Fetch_Array($result, OCI_ASSOC))
			echo "<tr><td>" . $row["USER_ID"] . "</td><td>" . $row["NAME"] . "</td></tr>"; //or just use "echo $row[0]"
		echo "</table>";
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
