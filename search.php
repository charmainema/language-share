<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

include('db-connection.php');
connectToDB();


/**
 * Fetches distinct values from a specified column in a specified table,
 * returns the data as a JSON string.
 * @param string $table  The name of the table to query.
 * @param string $column The name of the column to select distinct values from.
 * @return string JSON-encoded array of distinct column values.
 * Example usage:
 * echo loadColumnTupleJSON('POST', 'TEACHING_LANGUAGE');
 */
function loadColumnTupleJSON($table, $column) {
    global $db_conn;
    $cmdStr = "SELECT DISTINCT $column FROM $table";
    $statement = oci_parse($db_conn, $cmdStr);
	oci_execute($statement);

    $languages = [];
    while ($row = oci_fetch_assoc($statement)) {
        if (!empty($row[$column]))
            $languages[] = $row[$column];
    }
    return printColumnTuplesFromJSON(json_encode($languages, JSON_UNESCAPED_UNICODE));
}

function printColumnTuplesFromJSON($jsonStr) {
    $requests = json_decode($jsonStr, true);
    if (!$requests) {
        echo "No requests found or invalid JSON.";
        return;
    }
    foreach ($requests as $lang)
        echo "<div>Teaching Language: " . htmlspecialchars($lang) . "</div><hr>";
}

loadColumnTupleJSON();


function searchPostbyLanguage($teachingLanguage, $learningLanguage) {
    global $db_conn;


}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Language Exchange</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include 'header.php'; ?>
    <!-- Search Form -->
    <div class="container my-4">
        <form class="row g-3" method="GET" action="index.php">
            <div class="col-md-3">
                <label class="form-label">Native Language</label>
                <select class="form-select" name="native_language">
                <option selected disabled>Select...</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Target Language</label>
                <select class="form-select" name="target_language">
                <option selected disabled>Select...</option>
                </select>
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary w-100">Search Partner</button>
            </div>
        </form>
    </div>

    <!-- Matching Results Placeholder -->
    <div class="container mb-5">
        <h4 class="mb-3">Matching Partners</h4>
        <ul class="list-group">
            <!-- User 1 -->
            <li class="list-group-item">
                <div class="row">
                    <div class="col-md-9">
                        <strong>Name:</strong> Alice<br>
                        <strong>From:</strong> Japan, Tokyo<br>
                        <strong>Native Language:</strong> Japanese<br>
                        <strong>Target Language:</strong> English<br>
                        <strong>Available Time:</strong> Weekends<br>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="#" class="btn btn-sm btn-outline-primary mb-2 w-100">Send Request</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary w-100">View Reviews</a>
                    </div>
                </div>
            </li>

            <!-- User 2 -->
            <li class="list-group-item">
                <div class="row">
                    <div class="col-md-9">
                        <strong>Name:</strong> Carlos<br>
                        <strong>From:</strong> Mexico, Mexico City<br>
                        <strong>Native Language:</strong> Spanish<br>
                        <strong>Target Language:</strong> French<br>
                        <strong>Available Time:</strong> Weeknights<br>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="#" class="btn btn-sm btn-outline-primary mb-2 w-100">Send Request</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary w-100">View Reviews</a>
                    </div>
                </div>
            </li>

            <!-- User 3 -->
            <li class="list-group-item">
                <div class="row">
                    <div class="col-md-9">
                        <strong>Name:</strong> Li Wei<br>
                        <strong>From:</strong> China, Shanghai<br>
                        <strong>Native Language:</strong> Mandarin<br>
                        <strong>Target Language:</strong> German<br>
                        <strong>Available Time:</strong> Evenings (Mon–Thu)<br>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="#" class="btn btn-sm btn-outline-primary mb-2 w-100">Send Request</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary w-100">View Reviews</a>
                    </div>
                </div>
            </li>
        </ul>
    </div>



</body>
</html>
