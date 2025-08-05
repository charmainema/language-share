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
    <input type="submit" name="user"></p>
    </form>
    <br>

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
        // displayColumns("UserTimeZone", $_POST['UTZ[]']);
        // displayColumns("PracticeMode", $_POST['PM[]']);
        // displayColumns("Post", $_POST['post[]']);
        // displayColumns("Request", $_POST['request[]']);
        // displayColumns("ExchangePair", $_POST['EP[]']);
        // displayColumns("UserPair", $_POST['UP[]']);
        // displayColumns("Review", $_POST['review[]']);
        // displayColumns("TextSession", $_POST['TS[]']);
        // displayColumns("OnlineSession", $_POST['OS[]']);
        // displayColumns("InPersonSession", $_POST['IPS[]']);
	}

    // HANDLE ALL POST ROUTES
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('userColumns', $_POST))
				// handleDisplayRequest();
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

   if (isset($_POST['user']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();

    ?>
</html>

