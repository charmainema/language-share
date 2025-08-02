<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

include('includes/db-connection.php');
include('includes/reset-tables.php');
include('includes/create-tuples.php');
include('includes/print-tuples.php');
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
function loadColumnTupleJSON($table, $column) 
{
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

function printColumnTuplesFromJSON($jsonStr) 
{
    $requests = json_decode($jsonStr, true);
    if (!$requests) {
        echo "No requests found or invalid JSON.";
        return;
    }
    foreach ($requests as $lang)
        echo "<div>Teaching Language: " . htmlspecialchars($lang) . "</div><hr>";
}

/**
 * Searches for open posts based on specified teaching and learning languages,
 * and processes the result into JSON format
 * @param string $teachingLanguage  The language the poster(user) offers to teach.
 * @param string $learningLanguage  The language the poster(user) wants to learn.
 *
 * @return string JSON-encoded array of matching posts.
 * Each element in the returned array is an associative array with the following fields:
 * - POST_ID:          Unique identifier of the post
 * - USER_ID:          ID of the poster
 * - NAME:             Name of the poster
 * - AGE:              Age of the poster
 * - GENDER:           Gender of the poster
 * - COUNTRY:          User's country
 * - CITY:             User's city
 * - AVAILABILITY:     Availability schedule (as a string)
 * - LEARNING_LANGUAGE: Language the poster wants to learn
 * - TEACHING_LANGUAGE: Language the poster offers to teach
 * - CONTENT:          Post content/description
 * - CREATED_AT:       Timestamp of when the post was created
 * - ACCEPTED_AT:      Timestamp of when the post was accepted (nullable)
 * - STATUS:           Status of the post must in ('Open', 'Accepted', 'Cancelled')
 * Example usage:
 * $json = searchPostbyLanguage("English", "Spanish");
 */
function searchPostbyLanguage($teachingLanguage, $learningLanguage) 
{
    global $db_conn;
    $cmdStr = "SELECT * 
                FROM Post P
                JOIN Users U ON P.user_id = U.user_id 
                WHERE teaching_language = '" . $teachingLanguage . "' 
                AND learning_language = '" . $learningLanguage . "'
                AND status IN ('Open')";
    #echo "<p>SQL syntax $cmdStr</p>";
    $statement = oci_parse($db_conn, $cmdStr);
    oci_execute($statement);

    $resultArray = [];
    while ($row = oci_fetch_assoc($statement)) {
        if (is_object($row['CONTENT']))         $row['CONTENT'] = $row['CONTENT']->load();
        if (is_object($row['AVAILABILITY']))    $row['AVAILABILITY'] = $row['AVAILABILITY']->load();
        if (is_object($row['BIO']))             $row['BIO'] = $row['BIO']->load();
        #echo "<p>tuple：</p><pre>" . print_r($row, true) . "</pre>";
        $resultArray[] = $row;
    }
    oci_commit($db_conn);
	return $jsonStr = json_encode($resultArray, JSON_UNESCAPED_UNICODE);
}

function printPostFromJSON($jsonStr) 
{
    $requests = json_decode($jsonStr, true);
    if (!$requests) {
        echo "No requests found or invalid JSON.";
        return;
    }
    foreach ($requests as $req) {
        echo "<div>";
        echo "Post ID: " . htmlspecialchars($req['POST_ID']) . "<br>";
		echo "User ID: " . htmlspecialchars($req['USER_ID']) . "<br>";
        echo "Name: " . htmlspecialchars($req['NAME']) . "<br>";
        echo "Email: " . htmlspecialchars($req['EMAIL']) . "<br>";
        echo "Age: " . htmlspecialchars($req['AGE']) . "<br>";
        echo "Gender: " . htmlspecialchars($req['GENDER']) . "<br>";
        echo "Country: " . htmlspecialchars($req['COUNTRY']) . "<br>";
        echo "City: " . htmlspecialchars($req['CITY']) . "<br>";
        echo "Bio: " . htmlspecialchars($req['BIO']) . "<br>";
        echo "Availability: " . htmlspecialchars($req['AVAILABILITY']) . "<br>";
		echo "Learning Language: " . htmlspecialchars($req['LEARNING_LANGUAGE']) . "<br>";
		echo "Teaching Language: " . htmlspecialchars($req['TEACHING_LANGUAGE']) . "<br>";
		echo "Content: " . htmlspecialchars($req['CONTENT']) . "<br>";
		echo "Created At: " . htmlspecialchars($req['CREATED_AT']) . "<br>";
		echo "Accepted At: " . htmlspecialchars($req['ACCEPTED_AT'] ?? '') . "<br>";
		echo "Status: " . htmlspecialchars($req['STATUS']) . "<br>";
        echo "</div><hr>";
    }
}


/**
 * Retrieves all reviews for a specified user (reviewee),
 * and returns the results as a JSON-encoded string.
 * @param string $user_id The user_id of the reviewee whose reviews are being fetched.
 * @return string JSON-encoded array of review records. Each record is an associative array:
 * - PAIR_ID        the review pair ID,
 * - REVIEWEE_ID    the user ID being reviewed,
 * - REVIEWED_AT    the date of the review (string format),
 * - RATING         the rating as an integer,
 * - REVIEW_COMMENT the review comment as a string
 * @throws Exception If the database query fails or connection issues occur (depending on executePlainSQL implementation).
 */
function getReviewsByUsers($user_id)
{
    global $db_conn;
    $cmdStr = "SELECT * FROM Review WHERE reviewee_id = '" . $user_id . "'";
    $result = executePlainSQL($cmdStr);

    $resultArray = [];
    while ($row = oci_fetch_assoc($result)) {
        if (is_object($row['REVIEW_COMMENT']))
            $row['REVIEW_COMMENT'] = $row['REVIEW_COMMENT']->load();
        $resultArray[] = $row;
    }
    oci_commit($db_conn);
    return $jsonStr = json_encode($resultArray, JSON_UNESCAPED_UNICODE);
}

function printReviewFromJSON($jsonStr)
{
    $reviews = json_decode($jsonStr, true);
    if (!$reviews) {
        echo "No reviews found or invalid JSON.";
        return;
    }
    foreach ($reviews as $req) {
        echo "<div>";
        echo "Pair ID: " . htmlspecialchars($req['PAIR_ID']) . "<br>";
		echo "Reviewee ID: " . htmlspecialchars($req['REVIEWEE_ID']) . "<br>";
        echo "Reviewed At: " . htmlspecialchars($req['REVIEWED_AT']) . "<br>";
        echo "Rating: " . htmlspecialchars($req['RATING']) . "<br>";
        echo "Comment: " . htmlspecialchars($req['REVIEW_COMMENT']) . "<br>";
        echo "</div><hr>";
    }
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
    <?php include 'includes/header.php'; ?>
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
