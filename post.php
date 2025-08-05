<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

include('includes/db-connection.php');
include('handlers/reset-tables.php');
include('handlers/create-tuples.php');
include('handlers/print-tuples.php');
include('handlers/queries.php');
connectToDB();


// Post(post_id: varchar(10), user_id: varchar(10), learning_language: varchar(40),
// teaching_language: varchar(40), availability: clob, content: clob,
// created_at: date, accepted_at: date, status: varchar(9))

// TODO: HTML and DB handling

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

        <!-- Tab content -->
        <form id="postForm" action="submit_post.php" method="POST" class="needs-validation" novalidate>
            <div class="row g-3">

                <!-- Teaching Language -->
                <div class="col-md-6">
                <label for="teachingLanguage" class="form-label">
                    Teaching Language
                    <small class="text-muted d-block">The language you can help others with.</small>
                </label>
                <select class="form-select" id="teachingLanguage" name="teaching_language" required>
                    <option value="" selected disabled>Choose one</option>
                    <option value="English">English</option>
                    <option value="Mandarin">Mandarin</option>
                    <option value="Japanese">Japanese</option>
                    <option value="Korean">Korean</option>
                    <option value="Spanish">Spanish</option>
                    <option value="French">French</option>
                    <option value="German">German</option>
                    <option value="Cantonese">Cantonese</option>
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
                    <option value="English">English</option>
                    <option value="Mandarin">Mandarin</option>
                    <option value="Japanese">Japanese</option>
                    <option value="Korean">Korean</option>
                    <option value="Spanish">Spanish</option>
                    <option value="French">French</option>
                    <option value="German">German</option>
                    <option value="Cantonese">Cantonese</option>
                </select>
                <div class="invalid-feedback">Please select a learning language.</div>
                </div>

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
                    <button type="submit" class="btn btn-primary">Post</button>
                </div>
            </div>
            </form>






    </div>

</body>

</html>
