<!-- Test Oracle file for UBC CPSC304
  Created by Jiemin Zhang
  Modified by Simona Radu
  Modified by Jessica Wong (2018-06-22)
  Modified by Jason Hall (23-09-20)
  This file shows the very basics of how to execute PHP commands on Oracle.
  Specifically, it will drop a table, create a table, insert values update
  values, and then query for values
  IF YOU HAVE A TABLE CALLED "demoTable" IT WILL BE DESTROYED

  The script assumes you already have a server set up All OCI commands are
  commands to the Oracle libraries. To get the file to work, you must place it
  somewhere where your Apache server can run it, and you must rename it to have
  a ".php" extension. You must also change the username and password on the
  oci_connect below to be your ORACLE username and password
-->

<?php
// The preceding tag tells the web server to parse the following text as PHP
// rather than HTML (the default)

// The following 3 lines allow PHP errors to be displayed along with the page
// content. Delete or comment out this block when it's no longer needed.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// The next tag tells the web server to stop parsing the text as PHP. Use the
// pair of tags wherever the content switches to PHP
?>

<html lang="en" data-bs-theme="dark">

<head>
	<title>CPSC 304 PHP/Oracle Demonstration</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-body-tertiary py-4">
	<?php include 'header.php'; ?>

    <main class="d-flex flex-column justify-content-center align-items-center" style="min-height: 60vh;">
        <section class="form-signin w-100 m-auto" style="max-width: 420px;">
            <form action="login-in.php" method="POST"> 
                <img class="mb-4" src="/docs/5.3/assets/brand/bootstrap-logo.svg" alt="" width="72" height="57"> 
                <h1 class="h3 mb-3 fw-normal">Please sign in</h1> 
                <div class="form-floating"> 
                    <input type="text" class="form-control" id="user_id" name="user_id" placeholder="U001"> 
                    <label for="user_id">User ID</label> 
                </div> 
                <div class="form-floating"> 
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com"> 
                    <label for="email">Email Address</label> 
                </div> 
                <div class="form-check text-start my-3"> 
                    <input class="form-check-input" type="checkbox" value="remember-me" id="checkDefault"> 
                    <label class="form-check-label" for="checkDefault">Remember me</label> 
                </div> 
                <button type="submit" name="insertSubmit" value="true" class="btn btn-primary w-100 py-2">Sign in</button> 
                <p class="mt-5 mb-3 text-body-secondary">© 2017–2025</p> 
            </form>
        </section>

        <section class="form-signin w-100 m-auto" style="max-width: 420px;">
            <h2>Reset</h2>
            <p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>

            <form method="POST" action="sign-up.php">
                <!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
                <input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
                <p><input type="submit" value="Reset" name="reset"></p>
            </form>

            <hr />

            <h2>Count the Tuples in Users</h2>
            <form method="GET" action="sign-up.php">
                <input type="hidden" id="countTupleRequest" name="countTupleRequest">
                <input type="submit" name="countTuples"></p>
            </form>

            <hr />

            <h2>Display Tuples in Users</h2>
            <form method="GET" action="sign-up.php">
                <input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
                <input type="submit" name="displayTuples"></p>
            </form>
        </section>
    </main>

	<?php
	// The following code will be parsed as PHP
	include('db-connection.php');
	connectToDB();

	function printResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table demoTable:<br>";
		echo "<table>";
		echo "<tr><th>ID</th><th>Name</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["USER_ID"] . "</td><td>" . $row["EMAIL"] . "</td></tr>"; //or just use "echo $row[0]"
		}

		echo "</table>";
	}

	function handleResetRequest()
	{
		global $db_conn;
		// Drop old table
		$checkResult = executePlainSQL("SELECT table_name FROM user_tables WHERE table_name = 'USERS'");
		$tableExists = false;
		while (($row = oci_fetch_row($checkResult)) != false) {
			if ($row[0] == 'USERS') {
				$tableExists = true;
				break;
			}
		}
		if ($tableExists) {
			executePlainSQL("DROP TABLE Users");
			echo "<br>Dropped existing Users table<br>";
		}

		// Create new table
		echo "<br> creating new table <br>";
		executePlainSQL("CREATE TABLE Users (user_id varchar (10) PRIMARY KEY,
											name varchar (40) NULL,
											email varchar (40) NULL,
											country varchar (40) NULL,
											city varchar (40) NULL,
											age int NULL,
											gender char (1) NULL,
											bio clob NULL 
											)");
		executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
                ('u001', 'Alice', 'alice@example.com', 'Canada', 'Vancouver', 25, 'F', 'Bio of Alice')");
		executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
                ('u002', 'Bob', 'bob@example.com', 'Canada', 'Burnaby', 30, 'M', 'Bio of Bob')");
		executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
                ('u003', 'Charlie', 'charlie@example.com', 'Canada', 'Richmond', 28, 'M', 'Bio of Charlie')");

		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['user_id'],
			":bind2" => $_POST['email']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("insert into Users (user_id, email) values (:bind1, :bind2)", $alltuples);
		oci_commit($db_conn);
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM Users");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in users: " . $row[0] . "<br>";
		}
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM Users");
		printResult($result);
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST)) {
				handleResetRequest();
			} else if (array_key_exists('insertSubmit', $_POST)) {
				handleInsertRequest();
			}

			disconnectFromDB();
		}
	}

	// HANDLE ALL GET ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('countTuples', $_GET)) {
				handleCountRequest();
			} elseif (array_key_exists('displayTuples', $_GET)) {
				handleDisplayRequest();
			}

			disconnectFromDB();
		}
	}

	if (isset($_POST['reset']) || isset($_POST['updateSubmit']) || isset($_POST['insertSubmit'])) {
		handlePOSTRequest();
	} else if (isset($_GET['countTupleRequest']) || isset($_GET['displayTuplesRequest'])) {
		handleGETRequest();
	}

	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
