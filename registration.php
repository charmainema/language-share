<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// parameters
session_start();
$user_id = $_SESSION['pending_user_id'] ?? '';
$email = $_SESSION['pending_email'] ?? '';

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

include('includes/db-connection.php');
include('handlers/reset-tables.php');
include('handlers/create-tuples.php');
include('handlers/print-tuples.php');
include('handlers/queries.php');
include('includes/alerts.php');
connectToDB();

?>

<!--
This page uses Bootstrap to structure the form with containers, fieldsets, and grids for layout and spacing.
It also applies Bootstrap components such as buttons, alerts, input fields, dropdowns, 
and switches to ensure a consistent and responsive design.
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

    <form method="POST" class="container mt-4">
		<!-- Exchange Type Section -->
		<fieldset class="mb-4 p-4 border rounded shadow-sm">
			<?php
			$defaultExchange = ['Text', 'Online', 'In-Person'];
			$selected = $_POST['exchange'] ?? $defaultExchange;
			?>
			<legend class="w-auto px-2 fw-bold">Type of Exchange Wanted</legend>
			<div class="form-check form-switch mb-2">
				<input class="form-check-input" type="checkbox" id="textChatToggle" name="exchange[]" value="Text" <?= in_array('Text', $selected) ? 'checked' : '' ?>>
				<label class="form-check-label" for="textChatToggle">Text Chat</label>
			</div>
			<div class="form-check form-switch mb-2">
				<input class="form-check-input" type="checkbox" id="onlineToggle" name="exchange[]" value="Online" <?= in_array('Online', $selected) ? 'checked' : '' ?>>
				<label class="form-check-label" for="onlineToggle">Online</label>
			</div>
			<div class="form-check form-switch">
				<input class="form-check-input" type="checkbox" id="inPersonToggle" name="exchange[]" value="In-Person" <?= in_array('In-Person', $selected) ? 'checked' : '' ?>>
				<label class="form-check-label" for="inPersonToggle">In-Person</label>
			</div>
		</fieldset>

		<!-- Basic Info Section -->
		<fieldset class="mb-4 p-4 border rounded shadow-sm">
			<legend class="w-auto px-2 fw-bold">Basic Info</legend>

			<div class="mb-3">
				<label for="user_name" class="form-label">Name</label>
				<input type="text" class="form-control" id="user_name" name="user_name" required value="<?= htmlspecialchars($_POST['user_name'] ?? '') ?>">
			</div>

			<div class="row">
				<div class="col-md-6 mb-3">
					<label class="form-label">Gender</label><br>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="gender" id="male" value="M" <?= (isset($_POST['gender']) && $_POST['gender'] === 'M') ? 'checked' : '' ?>>
						<label class="form-check-label" for="male">Male</label>
					</div>
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="radio" name="gender" id="female" value="F" <?= (isset($_POST['gender']) && $_POST['gender'] === 'F') ? 'checked' : '' ?>>
						<label class="form-check-label" for="female">Female</label>
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<label for="age" class="form-label">Age</label>
					<input type="number" class="form-control" id="age" name="age" min=1 max=100 required value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">
				</div>
			</div>

			<div class="row">
				<div class="col-md-6 mb-3">
					<label for="country" class="form-label">Country</label>
					<input type="text" class="form-control" id="country" name="country" required value="<?= htmlspecialchars($_POST['country'] ?? '') ?>">
				</div>
				<div class="col-md-6 mb-3">
					<label for="city" class="form-label">City</label>
					<input type="text" class="form-control" id="city" name="city" required value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
				</div>
			</div>

			<div class="mb-3">
				<label for="bio" class="form-label">Biography</label>
				<small class="form-text text-muted d-block mb-1">Do not write your email</small>
				<textarea class="form-control" name="bio" id="bio" rows="4" required><?= htmlspecialchars($_POST['bio'] ?? '') ?></textarea>
			</div>
		</fieldset>

		<!-- Readonly Info -->
		<div class="mb-3">
			<label for="user_id" class="form-label">User ID</label>
			<input type="text" class="form-control" id="user_id" name="user_id" required 
				value="<?= htmlspecialchars($user_id) ?>" readonly>
		</div>

		<div class="mb-4">
			<label for="email" class="form-label">Email Address</label>
			<input type="email" class="form-control" id="email" name="email" required 
				value="<?= htmlspecialchars($email) ?>" readonly>
		</div>

		<button type="submit" class="btn btn-primary px-4" name="submit_profile">Submit</button>
	</form>

	<h2>Reset</h2>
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

	function handleResetRequest()
	{
		resetUsersTable();
		resetPracticeModeTable();
		resetPreferredPracticeModeTable();
		resetUserTimeZone();
		insertUsersData();
		insertPracticeModeData();
		insertPreferredPracticeModeData();
		insertUserTimeZoneData();
	}

	function handleDisplayRequest()
	{
		printUsers();
		printPracticeMode();
		printPreferredPracticeMode();
		printUserTimeZone();
	}

	// this code is adopted from 
    // https://stackoverflow.com/questions/23212681/php-get-latitude-longitude-from-an-address
	function getLatLonGoogle($city, $country, $apiKey) {
        $address = urlencode("$city, $country");
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=$address&key=$apiKey";
        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] === 'OK') {
            $location = $data['results'][0]['geometry']['location'];
            return ['lat' => $location['lat'], 'lon' => $location['lng']];
        } else {
            return null;
        }
    }

    // this code is adopted from 
    // https://stackoverflow.com/questions/22088618/how-to-get-time-zone-of-a-place-in-php
	function getTimezoneGoogle($lat, $lon, $timestamp, $apiKey) {
        $url = "https://maps.googleapis.com/maps/api/timezone/json?location={$lat},{$lon}&timestamp={$timestamp}&key=$apiKey";
        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] === 'OK') {
            return $data['timeZoneId'];  
        } else {
            return null;
        }
    }

	function getUserDataFromPost() {
		return [
			":bind1" => $_POST['user_id'] ?? null,
			":bind2" => $_POST['user_name'] ?? null,
			":bind3" => $_POST['email'] ?? null,
			":bind4" => $_POST['country'] ?? null,
			":bind5" => $_POST['city'] ?? null,
			":bind6" => isset($_POST['age']) ? intval($_POST['age']) : 1,
			":bind7" => $_POST['gender'] ?? null,
			":bind8" => $_POST['bio'] ?? null
		];
	}

	function getPreferredPracticeModesFromPost() {
		$user_id = $_POST['user_id'] ?? null;
		$selectedMode = $_POST['exchange'] ?? [];
		$modeTuples = [];
		foreach ($selectedMode as $mode) {
			$modeTuples[] = [
				":bind1" => $user_id,
				":bind2" => $mode
			];
		}
		return $modeTuples;
	}



	function handleLocationAndTimezone($country, $city, $apiKey)
	{
		global $success;
		$success = true;

		$latlon = getLatLonGoogle($city, $country, $apiKey);
		if ($latlon === null) 
			return ['success' => false, 'message' => 'Failed to find Latitude and longitude. Please input valid country, city name.'];
		
		$timezone = getTimezoneGoogle($latlon['lat'], $latlon['lon'], time(), $apiKey);
		if ($timezone === null)
			return ['success' => false, 'message' => 'Failed to find the time zone! Please input valid country, city name or check with admin.'];
		
		if (!checkifExistCountryCityTimeZone($country, $city)) {
			insertUserTimezone($country, $city, $timezone);
			if (!$success) 
				return ['success' => false, 'message' => 'Failed to insert time zone! Please input valid country, city name or check with admin.'];
			return ['success' => true, 'message' => 'Time zone inserted successfully!'];
		}

		return ['success' => true, 'message' => 'Time zone already exists.'];
	}


	function handleProfileSubmission()
	{
		global $success;
		$success = true;
		$userTuple = getUserDataFromPost();
		$modeTuples = getPreferredPracticeModesFromPost();
		$apiKey = 'AIzaSyB9AObSPHZl7rOmils7B2hHISZvRnvLPLg';

		$timezoneResult = handleLocationAndTimezone($userTuple[':bind4'], $userTuple[':bind5'], $apiKey);
		if (!$timezoneResult['success']) {
			renderAutoDismissAlert('timezoneFailAlert', 'danger', $timezoneResult['message']);
			return;
		}

		insertUser([$userTuple]);
		if (!empty($modeTuples)) {
			insertPreferredPracticeMode($modeTuples);
		}
		if ($success) {
			echo '<div class="alert alert-success d-flex align-items-center fixed-top w-100 justify-content-center" role="alert">';
			echo '<div class="spinner-border text-success me-2" role="status" aria-hidden="true"></div>';
			echo '<div>Registration successful! You will be redirected to the homepage in 5 seconds.</div>';
			echo '</div>';
			#echo "<script> setTimeout(function() {window.location.href = 'index.php';}, 5000);</script>";
		} else {
			renderAutoDismissAlert('profileInsertAlert', 'danger', 'Failed to insert profile!');
		}
	}


	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
			if (array_key_exists('submit_profile', $_POST))
				handleProfileSubmission();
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

	if (isset($_POST['reset']) || isset($_POST['submit_profile']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();


	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
