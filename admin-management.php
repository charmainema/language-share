<?php
putenv("NLS_LANG=AMERICAN_AMERICA.AL32UTF8");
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



function getReviewTemplate()
{
    global $db_conn;
    $result = executePlainSQL(getReviewTemplateQuery());
    $resultArray = [];
    while ($row = oci_fetch_array($result, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $resultArray[] = $row;
    }
    return $resultArray;
}

$reviewTemplateArray = getReviewTemplate();


?>
<html>
<head>
    <meta charset="UTF-8">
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
                <button class="nav-link active" id="rating-tab" data-bs-toggle="pill" data-bs-target="#rating" type="button" role="tab" aria-controls="rating" aria-selected="true">
                    Edit Review Template
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="request-tab" data-bs-toggle="pill" data-bs-target="#request" type="button" role="tab" aria-controls="request" aria-selected="false">
                    View Request Stats
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="low-rating-tab" data-bs-toggle="pill" data-bs-target="#low-rating" type="button" role="tab" aria-controls="low-rating" aria-selected="false">
                    Low Rating Users
                </button>
            </li>
        </ul>

        <div class="tab-content" id="reviewTabsContent">
            <div class="tab-pane fade show active" id="rating" role="tabpanel" aria-labelledby="rating-tab">
                
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Rating</th>
                            <th scope="col">Star Label</th>
                            <th scope="col">Comment Template</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reviewTemplateArray as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['RATING']) ?></td>
                                <td><?= $row['STAR_LABEL'] ?></td>
                                <td>
                                    <form method="post" class="d-flex">
                                        <input type="hidden" name="rating" value="<?= htmlspecialchars($row['RATING']) ?>">
                                        <input type="text" class="form-control me-2" name="comment_template" value="<?= htmlspecialchars($row['COMMENT_TEMPLATE']) ?>" required>
                                        <input type="hidden" id="updateRequest" name="updateRequest">
                                        <input type="submit" class="btn btn-primary btn-sm" name="update"></button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post" onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="rating" value="<?= htmlspecialchars($row['RATING']) ?>">
                                        <input type="hidden" id="deleteRequest" name="deleteRequest">
                                        <button type="submit" class="btn btn-danger btn-sm" name="delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            
            </div>

            <div class="tab-pane fade" id="request" role="tabpanel" aria-labelledby="request-tab">

            </div>

            <div class="tab-pane fade" id="low-rating" role="tabpanel" aria-labelledby="low-rating-tab">

            </div>
        </div>

    </div>
    <form method="POST" action="">
            <input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
            <p><input type="submit" value="Reset" name="reset"></p>
        </form>
        <hr />
        <form method="GET" action="">
            <input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
            <input type="submit" name="displayTuples"> </p>
    </form>

</body>

<?php
    function handleResetRequest()
	{
        resetReviewTemplateTable();
        insertReviewTemplateData();
	}

	function handleDisplayRequest()
	{
        printReviewTemplate();
	}

    function handleUpdateRequest()
    {
        global $db_conn, $success;
        $success = true;
        $rating = $_POST['rating'];
        $comment_templdate = $_POST['comment_template'];
        executePlainSQL(udpateReviewTemplateQuery($rating, $comment_templdate));
        oci_commit($db_conn);
        if ($success) {
			renderAutoDismissAlert('templateUpdateAlert', 'success', 'Template updated successfully!', 2000, 1000);
		} else {
			renderAutoDismissAlert('templateUpdateAlert', 'danger', 'Failed to update Template!', 2000, 1000);
		}
        echo "<script>window.location.href = window.location.href;</script>";
        exit();
    }

    function handleDeleteRequest()
    {
        global $db_conn, $success;
        $success = true;
        $rating = $_POST['rating'];
        executePlainSQL(deleteReviewTemplateByRatingQuery($rating));
        oci_commit($db_conn);
        if ($success) {
			renderAutoDismissAlert('templateDeleteAlert', 'success', 'Template deleted successfully!');
		} else {
			renderAutoDismissAlert('templateDeleteAlert', 'danger', 'Failed to delete Template!');
		}
        echo "<script>window.location.href = window.location.href;</script>";
        exit();
    }

    function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
            else if (array_key_exists('updateRequest', $_POST))
				handleUpdateRequest();
			else if (array_key_exists('deleteRequest', $_POST))
				handleDeleteRequest();
			disconnectFromDB();
		}
	}

    function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('displayTuples', $_GET))
				handleDisplayRequest();
			disconnectFromDB();
		}
	}

    if (isset($_POST['reset']) || isset($_POST['update']) || isset($_POST['delete']))
            handlePOSTRequest();
    else if (isset($_GET['displayTuplesRequest']))
            handleGETRequest();

?>
</html>
