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

<html>
<head>
    <meta charset="UTF-8">
    <title>Language Exchange</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <?php include 'includes/header.php';?>
</body>

	<h2>Display Select Columns in Tables</h2>
	<form method="GET" action="view-data.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>

    <h3>User Table</h3>
    <form method="POST" action="view-data.php">
        <label for="user">Choose columns:</label>
        <select name="userColumns" id="user" multiple>
            <option value="user_id">user_id</option>
            <option value="name">name</option>
            <option value="email">email</option>
            <option value="country">country</option>
            <option value="city">city</option>
            <option value="age">age</option>
            <option value="gender">gender</option>
            <option value="bio">bio</option>
        </select>
        <br>
    <input type="submit" name="user"></p>
    </form>

    <h3>UserTimeZone Table</h3>
    <form method="POST" action="view-data.php">
        <label for="UTZ">Choose columns:</label>
        <select name="UTZColumns" id="UTZ" multiple>
            <option value="country">country</option>
            <option value="city">city</option>
            <option value="time_zone">time_zone</option>
        </select>
        <br>
    <input type="submit" name="UTZ"></p>
    </form>

    <h3>PracticeMode Table</h3>
    <form method="POST" action="view-data.php">
        <label for="PM">Choose columns:</label>
        <select name="PMColumns" id="PM" multiple>
            <option value="mode_name">mode_name</option>
            <option value="mode_description">mode_description</option>
        </select>
        <br>
    <input type="submit" name="PM"></p>
    </form>

    <h3>Post Table</h3>
    <form method="POST" action="view-data.php">
        <label for="post">Choose columns:</label>
        <select name="postColumns" id="post" multiple>
            <option value="post_id">post_id</option>
            <option value="pair_id">pair_id</option>
            <option value="availability">availability</option>
            <option value="learning_language">learning_language</option>
            <option value="teaching_language">teaching_language</option>
            <option value="content">content</option>
            <option value="created_at">created_at</option>
            <option value="accepted_at">accepted_at</option>
            <option value="status">status</option>
        </select>
        <br>
    <input type="submit" name="post"></p>
    </form>

    <h3>Request Table</h3>
    <form method="POST" action="view-data.php">
        <label for="request">Choose columns:</label>
        <select name="requestColumns" id="request" multiple>
            <option value="request_id">request_id</option>
            <option value="user_id">user_id</option>
            <option value="post_id">post_id</option>
            <option value="content">content</option>
            <option value="availability">availability</option>
            <option value="status">status</option>
            <option value="requested_at">requested_at</option>
        </select>
        <br>
    <input type="submit" name="request"></p>
    </form>

    <h3>ExchangePair Table</h3>
    <form method="POST" action="view-data.php">
        <label for="EP">Choose columns:</label>
        <select name="EPColumns" id="EP" multiple>
            <option value="pair_id">pair_id</option>
            <option value="user1_id">user1_id</option>
            <option value="user2_id">user2_id</option>
        </select>
        <br>
    <input type="submit" name="EP"></p>
    </form>

    <h3>UserPair Table</h3>
    <form method="POST" action="view-data.php">
        <label for="UP">Choose columns:</label>
        <select name="UPColumns" id="UP" multiple>
            <option value="user_id">user_id</option>
            <option value="pair_id">pair_id</option>
        </select>
        <br>
    <input type="submit" name="UP"></p>
    </form>

    <h3>Review Table</h3>
    <form method="POST" action="view-data.php">
        <label for="review">Choose columns:</label>
        <select name="reviewColumns" id="review" multiple>
            <option value="user_id">user_id</option>
            <option value="pair_id">pair_id</option>
        </select>
        <br>
    <input type="submit" name="review"></p>
    </form>

    <h3>TextSession Table</h3>
    <form method="POST" action="view-data.php">
        <label for="TS">Choose columns:</label>
        <select name="TSColumns" id="TS" multiple>
            <option value="session_id">session_id</option>
            <option value="pair_id">pair_id</option>
            <option value="confirmed">confirmed</option>
            <option value="time">time</option>
            <option value="record">record</option>
        </select>
        <br>
    <input type="submit" name="TS"></p>
    </form>

    <h3>OnlineSession Table</h3>
    <form method="POST" action="view-data.php">
        <label for="OS">Choose columns:</label>
        <select name="OSColumns" id="OS" multiple>
            <option value="session_id">session_id</option>
            <option value="pair_id">pair_id</option>
            <option value="confirmed">confirmed</option>
            <option value="time">time</option>
            <option value="access_link">access_link</option>
        </select>
        <br>
    <input type="submit" name="OS"></p>
    </form>

    <h3>InPersonSession Table</h3>
    <form method="POST" action="view-data.php">
        <label for="IPS">Choose columns:</label>
        <select name="IPSColumns" id="IPS" multiple>
            <option value="session_id">session_id</option>
            <option value="pair_id">pair_id</option>
            <option value="confirmed">confirmed</option>
            <option value="time">time</option>
            <option value="country">country</option>
            <option value="city">city</option>
            <option value="address">address</option>
        </select>
        <br>
    <input type="submit" name="IPS"></p>
    </form>

    <?php

    function displayColumns($table, $columns)
    {
        global $db_conn;
        $query = "SELECT " . implode(", ", $columns) . " FROM " . $table;
        $result = executePlainSQL($query);
        echo "<table class='table'>";
        echo "<thead><tr>";
        foreach ($columns as $column) {
            echo "<th>" . htmlspecialchars($column) . "</th>";
        }
        echo "</tr></thead><tbody>";
        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
            echo "<tr>";
            foreach ($columns as $column) {
                echo "<td>" . htmlspecialchars($row[$column]) . "</td>";
            }
            echo "</tr>";
        }
        echo "</tbody></table>";
    }

	function handleDisplayRequest()
	{
        displayColumns("Users", $_POST['userColumns']);
        displayColumns("UserTimeZone", $_POST['UTZColumns']);
        displayColumns("PracticeMode", $_POST['PMColumns']);
        displayColumns("Post", $_POST['postColumns']);
        displayColumns("Request", $_POST['requestColumns']);
        displayColumns("ExchangePair", $_POST['EPColumns']);
        displayColumns("UserPair", $_POST['UPColumns']);
        displayColumns("Review", $_POST['reviewColumns']);
        displayColumns("TextSession", $_POST['TSColumns']);
        displayColumns("OnlineSession", $_POST['OSColumns']);
        displayColumns("InPersonSession", $_POST['IPSColumns']);
	}

    // HANDLE ALL POST ROUTES
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('userColumns', $_POST))
				// handleDisplayRequest();
                // IDK
			disconnectFromDB();
		}
	}

    // HANDLE ALL GET ROUTES
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('displayTuples', $_GET))
				handleDisplayRequest();
			disconnectFromDB();
		}
	}

   if (isset($_POST['user']) || isset($_POST['UTZ']) ||
       isset($_POST['PM']) || isset($_POST['post']) ||
       isset($_POST['request']) || isset($_POST['EP']) ||
       isset($_POST['UP']) || isset($_POST['review']) ||
       isset($_POST['TS']) || isset($_POST['OS']) ||
       isset($_POST['IPS']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();

    ?>
</html>

