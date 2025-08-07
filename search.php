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
    $result = executePlainSQL(getReviewQueryByReviewee($user_id));
    $resultArray = [];
    while ($row = oci_fetch_assoc($result)) {
        $row['REVIEW_COMMENT'] = is_object($row['REVIEW_COMMENT']) ? $row['REVIEW_COMMENT']->load() : $row['REVIEW_COMMENT'];
        $row['BIO'] = is_object($row['BIO']) ? $row['BIO']->load() : $row['BIO'];
        $resultArray[] = $row;
    }
    return $resultArray;
}

?>

<!--
This page uses Bootstrap’s grid system with containers, rows, and columns to create a responsive layout.
It utilizes Bootstrap’s button styling for the search and action buttons.
https://www.w3schools.com/bootstrap5/index.php
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Language Exchange</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/nouislider@15.7.1/dist/nouislider.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/nouislider@15.7.1/dist/nouislider.min.js"></script>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <!-- Search Form -->
    <div class="container my-4">
        <form method="GET" action="">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Native Language</label>
                    <select onchange="restrictPracticeLanguage(this)" class="form-select" name="native_language">
                        <option selected disabled>Select...</option>
                        <?php
                        $languages = loadColumnDistinctTuples('POST', 'TEACHING_LANGUAGE');
                        foreach ($languages as $lang) {
                            echo '<option value="' . htmlspecialchars($lang) . '">' . htmlspecialchars($lang) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Target Language</label>
                    <select id="target_language" class="form-select" name="target_language">
                        <option selected disabled>Select...</option>
                        <?php
                        $languages = loadColumnDistinctTuples('POST', 'LEARNING_LANGUAGE');
                        foreach ($languages as $lang) {
                            echo '<option id="' . htmlspecialchars($lang) . '" value="' . htmlspecialchars($lang) . '">' . htmlspecialchars($lang) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <script>
                    var previousSelectedLanguage = "";

                    // append dropdown option with language to element with id 'location' if it is not an empty string
                    function restorePreviousLanguage(language, location) {
                        if (language) {
                            option = document.createElement("option");
                            option.setAttribute("id", language);
                            option.setAttribute("value", language);
                            option.innerHTML = language;

                            parentElem = document.getElementById(location);
                            parentElem.appendChild(option);
                        }
                    }

                    // if user selects a language in native language dropdown box, 
                    // remove that language from the practice language box if it exists
                    // restore previous selected language
                    function restrictPracticeLanguage(element) {
                        restorePreviousLanguage(previousSelectedLanguage, "target_language");

                        selectedLanguage = element.value;
                        toRemove = document.getElementById(selectedLanguage);
                        if (toRemove) {
                            toRemove.remove();
                            previousSelectedLanguage = selectedLanguage;
                        }
                    }
                </script>

                <div class="col-md-3 align-self-end">
                    <button type="submit" class="btn btn-primary w-100" name="search_post">Search Partner</button>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-3">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="gender">
                        <option value="" selected>Any</option>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>

                <!--
                The age range slider component is adopted from noUiSlider JavaScript library
                Official website: https://refreshless.com/nouislider/
                -->
                <div class="col-md-6">
                    <label for="age-range-slider" class="form-label">Age Range</label>
                    <div id="age-range-slider"></div>
                    <div class="mt-2">
                        <span id="age-min">18</span> - <span id="age-max">35</span>
                    </div>
                    <input type="hidden" name="min_age" id="min_age" value="">
                    <input type="hidden" name="max_age" id="max_age" value="">
                </div>

                <div class="col-md-3">
                    <label for="top-n" class="form-label">Top N Users</label>
                    <input type="number" min="1" class="form-control" name="top_n" id="top-n" placeholder="e.g. 10">
                </div>

            </div>

            <script>
            const ageSlider = document.getElementById('age-range-slider');
            noUiSlider.create(ageSlider, {
                start: [18, 35],
                connect: true,
                range: {
                'min': 1,
                'max': 100
                },
                step: 1,
                tooltips: false,
                format: {
                to: value => Math.round(value),
                from: value => Number(value)
                }
            });

            const minAgeSpan = document.getElementById('age-min');
            const maxAgeSpan = document.getElementById('age-max');
            const minAgeInput = document.getElementById('min_age');
            const maxAgeInput = document.getElementById('max_age');

            ageSlider.noUiSlider.on('update', (values, handle) => {
                const minAge = Math.round(values[0]);
                const maxAge = Math.round(values[1]);
                const defaultMin = 18;
                const defaultMax = 35;
                minAgeSpan.textContent = minAge;
                maxAgeSpan.textContent = maxAge;
                if (minAge !== defaultMin || maxAge !== defaultMax) {
                    minAgeInput.value = minAge;
                    maxAgeInput.value = maxAge;
                } else {
                    minAgeInput.value = '';
                    maxAgeInput.value = '';
                }
            });
            </script>

        </form>
    </div>

    <hr />

    <!-- Matching Results Placeholder -->
    <div class="container mb-5">
        <h4 class="mb-3">Matching Partners</h4>
        <?php
        $posts = [];
        if (isset($_GET['search_post'])) {
            $posts = handlePostSelection();
        }
        echo '<ul class="list-group">';
        foreach ($posts as $post) {
            echo '<li class="list-group-item">
                    <div class="row align-items-center g-0">
                        <div class="col-md-2 text-start d-flex flex-column align-items-start">
                            <img src="https://www.gravatar.com/avatar/?d=mp&s=100" class="rounded-circle mb-2" alt="default avatar" style="width: 80px; height: 80px;">
                            <a href="#" 
                                class="btn btn-sm btn-outline-primary mb-2 w-75 send-request-btn"
                                data-user-id="' . htmlspecialchars($post['USER_ID']) . '"
                                data-username="' . htmlspecialchars($post['NAME']) . '"
                                data-post-id="' . htmlspecialchars($post['POST_ID']) . '">
                                Send Request
                            </a>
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
    <?php

    function searchPostsWithFilters($native, $target, $gender, $minAge, $maxAge, $topN) {
        global $db_conn;
        $cmdStr = getPostsQueryByLanguages($native, $target);

        if ($gender !== '')
            $cmdStr .= " AND U.gender = '" . addslashes($gender) . "'";
        
        if (is_numeric($minAge) && is_numeric($maxAge)) {
            $defaultMin = 18;
            $defaultMax = 35;
            if ($minAge != $defaultMin || $maxAge != $defaultMax) 
                $cmdStr .= " AND U.age BETWEEN " . intval($minAge) . " AND " . intval($maxAge);
        }

        if (is_numeric($topN) && intval($topN) > 0)
            $cmdStr .= " FETCH FIRST " . intval($topN) . " ROWS ONLY";

        $statement = executePlainSQL($cmdStr);
        oci_execute($statement);

        $resultArray = [];
        while ($row = oci_fetch_assoc($statement)) {
            $row['CONTENT'] = is_object($row['CONTENT']) ? $row['CONTENT']->load() : $row['CONTENT'];
            $row['AVAILABILITY'] = is_object($row['AVAILABILITY']) ? $row['AVAILABILITY']->load() : $row['AVAILABILITY'];
            $row['BIO'] = is_object($row['BIO']) ? $row['BIO']->load() : $row['BIO'];
            $resultArray[] = $row;
        }
        return $resultArray;
    }

    function handlePostSelection()
    {
        $native = $_GET['native_language'] ?? '';
        $target = $_GET['target_language'] ?? '';
        $gender = $_GET['gender'] ?? '';
        $minAge = $_GET['min_age'] ?? '';
        $maxAge = $_GET['max_age'] ?? '';
        $topN = $_GET['top_n'] ?? '';

        if ($native && $target) {
            return searchPostsWithFilters($native, $target, $gender, $minAge, $maxAge, $topN);
        } else {
            return [];
        }
    } 

    function handleReqeustCreation()
    {
        global $db_conn, $success, $logged_in_user_id;
        if (empty($logged_in_user_id)) {
            renderFailRedirectAlert('Please login to make a request!', '', 3);
            return;
        }
        
        $post_id = $_POST['post_id'] ?? '';
        $content = $_POST['content'] ?? '';
        $availability = $_POST['availability'] ?? '';
        $success = true;
        executePlainSQL(getRequestInsertionQuery($logged_in_user_id, $post_id, $availability, $content));
        oci_commit($db_conn);
        if ($success) renderAutoDismissAlert('requestInsertAlert', 'success', 'Request inserted successfully!');
        else renderAutoDismissAlert('requestInsertAlert', 'danger', 'Failed to insert reqeust!');
    }   

    function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST))
				handleResetRequest();
            else if (array_key_exists('submit_request', $_POST))
				handleReqeustCreation();
			disconnectFromDB();
		}
	}


    if (isset($_POST['reset']) || isset($_POST['submit_request']))
        handlePOSTRequest();
    else if (isset($_GET['search_post']))
        handlePostSelection();

    ?>

    <!-- Send Request Modal -->
    <div class="modal fade" id="sendRequestModal" tabindex="-1" aria-labelledby="sendRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="requestForm" class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="sendRequestModalLabel">Send Request</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div id="modal-request-info"></div>
            <input type="hidden" name="target_user_id" id="hiddenTargetUserId" value="">
            <input type="hidden" name="post_id" id="hiddenPostId" value="">
            <div class="mb-3">
            <label for="messageContent" class="form-label">Message</label>
            <textarea class="form-control" id="messageContent" rows="3" name="content" required></textarea>
            </div>
            <div class="mb-3">
            <label for="availabilityInput" class="form-label">Availability</label>
            <input type="text" class="form-control" id="availabilityInput" name="availability" placeholder="e.g. Weeknights after 6pm" required>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <!-- 同步送出表單 -->
            <button type="submit" class="btn btn-primary" name="submit_request">Create Request</button>
        </div>
        </form>
    </div>
    </div>

    <script>
    document.querySelectorAll('.send-request-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
        e.preventDefault();
        const userId = this.getAttribute('data-user-id');
        const postId = this.getAttribute('data-post-id');
        const username = this.getAttribute('data-username');

        document.getElementById('hiddenTargetUserId').value = userId;
        document.getElementById('hiddenPostId').value = postId;
        document.getElementById('modal-request-info').innerHTML =
            `<p>Send request to <strong>${username}</strong>:</p>`;

        document.getElementById('messageContent').value = '';
        document.getElementById('availabilityInput').value = '';

        new bootstrap.Modal(document.getElementById('sendRequestModal')).show();
        });
    });
    </script>


</body>

</html>
