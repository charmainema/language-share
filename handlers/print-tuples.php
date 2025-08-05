<?php
include_once(__DIR__ . '/../includes/db-connection.php');
connectToDB();

function printUsers()
{ //prints results from a select statement
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM Users");
	echo "<br>Retrieved data from table Users:<br>";
	echo "<table>";
	echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Country</th><th>City</th><th>Age</th><th>Gender</th><th>Bio</th></tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>";
		foreach ($row as $value) {
			if (is_object($value)) 
				$value = $value->load();
			echo "<td>" . htmlspecialchars($value) . "</td>";
		}
		echo "</tr>";
	}
	echo "</table>";
}

function printUserTimeZone()
{
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM UserTimeZone");
	echo "<br>Retrieved data from table UserTimeZone:<br>";
	echo "<table>";
	echo "<tr><th>Country</th><th>City</th><th>TimeZone</th></tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>";
		foreach ($row as $value) {
			if (is_object($value)) 
				$value = $value->load();
			echo "<td>" . htmlspecialchars($value) . "</td>";
		}
		echo "</tr>";
	}
	echo "</table>";
}

function printPracticeMode()
{
	global $db_conn;
	$table = 'PracticeMode';
	$result = executePlainSQL("SELECT * FROM $table");
	echo "<br>Retrieved data from table $table:<br>";
	echo "<table>";
	echo "<tr><th>Mode_Name</th><th>Mode_Description</th></tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>";
		foreach ($row as $value) {
			if (is_object($value)) 
				$value = $value->load();
			echo "<td>" . htmlspecialchars($value) . "</td>";
		}
		echo "</tr>";
	}
	echo "</table>";
}

function printPreferredPracticeMode()
{
	global $db_conn;
	$table = 'PreferredPracticeMode';
	$result = executePlainSQL("SELECT * FROM $table");
	echo "<br>Retrieved data from table $table:<br>";
	echo "<table>";
	echo "<tr><th>User_id</th><th>Mode_Name</th></tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>";
		foreach ($row as $value) {
			if (is_object($value)) 
				$value = $value->load();
			echo "<td>" . htmlspecialchars($value) . "</td>";
		}
		echo "</tr>";
	}
	echo "</table>";
}

function printRequest()
{
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM Request");
	echo "<br>Retrieved data from table Request:<br>";
	echo "<table border='1'>";
	echo "<tr>
			<th>Request ID</th>
			<th>User ID</th>
			<th>Post ID</th>
			<th>Content</th>
			<th>Availability</th>
			<th>Status</th>
			<th>Requested At</th>
		</tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>";
		echo "<td>" . htmlspecialchars($row["REQUEST_ID"]) . "</td>";
		echo "<td>" . htmlspecialchars($row["USER_ID"]) . "</td>";
		echo "<td>" . htmlspecialchars($row["POST_ID"]) . "</td>";
		$content = is_object($row["CONTENT"]) ? $row["CONTENT"]->load() : $row["CONTENT"];
		$availability = is_object($row["AVAILABILITY"]) ? $row["AVAILABILITY"]->load() : $row["AVAILABILITY"];
		echo "<td>" . htmlspecialchars($content) . "</td>";
		echo "<td>" . htmlspecialchars($availability) . "</td>";
		echo "<td>" . htmlspecialchars($row["STATUS"]) . "</td>";
		echo "<td>" . htmlspecialchars($row["REQUESTED_AT"]) . "</td>";
		echo "</tr>";
	}
	echo "</table>";
}

function printPost()
{
    global $db_conn;
    $result = executePlainSQL("SELECT * FROM Post ORDER BY Post_id DESC");
    echo "<br>Retrieved data from table Post:<br>";
    echo "<table border='1'>";
    echo "<tr>
            <th>POST_ID</th><th>PAIR_ID</th><th>USER_ID</th><th>Availability</th>
            <th>Learning Lang</th><th>Teaching Lang</th>
            <th>Content</th><th>Created At</th><th>Accepted At</th><th>Status</th>
          </tr>";
    while ($row = oci_fetch_array($result, OCI_ASSOC+OCI_RETURN_LOBS)) {
        echo "<tr>";
        foreach ($row as $key => $value)
            echo "<td>" . htmlspecialchars($value ?? '') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}


function printExchangePair()
{
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM ExchangePair");
	echo "<br>Retrieved data from table ExchangePair:<br>";
	echo "<table>";
	echo "<tr><th>pair_id</th><th>user1_id</th><th>user2_id</th></tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC))
		echo "<tr><td>" . $row["PAIR_ID"] . "</td><td>" . $row["USER1_ID"] . "</td><td>" . $row["USER2_ID"] . "</td></tr>";
	echo "</table>";
}

function printUserPair()
{
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM UserPair");
	echo "<br>Retrieved data from table UserPair:<br>";
	echo "<table>";
	echo "<tr><th>user_id</th><th>pair_id</th></tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC))
		echo "<tr><td>" . $row["USER_ID"] . "</td><td>" . $row["PAIR_ID"] . "</td></tr>";
	echo "</table>";
}

function printReview()
{
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM Review");
	echo "<br>Retrieved data from table Review:<br>";
	echo "<table>";
	echo "<tr><th>pair_id</th><th>reviewee_id</th><th>reviewed_at</th><th>rating</th><th>comment</th></tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		$row["REVIEW_COMMENT"] = is_object($row['REVIEW_COMMENT']) ? $row["REVIEW_COMMENT"]->load() : $row["REVIEW_COMMENT"];
		echo "<tr>
				<td>" . htmlspecialchars($row["PAIR_ID"]) . "</td>
				<td>" . htmlspecialchars($row["REVIEWEE_ID"]) . "</td>
				<td>" . htmlspecialchars($row["REVIEWED_AT"]) . "</td>
				<td>" . htmlspecialchars($row["RATING"]) . "</td>
				<td>" . htmlspecialchars($row["REVIEW_COMMENT"]) . "</td>
			  </tr>";
	}
	echo "</table>";
}

function printReviewTemplate()
{
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM ReviewTemplate ORDER BY rating DESC");
	echo "<br>Retrieved data from table ReviewTemplate:<br>";
	echo "<table>";
	echo "<tr><th>rating</th><th>star_label</th><th>comment_template</th></tr>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>
				<td>" . htmlspecialchars($row["RATING"]) . "</td>
				<td>" . htmlspecialchars($row["STAR_LABEL"]) . "</td>
				<td>" . htmlspecialchars($row["COMMENT_TEMPLATE"]) . "</td>
			  </tr>";
	}
	echo "</table>";
}

function printOnlineSession()
{ //prints results from a select statement
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM OnlineSession ORDER BY session_id DESC");
	echo "<br>Retrieved data from table OnlineSession:<br>";
	echo "<table border='1'>";
	echo "<thead><tr>
		<th>Session ID</th>
		<th>Pair ID</th>
		<th>Confirmed</th>
		<th>Time</th>
		<th>Access Link</th>
	</tr></thead>";
	echo "<tbody>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>";
		echo "<td>" . $row["SESSION_ID"] . "</td>";
		echo "<td>" . $row["PAIR_ID"] . "</td>";
		echo "<td>" . $row["CONFIRMED"] . "</td>";
		echo "<td>" . $row["TIME"] . "</td>";
		echo "<td>" . $row["ACCESS_LINK"] . "</td>";
		echo "</tr>";
	}
	echo "</tbody></table>";
}

function printTextSession()
{
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM TextSession ORDER BY session_id DESC");
	echo "<br>Retrieved data from table TextSession:<br>";
	echo "<table border='1'>";
	echo "<thead><tr>
		<th>Session ID</th>
		<th>Pair ID</th>
		<th>Confirmed</th>
		<th>Time</th>
		<th>Record</th>
	</tr></thead><tbody>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>";
		echo "<td>" . $row["SESSION_ID"] . "</td>";
		echo "<td>" . $row["PAIR_ID"] . "</td>";
		echo "<td>" . $row["CONFIRMED"] . "</td>";
		echo "<td>" . $row["TIME"] . "</td>";
		// handle CLOB data type
		if (is_object($row["RECORD"]) && get_class($row["RECORD"]) == "OCILob") {
			echo "<td>" . $row["RECORD"]->load() . "</td>";
		} else {
			echo "<td>" . $row["RECORD"] . "</td>";
		}
		echo "</tr>";
	}
	echo "</tbody></table>";
}

function printInPersonSession()
{
	global $db_conn;
	$result = executePlainSQL("SELECT * FROM InPersonSession ORDER BY session_id DESC");
	echo "<br>Retrieved data from table InPersonSession:<br>";
	echo "<table border='1'>";
	echo "<thead><tr>
		<th>Session ID</th>
		<th>Pair ID</th>
		<th>Confirmed</th>
		<th>Time</th>
		<th>Country</th>
		<th>City</th>
		<th>Address</th>
	</tr></thead><tbody>";
	while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
		echo "<tr>";
		echo "<td>" . $row["SESSION_ID"] . "</td>";
		echo "<td>" . $row["PAIR_ID"] . "</td>";
		echo "<td>" . $row["CONFIRMED"] . "</td>";
		echo "<td>" . $row["TIME"] . "</td>";
		echo "<td>" . $row["COUNTRY"] . "</td>";
		echo "<td>" . $row["CITY"] . "</td>";
		echo "<td>" . $row["ADDRESS"] . "</td>";
		echo "</tr>";
	}
	echo "</tbody></table>";
}



?>
