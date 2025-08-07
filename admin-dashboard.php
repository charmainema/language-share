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
connectToDB();



function getCountryReviewStatsWithGlobalAvgComparison()
{
    global $db_conn;
    $result = executePlainSQL(getCountryReviewStatsWithGlobalAvgComparisonQuery());
    $resultArray = [];
    while ($row = oci_fetch_array($result, OCI_ASSOC + OCI_RETURN_NULLS)) {
        $row['diff_from_overall'] = $row['AVG_RATING'] - $row['OVERALL_AVG'];
        $resultArray[] = $row;
    }
    return $resultArray;
}

$rawData = getCountryReviewStatsWithGlobalAvgComparison();
function prepareChartData($rawData) {
    $countries = [];
    $avgRatings = [];
    $diffs = [];
    foreach ($rawData as $row) {
        $countries[] = $row['COUNTRY'];
        $avgRatings[] = floatval($row['AVG_RATING']);
        $diffs[] = floatval($row['diff_from_overall']);
    }
    return [
        'countries' => $countries,
        'avgRatings' => $avgRatings,
        'diffs' => $diffs
    ];
}

$chartData = prepareChartData($rawData);
function renderRatingChartScript($chartData) {
    ?>
    <script>
        const countries = <?= json_encode($chartData['countries']); ?>;
        const avgRatings = <?= json_encode($chartData['avgRatings']); ?>;
        const diffs = <?= json_encode($chartData['diffs']); ?>;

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
    <?php
}

// Demo-ing the Query: Aggregation with GROUP BY
function getAcceptedRequestByAgeGroup()
{
    global $db_conn;
    $result = executePlainSQL(getAcceptedRequestByAgeGroupQuery());
    $resultArray = [];
    while ($row = oci_fetch_assoc($result)) {
        $resultArray[] = $row;
    }
    return $resultArray;
}

$ageGroupAcceptanceStats = getAcceptedRequestByAgeGroup();
function renderAgeGroupAcceptanceTable($stats)
{
    ?>
    <div class="container mt-5">
        <h3 class="mb-4">Request Acceptance Rate by Age Group (10-year intervals)</h3>
        <table class="table table-bordered table-hover table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Age Group</th>
                    <th>Total Requests</th>
                    <th>Accepted Requests</th>
                    <th>Acceptance Rate</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats as $row): ?>
                    <tr>
                        <td><?= $row['AGE_GROUP_START'] ?> - <?= $row['AGE_GROUP_START'] + 9 ?></td>
                        <td><?= $row['TOTAL_COUNT'] ?></td>
                        <td><?= $row['ACCEPTED_COUNT'] ?></td>
                        <td><?= number_format($row['ACCEPTANCE_RATE'] * 100, 1) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

// Demo-ing the Query: Aggregation with HAVING
$lowReviewRatingUsers = getLowReviewRatingUsers(3);
function getLowReviewRatingUsers($rating)
{
    global $db_conn;
    $result = executePlainSQL(getRevieweeLessThanRatingQuery($rating));
    $resultArray = [];
    while ($row = oci_fetch_assoc($result)) {
        $resultArray[] = $row;
    }
    return $resultArray;
}

function renderLowReviewRatingUsersTable($users)
{
    ?>
    <div class="container mt-4">
        <h3 class="mb-4">Users with Average Rating Below 3 and Their Reviews</h3>
        <table class="table table-bordered table-hover table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Reviewee ID</th>
                    <th>Reviewee Name</th>
                    <th>Reviewer ID</th>
                    <th>Reviewer Name</th>
                    <th>Rating</th>
                    <th>Review Comment</th>
                    <th>Reviewed At</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($users) === 0): ?>
                    <tr><td colspan="7">No records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['REVIEWEE_ID'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['REVIEWEE_NAME'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['REVIEWER_ID'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['REVIEWER_NAME'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['RATING'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['REVIEW_COMMENT'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['REVIEWED_AT'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function countUsersByExactPracticeModes($countModes, $modes)
{
    global $db_conn;
    $placeholders = "'" . implode("','", $modes) . "'";

    $result = $countModes == 3 ? $result = executePlainSQL(getUserPreferredAllPracticeModeQuery()) : 
                                    $result = executePlainSQL(countUsersWithExactModesQuery($countModes, $placeholders));
    $resultArray = [];
    while ($row = oci_fetch_array($result, OCI_ASSOC))
        $resultArray[] = $row;
    return $resultArray[0]['USER_COUNT'] ?? 0;
}

function countUsersBySelectedPracticeModes($text, $online, $inperson)
{
    global $db_conn;
    $modes = [];
    if ($text) $modes[] = 'Text';
    if ($online) $modes[] = 'Online';
    if ($inperson) $modes[] = 'In-Person';
    if (count($modes) === 0) return 0;
    return countUsersByExactPracticeModes(count($modes), $modes);
}

function renderPracticeModeUserCountTable()
{
    ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
            <th>Text</th>
            <th>Online</th>
            <th>In-Person</th>
            <th>Number of Users</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $modes = [
            ['V','V','V'],
            ['X','V','V'],
            ['V','X','V'],
            ['V','V','X'],
            ['V','X','X'],
            ['X','V','X'],
            ['X','X','V'],
            ];
            foreach ($modes as $mode) {
            $count = countUsersBySelectedPracticeModes(
                $mode[0] === 'V', 
                $mode[1] === 'V', 
                $mode[2] === 'V'
            );
            echo "<tr><td>{$mode[0]}</td><td>{$mode[1]}</td><td>{$mode[2]}</td><td>{$count}</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <?php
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
                <button class="nav-link active" id="rating-tab" data-bs-toggle="pill" data-bs-target="#rating" type="button" role="tab" aria-controls="rating" aria-selected="true">
                    View Rating Stats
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
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="prefer-mode-tab" data-bs-toggle="pill" data-bs-target="#mode-preference" type="button" role="tab" aria-controls="mode-preference" aria-selected="false">
                    View Practice Mode Preference
                </button>
            </li>
        </ul>

        <div class="tab-content" id="reviewTabsContent">
            <div class="tab-pane fade show active" id="rating" role="tabpanel" aria-labelledby="rating-tab">
                <canvas id="ratingChart" width="800" height="400"></canvas>
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <?php renderRatingChartScript($chartData); ?>
            </div>

            <div class="tab-pane fade" id="request" role="tabpanel" aria-labelledby="request-tab">
                <?php renderAgeGroupAcceptanceTable($ageGroupAcceptanceStats); ?>
            </div>

            <div class="tab-pane fade" id="low-rating" role="tabpanel" aria-labelledby="low-rating-tab">
                <?php renderLowReviewRatingUsersTable($lowReviewRatingUsers); ?>
            </div>

            <div class="tab-pane fade" id="mode-preference" role="tabpanel" aria-labelledby="mode-preference-tab">
                <?php renderPracticeModeUserCountTable(); ?>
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
        resetPreferredPracticeModeTable();
        insertPreferredPracticeModeData();
	}

	function handleDisplayRequest()
	{
        printPreferredPracticeMode();
	}

    function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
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
