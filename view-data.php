<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
$logged_in_user_id = $_SESSION['logged_in_user_id'] ?? '';

include('includes/db-connection.php');
include('handlers/reset-tables.php');
include('handlers/create-tuples.php');
include('handlers/print-tuples.php');
include('handlers/queries.php');

$db_conn = NULL;
$selectedColumns = [];
$userData = [];

function getUserDataByColumns($columns)
{
    global $db_conn;
    if (empty($columns)) return [];
    $query = "SELECT " . implode(", ", $columns) . " FROM Users";
    $result = executePlainSQL($query);
    $data = [];
    while (($row = OCI_Fetch_Array($result, OCI_ASSOC)) !== false) {
        $row = is_object($row) ? $row->load() : $row;
        $data[] = $row;
    }
    return $data;
}

function renderUserTable($rows, $columns)
{
    if (empty($columns)) return;
    ?>
    <div class="container mt-4">
        <h3 class="mb-4">Selected User Columns</h3>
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

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user'])) {
    connectToDB();
    $selectedColumns = $_POST['userColumns'] ?? [];
    $userData = getUserDataByColumns($selectedColumns);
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
    <h2>Display Select Columns in Tables</h2>

    <h3>User Table</h3>
    <form method="POST" action="view-data.php">
        <label for="user">Choose columns:</label>
        <select name="userColumns[]" id="user" multiple class="form-select mb-3">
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
    <br>

    <?php

    function displayColumns($table, $columns)
    {
        global $db_conn;
        $query = "SELECT " . implode(", ", $columns) . " FROM " . $table;
        $result = executePlainSQL($query);
        echo "<table class='table'>";
        echo "<thead><tr>";
        foreach ($columns as $column) {
            echo "<th>" . htmlspecialchars($column) . "</th>";
        }
        echo "</tr></thead><tbody>";
        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
            echo "<tr>";
            foreach ($columns as $column) {
                echo "<td>" . htmlspecialchars($row[$column]) . "</td>";
            }
            echo "</tr>";
        }
        echo "</tbody></table>";
    }

	function handleDisplayRequest()
	{
        displayColumns("Users", $_POST['userColumns']);
        // displayColumns("UserTimeZone", $_POST['UTZ[]']);
        // displayColumns("PracticeMode", $_POST['PM[]']);
        // displayColumns("Post", $_POST['post[]']);
        // displayColumns("Request", $_POST['request[]']);
        // displayColumns("ExchangePair", $_POST['EP[]']);
        // displayColumns("UserPair", $_POST['UP[]']);
        // displayColumns("Review", $_POST['review[]']);
        // displayColumns("TextSession", $_POST['TS[]']);
        // displayColumns("OnlineSession", $_POST['OS[]']);
        // displayColumns("InPersonSession", $_POST['IPS[]']);
	}

    // HANDLE ALL POST ROUTES
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('userColumns', $_POST))
				// handleDisplayRequest();
			disconnectFromDB();
		}
	}

    // HANDLE ALL GET ROUTES
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('displayTuples', $_GET))
				handleDisplayRequest();
			disconnectFromDB();
		}
	}

   if (isset($_POST['user']))
		handlePOSTRequest();
	else if (isset($_GET['displayTuplesRequest']))
		handleGETRequest();

    ?>
</html>
