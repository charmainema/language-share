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
    <!-- partners -->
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
						data-partner-id="<?=$partner_id ?>"
						data-partner-name="<?= $partner_name ?>"
						data-partner-country="<?= $partner_country ?>"
						data-partner-city="<?= $partner_city ?>"
					>Invite Session</button>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

    <!-- invites -->
    <h2>Your Invites</h2>
    <div class="row">
        <div class="col-md-4">
			<div class="card mb-3">
				<div class="card-body">
					<h5 class="card-title">Name</h5>
                    <p><strong>Session Type:</strong> in-person</p>
					<p><strong>Country:</strong> </p>
					<p><strong>City:</strong> </p>
                    <p><strong>Address:</strong> </p>
					<p><strong>Teaching Language:</strong> </p>
					<p><strong>Learning Language:</strong> </p>
                    <p><strong>Session Date & Time:</strong> </p>
					<form method="post">
                        <button type="submit" name="approve" value="" class="btn btn-success btn-sm me-2" id="a">Accept</button>
                        <button type="submit" name="decline" value="" class="btn btn-danger btn-sm" id="d">Decline</button>
                    </form>
				</div>
			</div>
		</div>
    </div>

    <!-- in-person sessions -->
    <h2>Upcoming In-Person Sessions</h2>
    <div class="row">
        <div class="col-md-4">
			<div class="card mb-3">
				<div class="card-body">
					<h5 class="card-title">Name</h5>
					<p><strong>Country:</strong> </p>
					<p><strong>City:</strong> </p>
                    <p><strong>Address:</strong> </p>
					<p><strong>Teaching Language:</strong> </p>
					<p><strong>Learning Language:</strong> </p>
                    <p><strong>Session Date & Time:</strong> </p>
				</div>
			</div>
		</div>
    </div>

    <!-- online sessions -->
    <h2>Upcoming Online Sessions</h2>
    <div class="row">
        <div class="col-md-4">
			<div class="card mb-3">
				<div class="card-body">
					<h5 class="card-title">Name</h5>
					<p><strong>Teaching Language:</strong> </p>
					<p><strong>Learning Language:</strong> </p>
                    <p><strong>Session Date & Time:</strong> </p>
                    <p><strong>Session link:</strong> </p>
				</div>
			</div>
		</div>
    </div>

    <!-- online sessions -->
    <h2>Upcoming Text Sessions</h2>
    <div class="row">
        <div class="col-md-4">
			<div class="card mb-3">
				<div class="card-body">
					<h5 class="card-title">Name</h5>
					<p><strong>Teaching Language:</strong> </p>
					<p><strong>Learning Language:</strong> </p>
                    <p><strong>Session Date & Time:</strong> </p>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label" for="record"><strong>Record:</strong></label>
                            <textarea class="form-control" name="record">display record here</textarea>
                        </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
				</div>
			</div>
		</div>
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
					<input type="hidden" name="partner_id" id="partner_id">
					<p>Invite partner: <strong><span id="partnerName"></span></strong></p>
					<p><strong>Country:</strong> <span id="partnerCountry"></span></p>
					<p><strong>City:</strong> <span id="partnerCity"></span></p>
                    <div class="mb-3">
                        <label for="availability" class="form-label" id="parterAvailability">
                            <strong>Availability:</strong>
                        </label>
                        <input type="text" class="form-control" id="availability" name="availability" required>
                    </div>
                    <div class="mb-3">
                        <label for="time_zone" id="partnerTimezone">
                            <strong>Time Zone:</strong>
                        </label>
                        <!-- timezones taken from https://gist.github.com/nodesocket/3919205 -->
                        <!-- author: Justin Keller (nodesocket), 2012 -->
                        <select name="time_zone" id="timezone-time_zone" class="form-select">
                            <option value="-12:00">(GMT -12:00) Eniwetok, Kwajalein</option>
                            <option value="-11:00">(GMT -11:00) Midway Island, Samoa</option>
                            <option value="-10:00">(GMT -10:00) Hawaii</option>
                            <option value="-09:50">(GMT -9:30) Taiohae</option>
                            <option value="-09:00">(GMT -9:00) Alaska</option>
                            <option value="-08:00">(GMT -8:00) Pacific Time (US &amp; Canada)</option>
                            <option value="-07:00">(GMT -7:00) Mountain Time (US &amp; Canada)</option>
                            <option value="-06:00">(GMT -6:00) Central Time (US &amp; Canada), Mexico City</option>
                            <option value="-05:00">(GMT -5:00) Eastern Time (US &amp; Canada), Bogota, Lima</option>
                            <option value="-04:50">(GMT -4:30) Caracas</option>
                            <option value="-04:00">(GMT -4:00) Atlantic Time (Canada), Caracas, La Paz</option>
                            <option value="-03:50">(GMT -3:30) Newfoundland</option>
                            <option value="-03:00">(GMT -3:00) Brazil, Buenos Aires, Georgetown</option>
                            <option value="-02:00">(GMT -2:00) Mid-Atlantic</option>
                            <option value="-01:00">(GMT -1:00) Azores, Cape Verde Islands</option>
                            <option value="+00:00" selected="selected">(GMT) Western Europe Time, London, Lisbon, Casablanca</option>
                            <option value="+01:00">(GMT +1:00) Brussels, Copenhagen, Madrid, Paris</option>
                            <option value="+02:00">(GMT +2:00) Kaliningrad, South Africa</option>
                            <option value="+03:00">(GMT +3:00) Baghdad, Riyadh, Moscow, St. Petersburg</option>
                            <option value="+03:50">(GMT +3:30) Tehran</option>
                            <option value="+04:00">(GMT +4:00) Abu Dhabi, Muscat, Baku, Tbilisi</option>
                            <option value="+04:50">(GMT +4:30) Kabul</option>
                            <option value="+05:00">(GMT +5:00) Ekaterinburg, Islamabad, Karachi, Tashkent</option>
                            <option value="+05:50">(GMT +5:30) Bombay, Calcutta, Madras, New Delhi</option>
                            <option value="+05:75">(GMT +5:45) Kathmandu, Pokhara</option>
                            <option value="+06:00">(GMT +6:00) Almaty, Dhaka, Colombo</option>
                            <option value="+06:50">(GMT +6:30) Yangon, Mandalay</option>
                            <option value="+07:00">(GMT +7:00) Bangkok, Hanoi, Jakarta</option>
                            <option value="+08:00">(GMT +8:00) Beijing, Perth, Singapore, Hong Kong</option>
                            <option value="+08:75">(GMT +8:45) Eucla</option>
                            <option value="+09:00">(GMT +9:00) Tokyo, Seoul, Osaka, Sapporo, Yakutsk</option>
                            <option value="+09:50">(GMT +9:30) Adelaide, Darwin</option>
                            <option value="+10:00">(GMT +10:00) Eastern Australia, Guam, Vladivostok</option>
                            <option value="+10:50">(GMT +10:30) Lord Howe Island</option>
                            <option value="+11:00">(GMT +11:00) Magadan, Solomon Islands, New Caledonia</option>
                            <option value="+11:50">(GMT +11:30) Norfolk Island</option>
                            <option value="+12:00">(GMT +12:00) Auckland, Wellington, Fiji, Kamchatka</option>
                            <option value="+12:75">(GMT +12:45) Chatham Islands</option>
                            <option value="+13:00">(GMT +13:00) Apia, Nukualofa</option>
                            <option value="+14:00">(GMT +14:00) Line Islands, Tokelau</option>
                        </select>
                    </div>
                    <p><strong>Session Type:</strong><span id="partnerTimezone"></span></p>
                    <div class="mb-3" id="session-type">
                        <input onchange="displayInPersonFields()" type="radio" id="in-person" name="session-type" value="in-person" required>
                        <label for="in-person">In-Person</label>
                        <input onchange="displayOnlineFields()" type="radio" id="online" name="session-type" value="online">
                        <label for="online">Online</label>
                        <input onchange="displayTextSessionFields()" type="radio" id="text" name="session-type" value="text">
                        <label for="text">Text</label>
                    </div>
					<div class="mb-3">
						<label for="sessionDatetime" class="form-label"><strong>Session Date & Time:</strong></label>
						<input type="datetime-local" class="form-control" id="sessionDatetime" name="sessionDatetime" required>
					</div>
					</div>
					<div class="modal-footer">
					<button type="submit" name="sendInvite" class="btn btn-primary">Send Invite</button>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
					</div>

                    <script>
                    // remove session field identifed by id, if it exists
                    function removeSessionField(id) {
                        field = document.getElementById(id);
                        if (field) {
                            field.remove();
                        }
                    }

                    // create new text input field with id and label and append it to element identified by
                    // locationId
                    function addTextInputField(id, labelText, locationId) {
                        // create div container
                        div = document.createElement("div");
                        div.setAttribute("class", "mb-3");
                        div.setAttribute("id", id);

                        // create label
                        label = document.createElement("label");
                        label.setAttribute("for", id);
                        label.innerHTML = labelText;

                        // create text input
                        input = document.createElement("input");
                        input.setAttribute("type", "text");
                        input.setAttribute("class", "form-control");
                        input.setAttribute("name", id);
                        input.required = true;

                        // append label and input to div container
                        div.appendChild(label);
                        div.appendChild(input);

                        // append div container to location element
                        radioSelect = document.getElementById(locationId);
                        radioSelect.appendChild(div);
                    }

                    // create fields for in-person session and add to form
                    // clear other session fields
                    function displayInPersonFields() {
                        // clear other fields
                        removeSessionField("session-link");
                        // create field for address
                        addTextInputField("address", "Address:", "session-type")
                    }

                    // create fields for online session and add to form
                    // clear other session fields
                    function displayOnlineFields() {
                        // clear other fields
                        removeSessionField("address");
                        // create field for session link
                        addTextInputField("session-link", "Session Link:", "session-type")
                    }

                    // remove all session fields
                    function displayTextSessionFields() {
                        removeSessionField("address");
                        removeSessionField("session-link");
                    }
                    </script>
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
			document.getElementById('partner_id').value = button.getAttribute('data-partner-id');
		});

		document.getElementById('inviteForm').addEventListener('submit', e => {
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

	function handleInPersonSessionCreation()
	{

	}

	function handleOnlineSeesionCreation()
	{

	}

	function handleTextSessionCreation()
	{

	}

	function handleSessionCreation()
	{
		$partner_id = $_POST['partner_id'] ?? null;
		$availability = $_POST['availability'] ?? null;
		$time_zone = $_POST['time_zone'] ?? null;
		$session_type = $_POST['session-type'] ?? null;
		$session_datetime = $_POST['sessionDatetime'] ?? null;
		$address = null;
		$session_link = null;

		echo "<pre>";
		echo "partner_id: " . htmlspecialchars($partner_id) . "\n";
		echo "availability: " . htmlspecialchars($availability) . "\n";
		echo "time_zone: " . htmlspecialchars($time_zone) . "\n";
		echo "session_type: " . htmlspecialchars($session_type) . "\n";
		echo "session_datetime: " . htmlspecialchars($session_datetime) . "\n";

		if ($session_type === 'in-person') {
			$address = $_POST['address'] ?? null;
			echo "address: " . htmlspecialchars($address) . "\n";
			handleInPersonSessionCreation();
		} 
		else if ($session_type === 'online') {
			$session_link = $_POST['session-link'] ?? null;
			echo "session_link: " . htmlspecialchars($session_link) . "\n";
			handleOnlineSeesionCreation();
		}
		else {
			
		}
		echo "</pre>";
		echo "Session invite created successfully.";
	}


	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
			else if (isset($_POST['sendInvite']))
				handleSessionCreation();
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

	if (isset($_POST['reset']) || isset($_POST['sendInvite']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest'])) 
		handleGETRequest();
	

	// End PHP parsing and send the rest of the HTML content
	?>


</body>

</html>
