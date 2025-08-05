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

	<?php

    function printPartners($user_id)
    {
        global $db_conn;
        $result = executePlainSQL(loadPartnerByUserIDQuery($user_id));
        echo "<table>";
        echo "<tr><th>user_id</th><th>name</th></tr>";
        while ($row = OCI_Fetch_Array($result, OCI_ASSOC))
            // TODO
        	echo "<tr><td>" . $row["USER_ID"] . "</td><td>" . $row["NAME"] . "<button class='remove_partner'>Delete</button> </td></tr>";
        echo "</table>";
    }

    printPartners($logged_in_user_id);

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
            // TODO
			if (array_key_exists('remove_partner', $_POST))
				deleteExchangePair();
			disconnectFromDB();
		}
	}

	// HANDLE ALL GET ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	// function handleGETRequest()
	// {
	// 	if (connectToDB()) {
	// 		if (array_key_exists('displayTuples', $_GET))
	// 			handleDisplayRequest();
	// 		disconnectFromDB();
	// 	}
	// }

	if (isset($_POST['remove_partner']))
		handlePOSTRequest();

	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
