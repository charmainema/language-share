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
connectToDB();

// Post(post_id: varchar(10), user_id: varchar(10), learning_language: varchar(40),
// teaching_language: varchar(40), availability: clob, content: clob,
// created_at: date, accepted_at: date, status: varchar(9))

// TODO: HTML and DB handling








?>

