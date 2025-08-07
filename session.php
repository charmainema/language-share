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
include('handlers/sql-operations.php');
include('includes/alerts.php');
connectToDB();

function getSessionDataByFunction($user_id, $queryFuncName) {
	global $db_conn;
	$statement = executePlainSQL($queryFuncName($user_id));
	$resultArray = [];
	while ($row = oci_fetch_assoc($statement)) {
		$resultArray[] = $row;
	}
	return $resultArray;
}

function getPartnerLocationData($partner_id) {
    global $db_conn;
    $statement = executePlainSQL(getPartnerLocation($partner_id));
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement)) {
        $resultArray[] = $row;
    }
    return $resultArray;
}

function getPartnerTeachingLangData($user_id, $teaching_lang) {
    global $db_conn;
    $statement = executePlainSQL(getPartnerByUserIDAndTeachingQuery($user_id, $teaching_lang));
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement)) {
        $resultArray[] = $row;
    }
    return $resultArray;
}

$languages = ['English', 'French', 'Spanish', 'Chinese', 'Japanese'];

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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
	<?php include 'includes/header.php'; ?>

	<div class="container my-4">
    <!-- partners -->
	<h2>Your Partners</h2>
    <div class="col-md-3">
        <form method="POST">
            <label class="form-label">Sort by teaching language</label>
            <select id="target_language" class="form-select" name="target_language" required>
                <option value="" selected disabled>Select...</option>
                <option value="All">All languages</option>
                <?php foreach ($languages as $lang): ?>
                    <option value="<?= htmlspecialchars($lang) ?>"><?= htmlspecialchars($lang) ?></option>
                <?php endforeach; ?>
            </select>
            <br>
            <button type="submit" name="sort" class="btn btn-primary" id="sort">Sort</button>
        </form>
    </div>
	<div class="row" id="partners">
		<?php
        $partners;
        if (isset($_POST['sort'])) {
            if ($_POST['target_language'] == "All") {
                $partners = getSessionDataByFunction($logged_in_user_id, "getPartnerByUserIDQuery");
            } else {
                $partners = getPartnerTeachingLangData($logged_in_user_id, $_POST['target_language']);
            }
        } else {
            $partners = getSessionDataByFunction($logged_in_user_id, "getPartnerByUserIDQuery");
        }
        
		foreach ($partners as $partner):
			$partner_id 		= htmlspecialchars($partner['USER_ID'] ?? '');
			$pair_id			= htmlspecialchars($partner['PAIR_ID'] ?? '');
			$partner_name 		= htmlspecialchars($partner['NAME'] ?? '');
			$partner_country 	= htmlspecialchars($partner['COUNTRY'] ?? '');
			$partner_city 		= htmlspecialchars($partner['CITY'] ?? '');
			$partner_teach_lang = htmlspecialchars($partner['TEACHING_LANGUAGE'] ?? '');
			$partner_learn_lang = htmlspecialchars($partner['LEARNING_LANGUAGE'] ?? '');
			$partner_time_zone	= htmlspecialchars($partner['TIME_ZONE'] ?? '');
            echo "";
		?>

		<div class="col-md-4" id="partner">
			<div class="card mb-3">
				<div class="card-body">
					<h5 class="card-title"><?= $partner_name ?></h5>
					<p><strong>Country:</strong> <?= $partner_country ?></p>
					<p><strong>City:</strong> <?= $partner_city ?></p>
					<p><strong>Teaching Language:</strong> <?= $partner_teach_lang ?></p>
					<p><strong>Learning Language:</strong> <?= $partner_learn_lang ?></p>
                    <p><strong>Time Zone:</strong> <?= $partner_time_zone ?></p>
					<button
						class="btn btn-primary"
						data-bs-toggle="modal"
						data-bs-target="#inviteModal"
						data-partner-id="<?=$partner_id ?>"
						data-pair-id="<?=$pair_id ?>"
						data-partner-name="<?= $partner_name ?>"
						data-partner-country="<?= $partner_country ?>"
						data-partner-city="<?= $partner_city ?>"
						data-partner-timezone="<?= $partner_time_zone ?>"
                        value="<?= $pair_id ?>"
                        onclick="setPairId(this)"
					>Invite Session</button>
				</div>
			</div>
		</div>
		<?php endforeach; ?>

	</div>

    <!-- sent invites -->
    <h2>Sent Invites</h2>
    <div class="row"> 
        <!-- load sent in-person invites -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getSentInPersonSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '0')
                {  
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $country    		= htmlspecialchars($session['COUNTRY'] ?? '');
                    $city          		= htmlspecialchars($session['CITY'] ?? '');
                    $address          	= htmlspecialchars($session['ADDRESS'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    $time_zone          = htmlspecialchars($session['TIME_ZONE'] ?? '');
                    echo '
                    <div class="col-md-4 partners">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Sent to: ' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> In-person</p>
                                <p><strong>Country:</strong> ' . $country . '</p>
                                <p><strong>City:</strong> ' . $city . '</p>
                                <p><strong>Address:</strong> ' . $address . '</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                                <p><strong>Time Zone:</strong> ' . $time_zone . '</p>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>   
        
        <!-- load sent online invites -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getSentOnlineSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '0')
                { 
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $session_link       = htmlspecialchars($session['ACCESS_LINK'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    $time_zone          = htmlspecialchars($session['TIME_ZONE'] ?? '');
                    echo '
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Sent to: ' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> Online</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                                <p><strong>Time Zone:</strong> ' . $time_zone . '</p>
                                <p><strong>Session link:</strong>  
                                    <a href="' . $session_link . '">' . $session_link . '</a>
                                </p>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>

        <!-- load sent text invites -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getSentTextSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '0')
                {
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    $time_zone          = htmlspecialchars($session['TIME_ZONE'] ?? '');
                    echo '
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Sent to: ' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> Text</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                                <p><strong>Time Zone:</strong> ' . $time_zone . '</p>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>
    </div>

    <!-- invites -->
    <h2>Your Invites</h2>
    <div class="row">
        <!-- load in-person invites -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getInPersonSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '0')
                {  
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $country    		= htmlspecialchars($session['COUNTRY'] ?? '');
                    $city          		= htmlspecialchars($session['CITY'] ?? '');
                    $address          	= htmlspecialchars($session['ADDRESS'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    $time_zone          = htmlspecialchars($session['TIME_ZONE'] ?? '');
                    echo '
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> In-person</p>
                                <p><strong>Country:</strong> ' . $country . '</p>
                                <p><strong>City:</strong> ' . $city . '</p>
                                <p><strong>Address:</strong> ' . $address . '</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                                <p><strong>Time Zone:</strong> ' . $time_zone . '</p>
                                <form method="post">
                                    <button type="submit" name="accept" value="" class="btn btn-success btn-sm me-2" id="a">Accept</button>
                                    <button type="submit" name="decline" value="" class="btn btn-danger btn-sm" id="d">Decline</button>
                                </form>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>

        <!-- load online invites -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getOnlineSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '0')
                { 
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $session_link       = htmlspecialchars($session['ACCESS_LINK'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    $time_zone          = htmlspecialchars($session['TIME_ZONE'] ?? '');
                    echo '
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> Online</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                                <p><strong>Time Zone:</strong> ' . $time_zone . '</p>
                                <p><strong>Session link:</strong>  
                                    <a href="' . $session_link . '">' . $session_link . '</a>
                                </p>
                                <form method="post">
                                    <button type="submit" name="accept" value="" class="btn btn-success btn-sm me-2" id="a">Accept</button>
                                    <button type="submit" name="decline" value="" class="btn btn-danger btn-sm" id="d">Decline</button>
                                </form>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>

        <!-- load text invites -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getTextSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '0')
                {
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    $time_zone          = htmlspecialchars($session['TIME_ZONE'] ?? '');
                    echo '
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> Text</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                                <p><strong>Time Zone:</strong> ' . $time_zone . '</p>
                                <form method="post">
                                    <button type="submit" name="accept" value="" class="btn btn-success btn-sm me-2" id="a">Accept</button>
                                    <button type="submit" name="decline" value="" class="btn btn-danger btn-sm" id="d">Decline</button>
                                </form>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>
        
    </div>

    <!-- in-person sessions -->
    <h2>Upcoming In-Person Sessions</h2>
    <div class="row">
        <!-- load in-person sessions -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getAllInPersonSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '1')
                {  
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $country    		= htmlspecialchars($session['COUNTRY'] ?? '');
                    $city          		= htmlspecialchars($session['CITY'] ?? '');
                    $address          	= htmlspecialchars($session['ADDRESS'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    echo '
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> In-person</p>
                                <p><strong>Country:</strong> ' . $country . '</p>
                                <p><strong>City:</strong> ' . $city . '</p>
                                <p><strong>Address:</strong> ' . $address . '</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>
    </div>

    <!-- online sessions -->
    <h2>Upcoming Online Sessions</h2>
    <div class="row">
        <!-- load online sessions -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getAllOnlineSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '1')
                { 
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $session_link       = htmlspecialchars($session['ACCESS_LINK'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    $time_zone          = htmlspecialchars($session['TIME_ZONE'] ?? '');
                    echo '
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> Online</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                                <p><strong>Time Zone:</strong> ' . $time_zone . '</p>
                                <p><strong>Session link:</strong>  
                                    <a href="' . $session_link . '">' . $session_link . '</a>
                                </p>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>
    </div>

    <!-- text sessions -->
    <h2>Upcoming Text Sessions</h2>
    <div class="row">
        <!-- load text invites -->
        <?php
            $sessions = getSessionDataByFunction($logged_in_user_id, "getAllTextSessionByUserIDQuery");
            foreach ($sessions as $session) {
                $confirmed              = htmlspecialchars($session['CONFIRMED']); 
                if ($confirmed == '1')
                {
                    $partner_name 		= htmlspecialchars($session['NAME'] ?? '');
                    $time 	            = htmlspecialchars($session['TIME'] ?? '');
                    $time_zone          = htmlspecialchars($session['TIME_ZONE'] ?? '');
                    $session_id         = htmlspecialchars($session['SESSION_ID'] ?? '');
                    $record             = $session['RECORD']->load();
                    echo '
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">' . $partner_name . '</h5>
                                <p><strong>Session Type:</strong> Text</p>
                                <p><strong>Session Date & Time:</strong> ' . $time . '</p>
                                <p><strong>Time Zone:</strong> ' . $time_zone . '</p>
                                <form method="post">
                                    <div class="mb-3">
                                        <label class="form-label" for="record"><strong>Record:</strong></label>
                                        <textarea class="form-control" name="record-text" required>' . $record . '</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary" name="record" value="' . $session_id . '">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>';
                }
            }
		?>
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
						<input type="datetime-local" class="form-control" id="sessionDatetime" name="sessionDatetime" value="<?php echo date('Y-m-d\TH:i'); ?>" min="<?php echo date('Y-m-d\TH:i'); ?>" required>
					</div>
					</div>
					<div class="modal-footer">
					<button type="submit" name="pair_id" class="btn btn-primary" id="submit-btn">Send Invite</button>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
					</div>

                    <script>
                        // updates value of pair id value for submit button
                        function setPairId(element) {
                            pairId = element.value;
                            submitBtn = document.getElementById("submit-btn");
                            submitBtn.setAttribute("value", `${pairId}`);
                        }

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
			// alert('Session invite sent!');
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

    function getPairData($pair_id) {
        global $db_conn;
        $statement = executePlainSQL(getPartnerByPairID($pair_id));
        $resultArray = [];
        while ($row = oci_fetch_assoc($statement)) {
            $resultArray[] = $row;
        }
	    return $resultArray;
    }

	function handleSessionCreation()
	{
        global $success;
        $success = true;
        echo "handleSessionCreation";
		$pair_id = $_POST['pair_id'] ?? null;
		$availability = $_POST['availability'];
		$session_type = $_POST['session-type'];
		$session_datetime = $_POST['sessionDatetime'];
		$oracleFormattedDatetime = null;

		if (!empty($session_datetime)) 
			$oracleFormattedDatetime = str_replace('T', ' ', $session_datetime) . ':00';

		if ($session_type === 'in-person') {
            echo "person";
			$address = $_POST['address'] ?? 'null';
            $partner_id = htmlspecialchars(getPairData($pair_id)[0]['USER2_ID']);
            $location_data = getPartnerLocationData($partner_id)[0];
            $country = htmlspecialchars($location_data['COUNTRY']);
            $city = htmlspecialchars($location_data['CITY']);
			insertInPersonSession($pair_id, $oracleFormattedDatetime, $address, $country, $city);
            if (!$success) renderAutoDismissAlert('inPersonSessionInsertFailAlert', 'danger', 'Failed to insert in-person session!');
		} elseif ($session_type === 'online') {
            echo "online";
			$session_link = $_POST['session-link'] ?? 'null';
			insertOnlineSession($pair_id, $oracleFormattedDatetime, $session_link);
            if (!$success) renderAutoDismissAlert('onlineSessionFailAlert', 'danger', 'Failed to insert online session!');
		} elseif ($session_type === 'text') {
            echo "text";
			insertTextSession($pair_id, $oracleFormattedDatetime, ' ');
            if (!$success) renderAutoDismissAlert('textSessionFailAlert', 'danger', 'Failed to insert text session!');
		} else {
			renderAutoDismissAlert('sessionInvalidAlert', 'danger', 'Invalid session type.');
		}
		renderAutoDismissAlert('sessionSuccessAlert', 'success', 'Session invite sent successfully.');
	}

    function handleRecord($record, $session_id) {
        
    }

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST)) {
                handleResetRequest();
            } else if (isset($_POST['pair_id'])) {
                handleSessionCreation();
                echo "<meta http-equiv='refresh' content='0'>";
            } else if (isset($_POST['record'])) {
                updateTextRecord($_POST['record'], $_POST['record-text']);
                echo "<meta http-equiv='refresh' content='0'>";
            }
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

	if (isset($_POST['reset']) || isset($_POST['pair_id']) || isset($_POST['record']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest'])) 
		handleGETRequest();
	

	// End PHP parsing and send the rest of the HTML content
	?>


</body>

</html>
