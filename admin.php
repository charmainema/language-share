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



function getAggregatedRatingByCountry()
{
    global $db_conn;
    $result = executePlainSQL(nestedAggregateReviewRating());
    $resultArray = [];
    while ($row = oci_fetch_array($result, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $row['diff_from_overall'] = $row['AVG_RATING'] - $row['OVERALL_AVG'];
        $resultArray[] = $row;
    }
    return $resultArray;
}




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
                <button class="nav-link active" id="write-tab" data-bs-toggle="pill" data-bs-target="#write" type="button" role="tab" aria-controls="write" aria-selected="true">
                    New Post
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="written-tab" data-bs-toggle="pill" data-bs-target="#written" type="button" role="tab" aria-controls="written" aria-selected="false">
                    My Posts
                </button>
            </li>
        </ul>

        <?php
        $data = getAggregatedRatingByCountry();
        ?>

        <canvas id="ratingChart" width="800" height="400"></canvas>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const countries = <?php echo json_encode(array_column($data, 'COUNTRY')); ?>;
            const avgRatings = <?php echo json_encode(array_map(fn($d) => floatval($d['AVG_RATING']), $data)); ?>;
            const diffs = <?php echo json_encode(array_map(fn($d) => floatval($d['diff_from_overall']), $data)); ?>;

            const ctx = document.getElementById('ratingChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: countries,
                    datasets: [
                        {
                            label: 'Average Rating',
                            data: avgRatings,
                            backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        },
                        {
                            label: 'Difference from Overall Avg',
                            data: diffs,
                            backgroundColor: 'rgba(255, 99, 132, 0.7)',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Rating'
                            }
                        }
                    }
                }
            });
        </script>
    </div>
</body>
<?php

    function handleResetRequest()
    {
        resetPostTable();
        insertPostData();
    }

    function handleDisplayRequest()
    {
        printPost();
    }

    function handleNewPostRequest()
    {
        global $logged_in_user_id;
        $teaching_lang = $_POST['teaching_language'] ?? '';
        $learning_lang = $_POST['learning_language'] ?? '';
        $availability = $_POST['availability'] ?? '';
        $post_content = $_POST['content'] ?? '';
        insertPost($logged_in_user_id, $availability, $learning_lang, $teaching_lang, $post_content);

    }

	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
			else if (array_key_exists('submitRequest', $_POST))
				handleNewPostRequest();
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

    if (isset($_POST['reset']) || isset($_POST['submit_post']))
            handlePOSTRequest();
    else if (isset($_GET['displayTuplesRequest']))
            handleGETRequest();

?>
</html>
