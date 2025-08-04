<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// parameters
session_start();
$logged_in_user_id = $_SESSION['logged_in_user_id'] ?? '';
echo '<!-- logged_in_user_id: ' . $logged_in_user_id . ' -->';

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

include('includes/db-connection.php');
include('handlers/reset-tables.php');
include('handlers/create-tuples.php');
include('handlers/print-tuples.php');
include('handlers/queries.php');
connectToDB();

function loadPartnerByUserID($user_id)
{
    global $db_conn;
    $statement = executePlainSQL(loadPartnerByUserIDQuery($user_id));
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement)) {
        $resultArray[] = $row;
    }
    return $resultArray;
}

function getReviewByReviewer($user_id)
{
    global $db_conn;
    $statement = executePlainSQL(loadReviewByReviewerQuery($user_id));
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement)) {
        $resultArray[] = $row;
    }
    return $resultArray;
}

function getReviewByReviewee($user_id)
{
    global $db_conn;
    $statement = executePlainSQL(loadReviewByRevieweeQuery($user_id));
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement)) {
        $row['COMMENT'] = is_object($row['COMMENT']) ? $row['COMMENT']->load() : $row['COMMENT'];
        $resultArray[] = $row;
    }
    return $resultArray;
}

?>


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
        <ul class="nav nav-pills mb-3" id="reviewTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="write-tab" data-bs-toggle="pill" data-bs-target="#write" type="button" role="tab" aria-controls="write" aria-selected="true">
                    Write a Review
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="written-tab" data-bs-toggle="pill" data-bs-target="#written" type="button" role="tab" aria-controls="written" aria-selected="false">
                    Written Reviews
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="received-tab" data-bs-toggle="pill" data-bs-target="#received" type="button" role="tab" aria-controls="received" aria-selected="false">
                    Received Reviews
                </button>
            </li>
        </ul>

        <!-- Tab content -->
        <div class="tab-content" id="reviewTabsContent">

            <!-- Write a Review Tab -->
            <div class="tab-pane fade show active" id="write" role="tabpanel" aria-labelledby="write-tab">
                <form method="POST" action="review.php">
                    <div class="mb-3">
                        <label class="form-label" for="partner">Partner</label>
                        <select class="form-select" name="partner_dropdown" required>
                            <option selected disabled>Select...</option>
                            <?php
                            $partners = loadPartnerByUserID($logged_in_user_id);
                            if (is_array($partners) && !empty($partners))
                                foreach ($partners as $partner) 
                                    echo '<option value="' . htmlspecialchars($partner['USER_ID']) . '">' . htmlspecialchars($partner['NAME']) . '</option>';
                            else 
                                echo '<option disabled>No partners found</option>';
                            ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="age" class="form-label">Rating</label>
                            <input type="number" class="form-control" id="rating" name="rating" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">Comment</label>
                        <textarea class="form-control" name="comment" id="comment" rows="4" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-4" name="submit_review">Submit</button>
                </form>
            </div>

            <!-- Written Reviews Tab -->
            <div class="tab-pane fade" id="written" role="tabpanel" aria-labelledby="written-tab">
                <div class="row" id="written-reviews-container">
                    <?php
                    $written_reviews = getReviewByReviewee($logged_in_user_id);
                    foreach ($written_reviews as $review) {
                        $
                    }
                    ?>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Review for Bob</h5>
                                <p class="card-text">Very engaging and helpful partner!</p>
                                <p><strong>Rating:</strong>★★★★★</p>
                                <p class="text-muted mt-2">Reviewed on 2025-07-01</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Review for Alice</h5>
                                <p class="card-text">It was okay.</p>
                                <p><strong>Rating:</strong>★★★☆☆</p>
                                <p class="text-muted mt-2">Reviewed on 2025-06-28</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Received Reviews Tab -->
            <div class="tab-pane fade" id="received" role="tabpanel" aria-labelledby="received-tab">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Review from Charlie</h5>
                                <p class="card-text">Great conversation, but sometimes hard to understand.</p>
                                <p><strong>Rating:</strong>★★★★☆</p>
                                <p class="text-muted mt-2">Reviewed on 2025-06-30</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Review from Diana</h5>
                                <p class="card-text">Wonderful experience!</p>
                                <p><strong>Rating:</strong>★★★★★</p>
                                <p class="text-muted mt-2">Reviewed on 2025-07-02</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h2>Reset</h2>
        <p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>

        <form method="POST" action="review.php">
            <!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
            <input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
            <p><input type="submit" value="Reset" name="reset"></p>
        </form>

        <hr />

        <h2>Display Tuples in DemoTable</h2>
        <form method="GET" action="review.php">
            <input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
            <input type="submit" name="displayTuples"> </p>
        </form>

<?php

	function handleResetRequest()
	{
		global $db_conn;

		// Drop old table
		$checkResult = executePlainSQL("SELECT table_name FROM user_tables WHERE table_name = 'REVIEWS'");
		$reviewTableExists = false;
		while (($row = oci_fetch_row($checkResult)) != false) {
			if ($row[0] == 'REVIEWS') {
				$reviewTableExists = true;
			}
		}
		if ($reviewTableExists) {
			executePlainSQL("DROP TABLE REVIEWS");
			echo "<br>Dropped existing REVIEWS table<br>";
		}

		// Create new table
		echo "<br> creating new table <br>";
		executePlainSQL("CREATE TABLE Reviews (pair_id char(20),
											reviewee_id varchar(20),
											reviewed_at date DEFAULT SYSDATE,
											rating int DEFAULT 3 CHECK(rating >= 0 AND rating <= 5),
											comment clob,
                                            PRIMARY KEY (pair_id, reviewee_id)
											)");	
		insertReviewData();
		oci_commit($db_conn);
	}

	function handleDisplayRequest()
	{
		printReviews(); // TODO in print-tuples.phps
	}

    // HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
            if (array_key_exists('submit_review', $_POST))
				handleReviewSubmission(); // TODO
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

	if (isset($_POST['reset']) || isset($_POST['submit_review']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();
	
	// End PHP parsing and send the rest of the HTML content
?>

</body>

</html>