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

function getPartnerByUserID($user_id)
{
	global $db_conn;
	$statement = executePlainSQL(getPartnerByUserIDQuery($user_id));
	$resultArray = [];
	while ($row = oci_fetch_assoc($statement)) {
		$resultArray[] = $row;
	}
	return $resultArray;
}

?>
<!--
This page uses Bootstrap’s responsive grid system to create a three-column card layout.
It employs Bootstrap components like cards, buttons, and modals to display partner information and invitation dialogs.
Form controls (form-control, radio buttons) and utility classes (spacing, alignment) are used to style and organize the interface.
https://www.w3schools.com/bootstrap5/index.php
-->
<html>
<head>
	<title>Language Exchange</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style/session.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
	<?php include 'includes/header.php'; ?>

	<div class="container my-4">
	<h2>Your Partners</h2>
	<div class="row">

		<?php
		$partners = getPartnerByUserID($logged_in_user_id);
		foreach ($partners as $partner):
			$partner_id = htmlspecialchars($partner['USER_ID']);
			$partner_name = htmlspecialchars($partner['NAME']);
			$partner_country = htmlspecialchars($partner['COUNTRY']);
			$partner_city = htmlspecialchars($partner['CITY']);
			$partner_teach_lang = htmlspecialchars($partner['TEACHING_LANGUAGE']);
			$partner_learn_lang = htmlspecialchars($partner['LEARNING_LANGUAGE']);
		?>
				
		<div class="col-md-4">
			<div class="card mb-3">
				<div class="card-body">
					<h5 class="card-title"><?= $partner_name ?></h5>
					<p><strong>Country:</strong> <?= $partner_country ?></p>
					<p><strong>City:</strong> <?= $partner_city ?></p>
					<p><strong>Teaching Language:</strong> <?= $partner_teach_lang ?></p>
					<p><strong>Learning Language:</strong> <?= $partner_learn_lang ?></p>
					<button
						class="btn btn-primary"
						data-bs-toggle="modal"
						data-bs-target="#inviteModal"
						data-partner-name="<?= $partner_name ?>"
						data-partner-country="<?= $partner_country ?>"
						data-partner-city="<?= $partner_city ?>"
					>Invite Session</button>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- Modal -->
	<div class="modal fade" id="inviteModal" tabindex="-1" aria-labelledby="inviteModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<form id="inviteForm" method="POST" action="session.php">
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
                    <p>Session Type:<span id="partnerTimezone"></span></p>
                    <div class="radio-list">
                        <input type="radio" id="in-person" name="session-type" value="in-person">
                        <label for="in-person">In-Person</label>
                        <input type="radio" id="online" name="session-type" value="online">
                        <label for="online">Online</label>
                        <input type="radio" id="text" name="session-type" value="text">
                        <label for="text">Text</label>
                    </div>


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
		resetExchangePairTable();
		resetUserPairTable();
		resetTextSessionTable();
		resetOnlineSessionTable();
		resetInPersonSessionTable();
		insertExchangePairData();
		insertUserPairData();
		insertTextSessionData();
		insertOnlineSessionData();
		insertInPersonSessionData();
	}

	function handleDisplayRequest()
	{
		printExchangePair();
		printUserPair();
		printOnlineSession();
		printTextSession();
		printInPersonSession();
	}

	function handleSessionCreation()
	{
		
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
