<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
$logged_in_user_id = $_SESSION['logged_in_user_id'] ?? '';

include('includes/db-connection.php');
include('handlers/sql-operations.php');

$db_conn = NULL;

$selectedUserColumns = [];
$selectedUTZColumns = [];
$selectedPPMColumns = [];
$selectedPMColumns = [];
$selectedPostColumns = [];
$selectedRequestColumns = [];
$selectedEPColumns = [];
$selectedUPColumns = [];
$selectedReviewColumns = [];
$selectedTSColumns = [];
$selectedOSColumns = [];
$selectedIPSColumns = [];

$userData = [];
$UTZData = [];
$PPMData = [];
$PMData = [];
$postColumns = [];
$requestData = [];
$EPData = [];
$UPData = [];
$reviewData = [];
$TSData = [];
$OSData = [];
$IPSData = [];

function renderTable($rows, $columns)
{
    if (empty($columns)) return;
    ?>
    <div class="container mt-4">
        <h3 class="mb-4">Selected Columns</h3>
        <table class="table table-bordered table-hover table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <?php foreach ($columns as $col): ?>
                        <th><?= htmlspecialchars($col) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rows) === 0): ?>
                    <tr><td colspan="<?= count($columns) ?>">No records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($columns as $col): ?>
                                <td><?= htmlspecialchars(($row[strtoupper($col)] instanceof OCILob) ? $row[strtoupper($col)]->load() : ($row[strtoupper($col)] ?? '')) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function handlePOSTRequest()
{
    global $selectedUserColumns, $userData;
    global $selectedUTZColumns, $UTZData;
    global $selectedPPMColumns, $PPMData;
    global $selectedPMColumns, $PMData;
    global $selectedPostColumns, $postData;
    global $selectedRequestColumns, $requestData;
    global $selectedEPColumns, $EPData;
    global $selectedUPColumns, $UPData;
    global $selectedReviewColumns, $reviewData;
    global $selectedTSColumns, $TSData;
    global $selectedOSColumns, $OSData;
    global $selectedIPSColumns, $IPSData;

    if (isset($_POST['user'])) {
        $selectedUserColumns = $_POST['userColumns'] ?? [];
        $userData = getDataByColumns($selectedUserColumns, "Users");
    }
    else if (isset($_POST['UTZ'])) {
        $selectedUTZColumns = $_POST['UTZColumns'] ?? [];
        $UTZData = getDataByColumns($selectedUTZColumns, "UserTimeZone");
    }
    else if (isset($_POST['PPM'])) {
        $selectedUTZColumns = $_POST['PPMColumns'] ?? [];
        $UTZData = getDataByColumns($selectedUTZColumns, "PreferredPracticeMode");
    }
    else if (isset($_POST['PM'])) {
        $selectedPMColumns = $_POST['PMColumns'] ?? [];
        $PMData = getDataByColumns($selectedPMColumns, "PracticeMode");
    }
    else if (isset($_POST['post'])) {
        $selectedPostColumns = $_POST['postColumns'] ?? [];
        $postData = getDataByColumns($selectedPostColumns, "Post");
    }
    else if (isset($_POST['request'])) {
        $selectedRequestColumns = $_POST['requestColumns'] ?? [];
        $requestData = getDataByColumns($selectedRequestColumns, "Request");
    }
    else if (isset($_POST['EP'])) {
        $selectedEPColumns = $_POST['EPColumns'] ?? [];
        $EPData = getDataByColumns($selectedEPColumns, "ExchangePair");
    }
    else if (isset($_POST['UP'])) {
        $selectedUPColumns = $_POST['UPColumns'] ?? [];
        $UPData = getDataByColumns($selectedUPColumns, "UserPair");
    }
    else if (isset($_POST['review'])) {
        $selectedReviewColumns = $_POST['reviewColumns'] ?? [];
        $reviewData = getDataByColumns($selectedReviewColumns, "Review");
    }
    else if (isset($_POST['TS'])) {
        $selectedTSColumns = $_POST['TSColumns'] ?? [];
        $TSData = getDataByColumns($selectedTSColumns, "TextSession");
    }
    else if (isset($_POST['OS'])) {
        $selectedOSColumns = $_POST['OSColumns'] ?? [];
        $OSData = getDataByColumns($selectedOSColumns, "OnlineSession");
    }
    else if (isset($_POST['IPS'])) {
        $selectedIPSColumns = $_POST['IPSColumns'] ?? [];
        $IPSData = getDataByColumns($selectedIPSColumns, "InPersonSession");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    connectToDB();
    handlePOSTRequest();
    disconnectFromDB();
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
<div class="container">
    <h3>User Table</h3>
    <form method="POST" action="view-data.php">
        <label for="user">Choose columns:</label>
        <select name="userColumns[]" id="user" multiple class="form-select mb-3" required>
            <option value="user_id">user_id</option>
            <option value="name">name</option>
            <option value="email">email</option>
            <option value="country">country</option>
            <option value="city">city</option>
            <option value="age">age</option>
            <option value="gender">gender</option>
            <option value="bio">bio</option>
        </select>
        <input type="submit" name="user" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php 
    renderTable($userData, $selectedUserColumns); ?>

    <h3>UserTimeZone Table</h3>
    <form method="POST" action="view-data.php">
        <label for="UTZ">Choose columns:</label>
        <select name="UTZColumns[]" id="UTZ" multiple class="form-select mb-3" required>
            <option value="country">country</option>
            <option value="city">city</option>
            <option value="time_zone">time_zone</option>
        </select>
    <input type="submit" name="UTZ" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($UTZData, $selectedUTZColumns); ?>

    <h3>PreferredPracticeMode Table</h3>
    <form method="POST" action="view-data.php">
        <label for="PPM">Choose columns:</label>
        <select name="PPMColumns[]" id="PPM" multiple class="form-select mb-3" required>
            <option value="user_id">user_id</option>
            <option value="mode_name">mode_name</option>
        </select>
    <input type="submit" name="PPM" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($PPMData, $selectedPPMColumns); ?>

    <h3>PracticeMode Table</h3>
    <form method="POST" action="view-data.php">
        <label for="PM">Choose columns:</label>
        <select name="PMColumns[]" id="PM" multiple class="form-select mb-3" required>
            <option value="mode_name">mode_name</option>
            <option value="mode_description">mode_description</option>
        </select>
    <input type="submit" name="PM" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($PMData, $selectedPMColumns); ?>

    <h3>Post Table</h3>
    <form method="POST" action="view-data.php">
        <label for="post">Choose columns:</label>
        <select name="postColumns[]" id="post" multiple class="form-select mb-3" required>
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
    <input type="submit" name="post" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($postData, $selectedPostColumns); ?>

    <h3>Request Table</h3>
    <form method="POST" action="view-data.php">
        <label for="request">Choose columns:</label>
        <select name="requestColumns[]" id="request" multiple class="form-select mb-3" required>
            <option value="request_id">request_id</option>
            <option value="user_id">user_id</option>
            <option value="post_id">post_id</option>
            <option value="content">content</option>
            <option value="availability">availability</option>
            <option value="status">status</option>
            <option value="requested_at">requested_at</option>
        </select>
    <input type="submit" name="request" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($requestData, $selectedRequestColumns); ?>

    <h3>ExchangePair Table</h3>
    <form method="POST" action="view-data.php">
        <label for="EP">Choose columns:</label>
        <select name="EPColumns[]" id="EP" multiple class="form-select mb-3" required>
            <option value="pair_id">pair_id</option>
            <option value="user1_id">user1_id</option>
            <option value="user2_id">user2_id</option>
        </select>
    <input type="submit" name="EP" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($EPData, $selectedEPColumns); ?>

    <h3>UserPair Table</h3>
    <form method="POST" action="view-data.php">
        <label for="UP">Choose columns:</label>
        <select name="UPColumns[]" id="UP" multiple class="form-select mb-3" required>
            <option value="user_id">user_id</option>
            <option value="pair_id">pair_id</option>
        </select>
    <input type="submit" name="UP" class="btn btn-primary" value="Display Selected Columns">
    </form>
   <?php renderTable($UPData, $selectedUPColumns); ?>

    <h3>Review Table</h3>
    <form method="POST" action="view-data.php">
        <label for="review">Choose columns:</label>
        <select name="reviewColumns[]" id="review" multiple class="form-select mb-3" required>
            <option value="pair_id">pair_id</option>
            <option value="reviewee_id">reviewee_id</option>
            <option value="reviewed_at">reviewed_at</option>
            <option value="rating">rating</option>
            <option value="review_comment">review_comment</option>
        </select>
    <input type="submit" name="review" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($reviewData, $selectedReviewColumns); ?>

    <h3>TextSession Table</h3>
    <form method="POST" action="view-data.php">
        <label for="TS">Choose columns:</label>
        <select name="TSColumns[]" id="TS" multiple class="form-select mb-3" required>
            <option value="session_id">session_id</option>
            <option value="pair_id">pair_id</option>
            <option value="confirmed">confirmed</option>
            <option value="time">time</option>
            <option value="record">record</option>
        </select>
    <input type="submit" name="TS" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($TSData, $selectedTSColumns); ?>

    <h3>OnlineSession Table</h3>
    <form method="POST" action="view-data.php">
        <label for="OS">Choose columns:</label>
        <select name="OSColumns[]" id="OS" multiple class="form-select mb-3" required>
            <option value="session_id">session_id</option>
            <option value="pair_id">pair_id</option>
            <option value="confirmed">confirmed</option>
            <option value="time">time</option>
            <option value="access_link">access_link</option>
        </select>
    <input type="submit" name="OS" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($OSData, $selectedOSColumns); ?>

    <h3>InPersonSession Table</h3>
    <form method="POST" action="view-data.php">
        <label for="IPS">Choose columns:</label>
        <select name="IPSColumns[]" id="IPS" multiple class="form-select mb-3" required>
            <option value="session_id">session_id</option>
            <option value="pair_id">pair_id</option>
            <option value="confirmed">confirmed</option>
            <option value="time">time</option>
            <option value="country">country</option>
            <option value="city">city</option>
            <option value="address">address</option>
        </select>
    <input type="submit" name="IPS" class="btn btn-primary" value="Display Selected Columns">
    </form>
    <?php renderTable($IPSData, $selectedIPSColumns); ?>

</div>
</body>
</html>
