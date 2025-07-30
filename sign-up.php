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

// Set some parameters

// Database access configuration
$config["dbuser"] = "ora_gj4xup6";			// change "cwl" to your own CWL
$config["dbpassword"] = "a33850538";	// change to 'a' + your student number
$config["dbserver"] = "dbhost.students.cs.ubc.ca:1522/stu";
$db_conn = NULL;	// login credentials are used in connectToDB()

$success = true;	// keep track of errors so page redirects only if there are no errors

$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

// The next tag tells the web server to stop parsing the text as PHP. Use the
// pair of tags wherever the content switches to PHP
?>

<html>

<head>
	<title>Language Exchange</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
	<?php include 'header.php'; ?>

	<div class="container col-xl-10 col-xxl-8 px-4 py-5"> 
		<div class="row align-items-center g-lg-5 py-5"> 
			<div class="col-lg-7 text-center text-lg-start"> 
				<h1 class="display-4 fw-bold lh-1 text-body-emphasis mb-3">Vertically centered hero sign-up form</h1> 
				<p class="col-lg-10 fs-4">Below is an example form built entirely with Bootstrap’s form controls. Each required form group has a validation state that can be triggered by attempting to submit the form without completing it.</p> 
			</div> 
			<div class="col-md-10 mx-auto col-lg-5"> 
				<form action="sign-up.php" method="POST" class="p-4 p-md-5 border rounded-3 bg-body-tertiary"> 
					<div class="form-floating mb-3"> 
						<input type="text" class="form-control" id="user_id" name="user_id" placeholder="U001" required> 
						<label for="user_id">User ID</label> 
					</div> 
					<div class="form-floating mb-3"> 
						<input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required> 
						<label for="email">Email Address</label> 
					</div> 
					<div class="checkbox mb-3"> 
						<label> 
							<input type="checkbox" value="remember-me"> Remember me
						</label>
					</div> 
					<button type="submit" name="insertSubmit" value="true" class="w-100 btn btn-lg btn-primary">Sign up</button> 
					<hr class="my-4"> 
					<small class="text-body-secondary">By clicking Sign up, you agree to the terms of use.</small>
				</form> 
			</div> 
		</div> 
	</div>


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


	<?php
	// The following code will be parsed as PHP

	function debugAlertMessage($message)
	{
		global $show_debug_alert_messages;
		if ($show_debug_alert_messages) {
			echo "<script type='text/javascript'>alert('" . $message . "');</script>";
		}
	}

	function executePlainSQL($cmdstr)
	{ //takes a plain (no bound variables) SQL command and executes it
		//echo "<br>running ".$cmdstr."<br>";
		global $db_conn, $success;
		$statement = oci_parse($db_conn, $cmdstr);
		//There are a set of comments at the end of the file that describe some of the OCI specific functions and how they work

		if (!$statement) {
			echo "<br>Cannot parse the following command: " . $cmdstr . "<br>";
			$e = OCI_Error($db_conn); // For oci_parse errors pass the connection handle
			echo htmlentities($e['message']);
			$success = False;
		}

		$r = oci_execute($statement, OCI_DEFAULT);
		if (!$r) {
			echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
			$e = oci_error($statement); // For oci_execute errors pass the statementhandle
			echo htmlentities($e['message']);
			$success = False;
		}

		return $statement;
	}

	function executeBoundSQL($cmdstr, $list)
	{
		/* Sometimes the same statement will be executed several times with different values for the variables involved in the query.
		In this case you don't need to create the statement several times. Bound variables cause a statement to only be
		parsed once and you can reuse the statement. This is also very useful in protecting against SQL injection.
		See the sample code below for how this function is used */

		global $db_conn, $success;
		$statement = oci_parse($db_conn, $cmdstr);

		if (!$statement) {
			echo "<br>Cannot parse the following command: " . $cmdstr . "<br>";
			$e = OCI_Error($db_conn);
			echo htmlentities($e['message']);
			$success = False;
		}

		foreach ($list as $tuple) {
			foreach ($tuple as $bind => $val) {
				//echo $val;
				//echo "<br>".$bind."<br>";
				oci_bind_by_name($statement, $bind, $val);
				unset($val); //make sure you do not remove this. Otherwise $val will remain in an array object wrapper which will not be recognized by Oracle as a proper datatype
			}

			$r = oci_execute($statement, OCI_DEFAULT);
			if (!$r) {
				echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
				$e = OCI_Error($statement); // For oci_execute errors, pass the statementhandle
				echo htmlentities($e['message']);
				echo "<br>";
				$success = False;
			}
		}
	}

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

	function connectToDB()
	{
		global $db_conn;
		global $config;

		// Your username is ora_(CWL_ID) and the password is a(student number). For example,
		// ora_platypus is the username and a12345678 is the password.
		// $db_conn = oci_connect("ora_cwl", "a12345678", "dbhost.students.cs.ubc.ca:1522/stu");
		$db_conn = oci_connect("ora_gj4xup6", "a33850538", "dbhost.students.cs.ubc.ca:1522/stu");

		if ($db_conn) {
			debugAlertMessage("Database is Connected");
			return true;
		} else {
			debugAlertMessage("Cannot connect to Database");
			$e = OCI_Error(); // For oci_connect errors pass no handle
			echo htmlentities($e['message']);
			return false;
		}
	}

	function disconnectFromDB()
	{
		global $db_conn;

		debugAlertMessage("Disconnect from Database");
		oci_close($db_conn);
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
		insertSampleUserData();
		oci_commit($db_conn);
	}

	function insertSampleUserData()
	{
		global $db_conn;
		executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
			('u001', 'Alice', 'alice@example.com', 'Canada', 'Vancouver', 25, 'F', 'Bio of Alice')");
		executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
			('u002', 'Bob', 'bob@example.com', 'Canada', 'Burnaby', 30, 'M', 'Bio of Bob')");
		executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
			('u003', 'Charlie', 'charlie@example.com', 'Canada', 'Richmond', 28, 'M', 'Bio of Charlie')");
		oci_commit($db_conn);
	}

	function checkUserIDOrEmailExists()
	{
		global $db_conn;
		$user_id = $_POST['user_id'];
    	$email = $_POST['email'];

		$checkUser = executePlainSQL("SELECT COUNT(*) FROM Users WHERE user_id = '" . $user_id . "'");
		$rowUser = oci_fetch_row($checkUser);
		if ($rowUser[0] > 0) {
			echo "<script>alert('User ID already exists. Please choose another.');</script>";
			return true;
		}
		
		$checkEmail = executePlainSQL("SELECT COUNT(*) FROM Users WHERE email = '" . $email . "'");
		$rowEmail = oci_fetch_row($checkEmail);
		if ($rowEmail[0] > 0) {
			echo "<script>alert('Email already exists. Please choose another.');</script>";
			return true;
		}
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

		if (checkUserIDOrEmailExists()) {

		}
		else {
			executeBoundSQL("insert into Users (user_id, email) values (:bind1, :bind2)", $alltuples);
		}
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
