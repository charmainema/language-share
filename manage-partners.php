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

function fetchPartners($user_id)
{
    global $db_conn;
    $statement = executePlainSQL(loadPartnerByUserIDQuery($user_id));
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement))
        $resultArray[] = $row;
    return $resultArray;
}

function fetchPairId($user_id, $pair_id)
{
    global $db_conn;
    $statement = executePlainSQL(loadPairIdByUsersQuery($user_id, $pair_id));
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement))
        $resultArray[] = $row;
    return $resultArray;
}

$partners = fetchPartners($logged_in_user_id);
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

    <br>
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th scope="col">User ID</th>
                <th scope="col">User Name</th>
            </tr>
        </thead>

        <tbody>
            <?php 
                foreach ($partners as $partner) {
                    $partner_id = htmlspecialchars($partner['USER_ID']);
                    $partner_name = htmlspecialchars($partner['NAME']);
                    // $pid = fetchPairId($logged_in_user_id, $partner_id)[0];
                    // $pair_id = htmlspecialchars($pid['PAIR_ID']);
                    echo '<tr>
                                <td>' . $partner_id . '</td>
                                <td>' . $partner_name . '</td>
                                <td>
                                    <form method="POST">
                                        <button value="' . $partner_id . '" type="submit" class="btn btn-danger btn-sm" name="delete">Delete Partner</button>
                                    </form>
                                </td>
                            </tr>';
                }
            ?>
        </tbody>
    </table>
    <br>

    <h2>Reset</h2>
	<p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>

	<form method="POST" action="manage-partners.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr/>

	<h2>Display Tuples in Session</h2>
	<form method="GET" action="manage-partners.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>

    <?php 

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
            printUsers();
            printExchangePair();
            printUserPair();
            printOnlineSession();
            printTextSession();
            printInPersonSession();
        }
    
        // HANDLE ALL POST ROUTES
        // A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
        function handlePOSTRequest()
        {
            global $db_conn, $success;
            if (connectToDB()) {
                if (array_key_exists('resetTablesRequest', $_POST))
                    handleResetRequest();
                else if (isset($_POST['delete'])) {
                    $logged_in_user_id = $_SESSION['logged_in_user_id'] ?? '';
                    deleteExchangePair($logged_in_user_id, $_POST['delete']);
                    echo "<meta http-equiv='refresh' content='0'>";
                    if ($success) renderAutoDismissAlert('partnerDeleteAlert', 'success', 'Partner deleted successfully!');
                    else renderAutoDismissAlert('partnerDeleteAlert', 'danger', 'Failed to delete partner!');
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
    
        if (isset($_POST['reset']) || isset($_POST['delete']))
            handlePOSTRequest();
        else if (isset($_GET['displayTuplesRequest'])) 
            handleGETRequest();
    ?>
</body>

</html>
