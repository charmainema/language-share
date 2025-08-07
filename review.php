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
include('handlers/reset-insert-tables.php');
// include('handlers/create-tuples.php');
include('handlers/print-tuples.php');
include('handlers/queries.php');
include('includes/alerts.php');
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
        $row['REVIEW_COMMENT'] = is_object($row['REVIEW_COMMENT']) ? $row['REVIEW_COMMENT']->load() : $row['REVIEW_COMMENT'];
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
        $row['REVIEW_COMMENT'] = is_object($row['REVIEW_COMMENT']) ? $row['REVIEW_COMMENT']->load() : $row['REVIEW_COMMENT'];
        $resultArray[] = $row;
    }
    return $resultArray;
}

function checkifReviewExist($pair_id, $reviewee_id)
{
    global $db_conn;
    $result = executePlainSQL(checkifReviewExistQuery($pair_id, $reviewee_id));
    if (($row = oci_fetch_row($result)) != false) {
        if ($row[0] > 0)
            return true;
    }
    return false;
}

function handleReviewSubmission()
{
    global $db_conn, $logged_in_user_id, $success;
    $success = true;
    $reviewee_id = $_POST['partner_dropdown'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $pair_id = min($logged_in_user_id, $reviewee_id) . max($logged_in_user_id, $reviewee_id);

    if (!checkifReviewExist($pair_id, $reviewee_id)) {
        executePlainSQL(insertReviewQuery($pair_id, $reviewee_id, $rating, $comment));
        oci_commit($db_conn);
        echo "<p>Review submitted successfully.</p>";   // TODO: not tested yet
        if ($success) renderAutoDismissAlert('reviewInsertAlert', 'success', 'Review inserted successfully!');
        else renderAutoDismissAlert('reviewInsertAlert', 'danger', 'Failed to insert review!');
    } else {
        executePlainSQL(updateReviewQuery($pair_id, $reviewee_id, $rating, $comment));
        oci_commit($db_conn);
        echo "<p>Review updated successfully.</p>";
        if ($success) renderAutoDismissAlert('reviewUpdateAlert', 'success', 'Review updated successfully!');
        else renderAutoDismissAlert('reviewUpdateAlert', 'danger', 'Failed to update review!');
    }
}

function loadReviewTemplateByRating($rating)
{
    global $db_conn;
    $statement = executePlainSQL(getReviewTemplateByRatingQuery($rating));
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement)) {
        //print_r($row);
        $resultArray[] = $row;
    }
    return $resultArray;
}
?>


<!--
  Bootstrap components used include nav-pills for toggling between written 
  and received reviews, tab-content and tab-pane for dynamically showing the relevant content,
  row and col-md for responsive grid layout, and card for cleanly displaying each review.
  These components help organize the interface and improve readability.
-->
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
                            <input onchange="loadCommentTemplate(this)" type="number" class="form-control" id="rating" name="rating" min="0" max="5" strp="1" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">Comment</label>
                        <textarea class="form-control" name="comment" id="comment" rows="4" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary px-4" name="submit_review">Submit</button>
                </form>

                <!-- retrieve comment templates corresponding to rating -->
                <?php
                    $template1 = loadReviewTemplateByRating(1)[0];
                    $comment1 = htmlspecialchars($template1['COMMENT_TEMPLATE']);

                    $template2 = loadReviewTemplateByRating(2)[0];
                    $comment2 = htmlspecialchars($template2['COMMENT_TEMPLATE']);

                    $template3 = loadReviewTemplateByRating(3)[0];
                    $comment3 = htmlspecialchars($template3['COMMENT_TEMPLATE']);

                    $template4 = loadReviewTemplateByRating(4)[0];
                    $comment4 = htmlspecialchars($template4['COMMENT_TEMPLATE']);

                    $template5 = loadReviewTemplateByRating(5)[0];
                    $comment5 = htmlspecialchars($template5['COMMENT_TEMPLATE']);
                ?>

                <script>
                    // loads comment template based on selected rating
                    function loadCommentTemplate(element) {
                        rating = element.value;
                        textBox = document.getElementById("comment");

                        if (rating == "1") {
                            textBox.innerHTML = "<?php echo $comment1; ?>"
                        } else if (rating == "2") {
                            textBox.innerHTML = "<?php echo $comment2; ?>"
                        } else if (rating == "3") {
                            textBox.innerHTML = "<?php echo $comment3; ?>"
                        } else if (rating == "4") {
                            textBox.innerHTML = "<?php echo $comment4; ?>"
                        } else if (rating == "5") {
                            textBox.innerHTML = "<?php echo $comment5; ?>"
                        }
                    }
                </script>
            </div>

            <!-- Written Reviews Tab -->
            <div class="tab-pane fade" id="written" role="tabpanel" aria-labelledby="written-tab">
                <div class="row" id="written-reviews-container">
                    <?php
                    $written_reviews = getReviewByReviewer($logged_in_user_id);
                    foreach ($written_reviews as $review) {
                        $pair_id        = htmlspecialchars($review['PAIR_ID']);
                        $reviewee_id    = htmlspecialchars($review['REVIEWEE_ID']);
                        $reviewee_name  = htmlspecialchars($review['REVIEWEE_NAME']);
                        $reviewed_at    = htmlspecialchars($review['REVIEWED_AT']);
                        $rating         = htmlspecialchars($review['RATING']);
                        $stars          = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                        $comment        = htmlspecialchars($review['REVIEW_COMMENT']);
                        echo '
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Review for ' . $reviewee_name . '</h5>
                                    <p class="card-text">' . $comment . '</p>
                                    <p><strong>Rating:</strong> ' . $stars  . '</p>
                                    <p class="text-muted mt-2">Reviewed on ' . $reviewed_at . '</p>
                                </div>
                            </div>
                        </div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Received Reviews Tab -->
            <div class="tab-pane fade" id="received" role="tabpanel" aria-labelledby="received-tab">
                <div class="row">
                    <?php
                    $received_reviews = getReviewByReviewee($logged_in_user_id);
                    foreach ($received_reviews as $review) {
                        $pair_id        = htmlspecialchars($review['PAIR_ID']);
                        $reviewee_id    = htmlspecialchars($review['REVIEWEE_ID']);
                        $reviewer_id    = htmlspecialchars($review['REVIEWER_ID']);
                        $reviewer_name  = htmlspecialchars($review['REVIEWER_NAME']);
                        $reviewed_at    = htmlspecialchars($review['REVIEWED_AT']);
                        $rating         = htmlspecialchars($review['RATING']);
                        $stars          = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                        $comment        = htmlspecialchars($review['REVIEW_COMMENT']);
                        echo '
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Review from ' . $reviewer_name . '</h5>
                                    <p class="card-text">' . $comment . '</p>
                                    <p><strong>Rating:</strong> ' . $stars  . '</p>
                                    <p class="text-muted mt-2">Reviewed on ' . $reviewed_at . '</p>
                                </div>
                            </div>
                        </div>';
                    }
                    ?>
                </div>
            </div>
        </div>

        <form method="POST" action="review.php">
            <input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
            <p><input type="submit" value="Reset" name="reset"></p>
        </form>
        <hr />
        <form method="GET" action="review.php">
            <input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
            <input type="submit" name="displayTuples"> </p>
        </form>

<?php

	function handleResetRequest()
	{
		resetReviewTable();
        resetReviewTemplateTable();
        insertReviewData();
        insertReviewTemplateData();
	}

	function handleDisplayRequest()
	{
		printReview();
        printReviewTemplate();
	}


    // HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
            if (array_key_exists('submit_review', $_POST))
				handleReviewSubmission();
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