<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

include('db-connection.php');
include('reset-tables.php');
include('create-tuples.php');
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

	<h2>Display Tuples in Session</h2>
	<form method="GET" action="session.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>


	<?php
	// The following code will be parsed as PHP

	function handleResetRequest()
	{
		resetTextSessionTable();
		resetOnlineSessionTable();
		resetInPersonSessionTable();
		insertTextSessionData();
		insertOnlineSessionData();
		insertInPersonSessionData();
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM OnlineSession");
		printOnlineSession($result);
		$result = executePlainSQL("SELECT * FROM TextSession");
		printTextSession($result);
		$result = executePlainSQL("SELECT * FROM InPersonSession");
		printInPersonSession($result);
	}

	function printOnlineSession($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table OnlineSession:<br>";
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
	function printTextSession($result)
	{
		echo "<br>Retrieved data from table TextSession:<br>";
		echo "<table border='1'>";
		echo "<thead><tr>
			<th>Session ID</th>
			<th>Pair ID</th>
			<th>Confirmed</th>
			<th>Time</th>
			<th>Record</th>
		</tr></thead><tbody>";
		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr>";
			echo "<td>" . $row["SESSION_ID"] . "</td>";
			echo "<td>" . $row["PAIR_ID"] . "</td>";
			echo "<td>" . $row["CONFIRMED"] . "</td>";
			echo "<td>" . $row["TIME"] . "</td>";
			// handle CLOB data type
			if (is_object($row["RECORD"]) && get_class($row["RECORD"]) == "OCILob") {
				echo "<td>" . $row["RECORD"]->load() . "</td>";
			} else {
				echo "<td>" . $row["RECORD"] . "</td>";
			}
			echo "</tr>";
		}
		echo "</tbody></table>";
	}

	function printInPersonSession($result)
	{
		echo "<br>Retrieved data from table InPersonSession:<br>";
		echo "<table border='1'>";
		echo "<thead><tr>
			<th>Session ID</th>
			<th>Pair ID</th>
			<th>Confirmed</th>
			<th>Time</th>
			<th>Country</th>
			<th>City</th>
			<th>Address</th>
		</tr></thead><tbody>";
		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr>";
			echo "<td>" . $row["SESSION_ID"] . "</td>";
			echo "<td>" . $row["PAIR_ID"] . "</td>";
			echo "<td>" . $row["CONFIRMED"] . "</td>";
			echo "<td>" . $row["TIME"] . "</td>";
			echo "<td>" . $row["COUNTRY"] . "</td>";
			echo "<td>" . $row["CITY"] . "</td>";
			echo "<td>" . $row["ADDRESS"] . "</td>";
			echo "</tr>";
		}
		echo "</tbody></table>";
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST)) {
				handleResetRequest();
			} 
			disconnectFromDB();
		}
	}

	// HANDLE ALL GET ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('displayTuples', $_GET)) {
				handleDisplayRequest();
			}
			disconnectFromDB();
		}
	}

	if (isset($_POST['reset'])) {
		handlePOSTRequest();
	} else if (isset($_GET['displayTuplesRequest'])) {
		handleGETRequest();
	}

	// End PHP parsing and send the rest of the HTML content
	?>


</body>

</html>
