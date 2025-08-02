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
 * echo loadColumnTuple('POST', 'TEACHING_LANGUAGE');
 */
function loadColumnDistinctTuples($table, $column) 
{
    global $db_conn;
    $cmdStr = "SELECT DISTINCT $column FROM $table";
    $statement = oci_parse($db_conn, $cmdStr);
	oci_execute($statement);

    $values = [];
    while ($row = oci_fetch_assoc($statement)) {
        if (!empty($row[$column]))
            $values[] = $row[$column];
    }
    return $values;
}

/**
 * Searches for open language exchange posts based on specified teaching and learning languages
 * @param string $teachingLanguage  The language the user offers to teach
 * @param string $learningLanguage  The language the user wants to learn
 * @return array An array of associative arrays. Each array represents a matching post with the following keys:
 *   - POST_ID           : string   — Unique identifier of the post
 *   - USER_ID           : string   — ID of the user who created the post
 *   - NAME              : string   — User’s full name
 *   - AGE               : int      — User’s age
 *   - GENDER            : string   — User’s gender
 *   - COUNTRY           : string   — User’s country
 *   - CITY              : string   — User’s city
 *   - AVAILABILITY      : string   — User’s available schedule (converted from CLOB if needed)
 *   - LEARNING_LANGUAGE : string   — Language the user wants to learn
 *   - TEACHING_LANGUAGE : string   — Language the user can teach
 *   - CONTENT           : string   — Description of the post (converted from CLOB if needed)
 *   - CREATED_AT        : string   — Post creation timestamp
 *   - ACCEPTED_AT       : string|null — When the post was accepted (nullable)
 *   - STATUS            : string   — Must be one of: 'Open', 'Accepted', or 'Cancelled'
 *   - BIO               : string|null — Optional user biography (converted from CLOB if needed)
 * @example
 *   $posts = searchPostbyLanguage("English", "Spanish");
 *   foreach ($posts as $post) {
 *       echo $post['NAME'];
 *   }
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
    $statement = executePlainSQL($cmdStr);
    $resultArray = [];
    while ($row = oci_fetch_assoc($statement)) {
        $row['CONTENT'] = is_object($row['CONTENT']) ? $row['CONTENT']->load() : $row['CONTENT'];
        $row['AVAILABILITY'] = is_object($row['AVAILABILITY']) ? $row['AVAILABILITY']->load() : $row['AVAILABILITY'];
        $row['BIO'] = is_object($row['BIO']) ? $row['BIO']->load() : $row['BIO'];
        #echo "<p>tuple：</p><pre>" . print_r($row, true) . "</pre>";
        $resultArray[] = $row;
    }
    return $resultArray;
}

/**
 * Fetches all reviews written for a given user (as reviewee).
 * @param string $user_id The user ID of the reviewee whose reviews are being retrieved.
 * @return array An array of associative arrays, where each array represents a review and includes:
 *   - PAIR_ID         : string — the ID of the language exchange pair
 *   - REVIEWEE_ID     : string — the ID of the user being reviewed
 *   - REVIEWED_AT     : string — the timestamp when the review was submitted
 *   - RATING          : int    — the numerical rating given
 *   - REVIEW_COMMENT  : string — the review text (CLOB is converted to string)
 *   - BIO             : string|null — the user’s bio (CLOB is converted to string if present)
 * @throws Exception If the SQL execution fails (based on executePlainSQL's internal error handling).
 */
function getReviewsByUsers($user_id)
{
    global $db_conn;
    $cmdStr = "SELECT *
                FROM Review
                JOIN Users ON Users.user_id = Review.reviewee_id
                WHERE reviewee_id = '" . $user_id . "'";
    $result = executePlainSQL($cmdStr);
    $resultArray = [];
    while ($row = oci_fetch_assoc($result)) {
        $row['REVIEW_COMMENT'] = is_object($row['REVIEW_COMMENT']) ? $row['REVIEW_COMMENT']->load() : $row['REVIEW_COMMENT'];
        $row['BIO'] = is_object($row['BIO']) ? $row['BIO']->load() : $row['BIO'];
        $resultArray[] = $row;
    }
    return $resultArray;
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
            <?php
            
            echo '<div class="col-md-3">
                <label class="form-label">Native Language</label>
                <select class="form-select" name="native_language">
                <option selected disabled>Select...</option>';
                $languages = loadColumnDistinctTuples('POST', 'TEACHING_LANGUAGE');
                foreach ($languages as $lang) {
                    echo '<option value="' . htmlspecialchars($lang) . '">' . htmlspecialchars($lang) . '</option>';
                }
                echo '</select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Target Language</label>
                <select class="form-select" name="target_language">
                <option selected disabled>Select...</option>';
                $languages = loadColumnDistinctTuples('POST', 'LEARNING_LANGUAGE');
                foreach ($languages as $lang) {
                    echo '<option value="' . htmlspecialchars($lang) . '">' . htmlspecialchars($lang) . '</option>';
                }
                echo '</select>
            </div>
            ';
            ?>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary w-100">Search Partner</button>
            </div>
        </form>
    </div>

    <!-- Matching Results Placeholder -->
    <div class="container mb-5">
        <h4 class="mb-3">Matching Partners</h4>
        <?php
        $posts = searchPostbyLanguage("English", "Spanish");
        echo '<ul class="list-group">';
        foreach ($posts as $post) {
            echo '<li class="list-group-item">
                    <div class="row align-items-center g-0">
                        <div class="col-md-2 text-start d-flex flex-column align-items-start">
                            <img src="https://www.gravatar.com/avatar/?d=mp&s=100" class="rounded-circle mb-2" alt="default avatar" style="width: 80px; height: 80px;">
                            <a href="#" class="btn btn-sm btn-outline-primary mb-2 w-75">Send Request</a>
                            <a href="#" class="btn btn-sm btn-outline-secondary w-75">View Reviews</a>
                        </div>

                        <div class="col-md-3">
                            <div><strong>Name:</strong> ' . htmlspecialchars($post['NAME']) . '</div>
                            <div><strong>Age:</strong> ' . htmlspecialchars($post['AGE']) . ' &nbsp;&nbsp; <strong>Gender:</strong> ' . htmlspecialchars($post['GENDER']) . '</div>
                            <div class="mb-2"><strong>From:</strong> ' . htmlspecialchars($post['CITY']) . ', ' . htmlspecialchars($post['COUNTRY']) . '</div>
                            <div class="mb-2"><strong>Availability:</strong> ' . htmlspecialchars($post['AVAILABILITY']) . '</div>
                        </div>

                        <div class="col-md-7">
                            <div><strong>Content:</strong> ' . htmlspecialchars($post['CONTENT']) . '</div>
                            <hr>
                            <div><strong>Biography:</strong></div>
                            <p>' . nl2br(htmlspecialchars($post['BIO'])) . '</p>
                        </div>
                    </div>
                </li>';
        }
        echo '</ul>';
        ?>
    </div>



        
    <!-- Matching Results Placeholder -->
    <div class="container mb-5">
        <h4 class="mb-3"> </h4>
        <?php
        /*
        $reviews = getReviewsByUsers("U001");
        echo '<ul class="list-group">';
        foreach ($reviews as $review) {
            echo '<li class="list-group-item">
                    <div class="row">
                        <div class="col-md-9">
                            <strong>Reviewee ID:</strong> ' . $review['REVIEWEE_ID'] . '<br>
                            <strong>Rating:</strong> ' . $review['RATING'] . '<br>
                            <strong>Comment:</strong> ' . $review['REVIEW_COMMENT'] . '<br>
                            <strong>Reviewed At:</strong> ' . $review['REVIEWED_AT'] . '<br>
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="#" class="btn btn-sm btn-outline-primary mb-2 w-100">Send Request</a>
                            <a href="#" class="btn btn-sm btn-outline-secondary w-100">View Reviews</a>
                        </div>
                    </div>
                  </li>';
        }
        echo '</ul>';
        */
        ?>
    </div>

</body>
</html>
