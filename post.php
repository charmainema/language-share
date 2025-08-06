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
include('includes/alerts.php');
connectToDB();


$languages = ['English', 'French', 'Spanish', 'Chinese', 'Japanese'];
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
    <?php
    if (empty($logged_in_user_id)) 
        renderFailRedirectAlert('Please login to make a post!', 'login.php', 3);
    
    ?>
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

        <!-- Tab content -->
        <form id="postForm" action="" method="POST" class="needs-validation" novalidate>
            <div class="row g-3">

                <!-- Teaching Language -->
                <div class="col-md-6">
                <label for="teachingLanguage" class="form-label">
                    Teaching Language
                    <small class="text-muted d-block">The language you can help others with.</small>
                </label>
                <select onchange="restrictPracticeLanguage(this)" class="form-select" id="teachingLanguage" name="teaching_language" required>
                    <option value="" selected disabled>Choose one</option>
                    <?php foreach ($languages as $lang): ?>
					  <option value="<?= htmlspecialchars($lang) ?>"><?= htmlspecialchars($lang) ?></option>
					<?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Please select a teaching language.</div>
                </div>

                <!-- Learning Language -->
                <div class="col-md-6">
                <label for="learningLanguage" class="form-label">
                    Learning Language
                    <small class="text-muted d-block">The language you want to learn.</small>
                </label>
                <select class="form-select" id="learningLanguage" name="learning_language" required>
                    <option value="" selected disabled>Choose one</option>
                    <?php foreach ($languages as $lang): ?>
					  <option id="<?= htmlspecialchars($lang) ?>" value="<?= htmlspecialchars($lang) ?>"><?= htmlspecialchars($lang) ?></option>
					<?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Please select a learning language.</div>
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
                        restorePreviousLanguage(previousSelectedLanguage, "learningLanguage");

                        selectedLanguage = element.value;
                        toRemove = document.getElementById(selectedLanguage);
                        if (toRemove) {
                            toRemove.remove();
                            previousSelectedLanguage = selectedLanguage;
                        }
                    }
                </script>

                <!-- Availability -->
                <div class="col-12">
                <label for="availability" class="form-label">
                    Availability
                    <small class="text-muted d-block">E.g., Weekdays after 6pm, weekends anytime</small>
                </label>
                <textarea class="form-control" id="availability" name="availability" rows="2" required></textarea>
                <div class="invalid-feedback">Please describe your availability.</div>
                </div>

                <!-- Post Content -->
                <div class="col-12">
                    <label for="content" class="form-label">
                        Post Content
                        <small class="text-muted d-block">Introduce yourself, your goals, etc.</small>
                    </label>
                    <textarea class="form-control" id="content" name="content" rows="4" required></textarea>
                <div class="invalid-feedback">Post content is required.</div>
                </div>

                <!-- Submit Button -->
                <div class="col-12 text-end mt-3">
                    <button type="submit" class="btn btn-primary" name="submit_post">Post</button>
                    <input type="hidden" id="submitRequest" name="submitRequest" value="1">
                </div>
            </div>
        </form>
        <hr />
        <form method="POST" action="">
            <!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
            <input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
            <p><input type="submit" value="Reset" name="reset"></p>
        </form>
        <form method="GET" action="">
            <input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
            <input type="submit" name="displayTuples"></p>
        </form>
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
        global $logged_in_user_id, $success;
        $success = true;
        $teaching_lang = $_POST['teaching_language'] ?? '';
        $learning_lang = $_POST['learning_language'] ?? '';
        $availability = $_POST['availability'] ?? '';
        $post_content = $_POST['content'] ?? '';
        insertPost($logged_in_user_id, $availability, $learning_lang, $teaching_lang, $post_content);
        if ($success) renderAutoDismissAlert('postInsertAlert-success', 'success', 'Post inserted successfully!');
        else renderAutoDismissAlert('postInsertAlert-fail ', 'danger', 'Failed to insert post!');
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
