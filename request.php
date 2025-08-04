<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// parameters
session_start();
$logged_in_user_id = $_SESSION['logged_in_user_id'] ?? '';

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())


include('includes/db-connection.php');
include('handlers/reset-tables.php');
include('handlers/create-tuples.php');
include('handlers/print-tuples.php');
include('handlers/queries.php');
connectToDB();


function getRequestDataByFunction($user_id, $queryFuncName) {
	global $db_conn;
	$sql = $queryFuncName($user_id);
	$statement = executePlainSQL($sql);
	$resultArray = [];
	while ($row = oci_fetch_assoc($statement)) {
		$row['CONTENT'] = is_object($row['CONTENT']) ? $row['CONTENT']->load() : $row['CONTENT'];
		$row['AVAILABILITY'] = is_object($row['AVAILABILITY']) ? $row['AVAILABILITY']->load() : $row['AVAILABILITY'];
		$resultArray[] = $row;
	}
	return $resultArray;
}
?>


<!--
This page uses Bootstrap’s responsive grid system with containers, rows, and columns to organize the layout.
It implements Bootstrap’s card components to present request details in a clean, structured format.
Bootstrap’s navigation pills and buttons provide interactive tabbed navigation and action controls with consistent styling.
https://www.w3schools.com/bootstrap5/index.php
-->
<html>
<head>
	<title>Language Exchange</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
	<?php include 'includes/header.php'; ?>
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
			<?php
				$requests = getRequestDataByFunction($logged_in_user_id, 'getRequestQueryBySender');
				foreach ($requests as $request) {
					$request_id		= htmlspecialchars($request['REQUEST_ID']);
					$poster			= htmlspecialchars($request['POST_OWNER_NAME']);
					$content		= htmlspecialchars($request['CONTENT']);
					$availability	= htmlspecialchars($request['AVAILABILITY']);
					echo '
					<div class="col-md-6">
						<div class="card mb-3">
							<div class="card-body">
								<h5 class="card-title">Request to ' . $poster . '</h5>
								<p class="card-text">' . $content . '</p>
								<p><strong>Availability:</strong> ' . $availability . '</p>
								<form method="POST" action="" class="d-inline">
									<input type="hidden" name="request_id" value="' . $request_id . '">
									<input type="hidden" name="action" value="approve">
									<input type="hidden" name="approveRequest" value="1">
									<button type="submit" class="btn btn-success btn-sm me-2">Approve</button>
								</form>
								<form method="POST" action="" class="d-inline">
									<input type="hidden" name="request_id" value="' . $request_id . '">
									<input type="hidden" name="action" value="decline">
									<input type="hidden" name="declineRequest" value="1">
									<button type="submit" class="btn btn-danger btn-sm">Decline</button>
								</form>
							</div>
						</div>
					</div>';
				}
				?>
		</div>

		<!-- Received Requests Tab -->
		<div class="tab-pane fade" id="received" role="tabpanel" aria-labelledby="received-tab">
            <h3>Pending Requests:</h3><br>
			<div class="row">
                <!-- handle dynamic loading of received requests -->
                <!-- TODO: add language and request date -->
                <?php
				$requests = getRequestDataByFunction($logged_in_user_id, 'getRequestQueryByReceiver');
				foreach ($requests as $request) {
                    $status          = htmlspecialchars($request['STATUS']);
                    if ($status == 'Pending') 
                    {
                        $request_id		= htmlspecialchars($request['REQUEST_ID']);
                        $requester   	= htmlspecialchars($request['REQUESTER_NAME']);
                        $content     	= htmlspecialchars($request['CONTENT']);
                        $availability 	= htmlspecialchars($request['AVAILABILITY']);
                        echo '
                        <div class="col-md-6" id="' . $request_id . '">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Request from ' . $requester . '</h5>
                                    <p class="card-text">' . $content . '</p>
                                    <p><strong>Availability:</strong> ' . $availability . '</p>
                                    <form method="post">
                                        <button type="submit" onclick="migrateRequestApproved(this)" name="approve" value="' . $request_id .'" class="btn btn-success btn-sm me-2" id="a' . $request_id . '">Approve</button>
                                        <button type="submit" onclick="migrateRequestDeclined(this)" name="decline" value="' . $request_id . '" class="btn btn-danger btn-sm" id="d' . $request_id . '">Decline</button>
                                    </form>
                                </div>
                            </div>
                        </div>';
                    }
				}
				?>
			</div>

            <h3>Approved Requests:</h3><br>
            <div class="row" id="approved">
                <!-- handle dynamic loading of approved requests -->
                <?php
                    $requests = getRequestDataByFunction($logged_in_user_id, 'getRequestQueryByReceiver');
                    foreach ($requests as $request) {
                        $status          = htmlspecialchars($request['STATUS']);
                        if ($status == 'Accepted')
                        {
                            $request_id		= htmlspecialchars($request['REQUEST_ID']);
                            $requester   	= htmlspecialchars($request['REQUESTER_NAME']);
                            $content     	= htmlspecialchars($request['CONTENT']);
                            $availability 	= htmlspecialchars($request['AVAILABILITY']);
                            echo '
                            <div class="col-md-6" id="' . $request_id . '">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title">Request from ' . $requester . '</h5>
                                        <p class="card-text">' . $content . '</p>
                                        <p><strong>Availability:</strong> ' . $availability . '</p>
                                    </div>
                                </div>
                            </div>';
                        }
                    }
				?>
            </div>

            <h3>Declined Requests:</h3><br>
            <div class="row" id="declined">
                <!-- handle dynamic loading of declined requests -->
            <?php
				$requests = getRequestDataByFunction($logged_in_user_id, 'getRequestQueryByReceiver');
				foreach ($requests as $request) {
                    $status          = htmlspecialchars($request['STATUS']);
                    if ($status == 'Declined') 
                    {
                        $request_id		= htmlspecialchars($request['REQUEST_ID']);
                        $requester   	= htmlspecialchars($request['REQUESTER_NAME']);
                        $content     	= htmlspecialchars($request['CONTENT']);
                        $availability 	= htmlspecialchars($request['AVAILABILITY']);
                        echo '
                        <div class="col-md-6" id="' . $request_id . '">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Request from ' . $requester . '</h5>
                                    <p class="card-text">' . $content . '</p>
                                    <p><strong>Availability:</strong> ' . $availability . '</p>
                                </div>
                            </div>
                        </div>';
                    }
				}
				?>
            </div>

            <!-- handles sorting of approved and declined requests -->
            <!-- i.e. if a request is approved, the request will be moved to the approved section -->
            <script>
                // Appends selected element to new element identified by id and removes buttons
                function migrateRequest(element, locationId) {
                    var toMigrate = element.parentElement.parentElement.parentElement;
                    var newLocation = document.getElementById(locationId);
                    var requestId = toMigrate.getAttribute('id');
                    newLocation.appendChild(toMigrate);
                    document.getElementById(`a${requestId}`).remove();
                    document.getElementById(`d${requestId}`).remove();
                }

                // Migrates request to approved section
                function migrateRequestApproved(element) {
                    migrateRequest(element, "approved");
                }

                // Migrates request to declined section
                function migrateRequestDeclined(element) {
                    migrateRequest(element, "declined");
                }
            </script>

            <!-- Updates status according to button pressed and refreshes page -->
            <?php 
                if (isset($_POST["approve"]))
                {
                    updateRequestStatus($_POST["approve"], "Accepted");
                    echo "<meta http-equiv='refresh' content='0'>";
                } elseif (isset($_POST["decline"]))
                {
                    updateRequestStatus($_POST["decline"], "Declined");
                    echo "<meta http-equiv='refresh' content='0'>";
                }
            ?>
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

	function updateRequestStatus($request_id, $new_status)
	{
		global $db_conn;
		$result = executePlainSQL(getRequestStatusUpdateQuery($request_id, $new_status));
		oci_commit($db_conn);
	}

	function checkExistPair($id1, $id2)
	{
		global $db_conn;
		$result = executePlainSQL(getCheckExistPairCountQuery($user1, $user2));
		$row = oci_fetch_row($result);
		return ($row && $row[0] > 0);
	}

	function handleExchangePairCreation($id1, $id2)
	{
		global $db_conn;
		if (checkExistPair($id1, $id2)) {
			echo "<br>A matching pair already exists.<br>";
			return;
		}
		$result = executePlainSQL(getExchangePairInsertQuery($id1, $id2));
		if (!$result) {
			echo "<br>Failed to insert new exchange pair.<br>";
			return;
		}
		oci_commit($db_conn);
		echo "<br>New exchange pair created successfully.<br>";
	}

	function handleUserPairCreation($id1, $id2)
	{
		global $db_conn;
		$user1_id = min($id1, $id2);
		$user2_id = max($id1, $id2);
		$pair_id = $user1_id . $user2_id;
		$result1 = executePlainSQL(getUserPairInsertQuery($user1_id, $pair_id));
		$result2 = executePlainSQL(getUserPairInsertQuery($user2_id, $pair_id));
		if (!$result1 || !$result2) {
			oci_rollback($db_conn);
			$error = oci_error($db_conn);
			echo "<br>Failed to insert new user pair: " . $error['message'] . "<br>";
			return;
		}
		oci_commit($db_conn);
		echo "<br>New user pair created successfully.<br>";
	}

	function handleResetRequest()
	{
		resetUsersTable();
		resetRequestTable();
		resetPostTable();
		resetExchangePairTable();
		resetUserPairTable();
		insertUsersData();
		insertRequestData();
		insertPostData();
		insertExchangePairData();
		insertUserPairData();
	}

	function handleDisplayRequest()
	{
		printRequest();
		printPost();
		printUsers();
		printExchangePair();
		printUserPair();
	}

	function handleApproveRequest()
	{
		$request_id = $_POST['request_id'];
		echo "<p class='text-success'>Request $request_id approved successfully.</p>";

	}

	function handleDeclineRequest()
	{
		$request_id = $_POST['request_id'];
		echo "<p class='text-success'>Request $request_id declined successfully.</p>";
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
			else if (array_key_exists('approveRequest', $_POST))
				handleApproveRequest();
			else if (array_key_exists('declineRequest', $_POST))
				handleDeclineRequest();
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

	if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['reset']) || isset($_POST['insertSubmit']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();
	
	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
