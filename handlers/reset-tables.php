<?php
include_once(__DIR__ . '/../includes/db-connection.php');
connectToDB();

/**
 * Checks if a table exists in the current Oracle user schema.
 * @param string $table  The name of the table to check.
 * @return bool          True if the table exists, false otherwise.
 */
function checkTableExists($table) {
	global $db_conn;
	$table = strtoupper($table);
	$checkResult = executePlainSQL("SELECT table_name FROM user_tables WHERE table_name = '$table'");
	while (($row = oci_fetch_row($checkResult)) != false)
        if ($row[0] == $table) 
			return true;
	return false;
}

function resetTable($table) {
	if (checkTableExists($table)) {
		executePlainSQL("DROP TABLE $table");
        echo "<br>Dropped existing $table table<br>";
	}
}

function resetUsersTable() {
    global $db_conn;
	$table = "Users";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (user_id varchar (10) PRIMARY KEY,
                                        name varchar (40) NULL,
                                        email varchar (40) NULL,
                                        country varchar (40) NULL,
                                        city varchar (40) NULL,
                                        age int NULL,
                                        gender char (1) NULL,
                                        bio clob NULL 
                                        )");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetUserTimeZone() {
	global $db_conn;
	$table = "UserTimeZone";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (country varchar (40),
										city varchar (40),
                                        time_zone varchar (50) NULL,
										PRIMARY KEY (country, city)
                                        )");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetPracticeModeTable() {
    global $db_conn;
	$table = "PracticeMode";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (mode_name varchar (40) PRIMARY KEY,
                                        mode_description varchar (500) NULL
                                        )");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetPreferredPracticeModeTable() {
    global $db_conn;
	$table = "PreferredPracticeMode";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (user_id varchar (10),
                                        mode_name varchar (40) NULL,
										PRIMARY KEY  (user_id, mode_name)
                                        )");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetPostTable() {
	global $db_conn;
	$table = "Post";
	$seqName = $table . '_seq';
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (
					post_id int PRIMARY KEY,
					pair_id varchar(20) NULL,
					user_id varchar(10) NULL,
					availability clob NULL,
					learning_language varchar(50) NULL,
					teaching_language varchar(50) NULL,
					content clob NULL,
					created_at date NULL,
					accepted_at date NULL,
					status varchar(9) DEFAULT 'Open' CHECK (status IN ('Open', 'Cancelled', 'Accepted'))
					)");
	// this part of code is adopted from:
	// https://docs.oracle.com/en/database/oracle/oracle-database/19/sqlrf/DROP-SEQUENCE.html
	// https://www.jooq.org/doc/latest/manual/sql-building/ddl-statements/drop-statement/drop-sequence-statement/drop-sequence-if-exists/
	// -2289 is Oracle error code means the sequence does not exist
	executePlainSQL("BEGIN
					EXECUTE IMMEDIATE 'DROP SEQUENCE $seqName';
                    EXCEPTION
					WHEN OTHERS THEN
						IF SQLCODE != -2289 THEN
							RAISE;
						END IF;
                    END;");
    executePlainSQL("CREATE SEQUENCE $seqName START WITH 1 INCREMENT BY 1");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetRequestTable() {
	global $db_conn;
	$table = "Request";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (
					request_id varchar(10) PRIMARY KEY, 
					user_id varchar(10) NULL,
					post_id int,
					content clob,
					availability clob,
					status varchar(8) DEFAULT 'Pending' CHECK (status IN ('Pending', 'Declined', 'Accepted')),
					requested_at date
					)");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetExchangePairTable() {
	global $db_conn;
	$table = "ExchangePair";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (
					pair_id	varchar(20) PRIMARY KEY,
					user1_id varchar(10),
					user2_id varchar(10),
					CHECK (user1_id <> user2_id)
					)");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetUserPairTable() {
	global $db_conn;
	$table = "UserPair";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (
					user_id varchar (10),
					pair_id varchar (20),
					PRIMARY KEY (user_id, pair_id),
					FOREIGN KEY	(pair_id) REFERENCES ExchangePair(pair_id) ON DELETE CASCADE
					)");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetReviewTable() {
	global $db_conn;
	$table = "Review";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (
					pair_id varchar(20),
					reviewee_id varchar(10) NULL,
					reviewed_at date NULL,
					rating INT DEFAULT 3 CHECK(rating >= 0 AND rating <=5),
					review_comment clob,
					FOREIGN KEY	(pair_id) REFERENCES ExchangePair(pair_id) ON DELETE CASCADE
					)");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetReviewTemplateTable() {
	global $db_conn;
	$table = "ReviewTemplate";
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (
					rating int PRIMARY KEY CHECK(rating >= 0 AND rating <= 5),
					star_label VARCHAR2(50 CHAR) NULL,
					comment_template varchar (50)
					)");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetTextSessionTable() {
    global $db_conn;
	$table = "TextSession";
	$seqName = $table . '_seq';
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (session_id number (20) PRIMARY KEY,
												pair_id varchar(20),
												confirmed char (1) DEFAULT '0' CHECK (confirmed IN ('0', '1')) NOT NULL,
												time TIMESTAMP WITH TIME ZONE DEFAULT SYSTIMESTAMP,
												record clob,
												FOREIGN KEY	(pair_id) REFERENCES ExchangePair(pair_id) ON DELETE CASCADE
												)");
	// this part of code is adopted from:
	// https://docs.oracle.com/en/database/oracle/oracle-database/19/sqlrf/DROP-SEQUENCE.html
	// https://www.jooq.org/doc/latest/manual/sql-building/ddl-statements/drop-statement/drop-sequence-statement/drop-sequence-if-exists/
	// -2289 is Oracle error code means the sequence does not exist
	executePlainSQL("BEGIN
					EXECUTE IMMEDIATE 'DROP SEQUENCE $seqName';
                    EXCEPTION
					WHEN OTHERS THEN
						IF SQLCODE != -2289 THEN
							RAISE;
						END IF;
                    END;");
    executePlainSQL("CREATE SEQUENCE $seqName START WITH 1 INCREMENT BY 1");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetOnlineSessionTable() {
    global $db_conn;
	$table = "OnlineSession";
	$seqName = $table . '_seq';
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (session_id number PRIMARY KEY,
												pair_id varchar(20),
												confirmed char (1) DEFAULT '0' CHECK (confirmed IN ('0', '1')) NOT NULL,
												time TIMESTAMP WITH TIME ZONE DEFAULT SYSTIMESTAMP,
												access_link varchar (255),
												FOREIGN KEY	(pair_id) REFERENCES ExchangePair (pair_id) ON DELETE CASCADE
												)");
	// this part of code is adopted from:
	// https://docs.oracle.com/en/database/oracle/oracle-database/19/sqlrf/DROP-SEQUENCE.html
	// https://www.jooq.org/doc/latest/manual/sql-building/ddl-statements/drop-statement/drop-sequence-statement/drop-sequence-if-exists/
	// -2289 is Oracle error code means the sequence does not exist
	executePlainSQL("BEGIN
					EXECUTE IMMEDIATE 'DROP SEQUENCE $seqName';
                    EXCEPTION
					WHEN OTHERS THEN
						IF SQLCODE != -2289 THEN
							RAISE;
						END IF;
                    END;");
    executePlainSQL("CREATE SEQUENCE $seqName START WITH 1 INCREMENT BY 1");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}

function resetInPersonSessionTable() {
    global $db_conn;
	$table = "InPersonSession";
	$seqName = $table . '_seq';
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (session_id number PRIMARY KEY,
												pair_id varchar(20),
												confirmed char(1) DEFAULT '0' CHECK (confirmed IN ('0', '1')) NOT NULL,
												time TIMESTAMP WITH TIME ZONE DEFAULT SYSTIMESTAMP,
												country varchar (40),
												city varchar (40),
												address varchar (60),
												FOREIGN KEY	(pair_id) REFERENCES ExchangePair (pair_id) ON DELETE CASCADE
												)");
	// this part of code is adopted from:
	// https://docs.oracle.com/en/database/oracle/oracle-database/19/sqlrf/DROP-SEQUENCE.html
	// https://www.jooq.org/doc/latest/manual/sql-building/ddl-statements/drop-statement/drop-sequence-statement/drop-sequence-if-exists/
	// -2289 is Oracle error code means the sequence does not exist
	executePlainSQL("BEGIN
					EXECUTE IMMEDIATE 'DROP SEQUENCE $seqName';
                    EXCEPTION
					WHEN OTHERS THEN
						IF SQLCODE != -2289 THEN
							RAISE;
						END IF;
                    END;");
    executePlainSQL("CREATE SEQUENCE $seqName START WITH 1 INCREMENT BY 1");
	echo "<br>$table Table created successfully.<br>";
    oci_commit($db_conn);
}


		
		
		


?>
