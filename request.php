<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())


include('db-connection.php');
connectToDB();


/**
 * Fetches all Request records for the specified user_id,
 * and returns the data as a JSON string.
 * @param string $current_user_id The user_id to filter requests by.
 * @return string JSON-encoded array of requests. Each request object includes:
 *  - REQUEST_ID (string): Primary key of the request.
 *  - USER_ID (string): The user who made the request.
 *  - POST_ID (string): The associated post id.
 *  - POSTER_ID (string): The Poster's ID.
 *  - POSTER_NAME (string): The Poster's Name.
 *  - CONTENT (string): Request content (CLOB converted to string).
 *  - AVAILABILITY (string): Availability information (CLOB converted to string).
 *  - STATUS (string): Current request status ('Pending', 'Declined', or 'Accepted').
 *  - REQUESTED_AT (string): Date when the request was made.
 * Example usage:
 * header('Content-Type: application/json');
 * echo getRequestDataByUser('U002');
 */
function getRequestDataByUser($current_user_id) {
	global $db_conn;
	$cmdStr = 	"SELECT R.*, U.user_id as poster_id, U.name as poster_name
				FROM Request R 
				JOIN Post P ON R.post_id = P.post_id
				JOIN Users U ON P.user_id = U.user_id
				WHERE R.user_id = '" . $current_user_id . "'";
	#echo "<p>SQL syntax $cmdStr</p>";
	$statement = oci_parse($db_conn, $cmdStr);
	oci_execute($statement);

	$resultArray = [];
	while ($row = oci_fetch_assoc($statement)) {
		if (is_object($row['CONTENT']))
			$row['CONTENT'] = $row['CONTENT']->load();
		if (is_object($row['AVAILABILITY']))
			$row['AVAILABILITY'] = $row['AVAILABILITY']->load();
		#echo "<p>tuple：</p><pre>" . print_r($row, true) . "</pre>";
		$resultArray[] = $row;
	}
	oci_commit($db_conn);
	return $jsonStr = json_encode($resultArray, JSON_UNESCAPED_UNICODE);
}

function printRequestsFromJSON($jsonStr) {
    $requests = json_decode($jsonStr, true);
    if (!$requests) {
        echo "No requests found or invalid JSON.";
        return;
    }
    foreach ($requests as $req) {
        echo "<div>";
        echo "Request ID: " . htmlspecialchars($req['REQUEST_ID']) . "<br>";
		echo "User ID: " . htmlspecialchars($req['USER_ID']) . "<br>";
		echo "Post ID: " . htmlspecialchars($req['POST_ID']) . "<br>";
		echo "Poster ID: " . htmlspecialchars($req['POSTER_ID']) . "<br>";
		echo "Poster Name: " . htmlspecialchars($req['POSTER_NAME']) . "<br>";
		echo "Content: " . htmlspecialchars($req['CONTENT']) . "<br>";
		echo "Availability: " . htmlspecialchars($req['AVAILABILITY']) . "<br>";
		echo "Status: " . htmlspecialchars($req['STATUS']) . "<br>";
		echo "Requested At: " . htmlspecialchars($req['REQUESTED_AT']) . "<br>";
        echo "</div><hr>";
    }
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
