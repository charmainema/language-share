<?php
$db_conn = NULL;	// login credentials are used in connectToDB()
$success = true;	// keep track of errors so page redirects only if there are no errors
$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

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
    $seqName = $table . '_seq';
	resetTable($table);
	executePlainSQL("CREATE TABLE $table (
					request_id int PRIMARY KEY, 
					user_id varchar(10) NULL,
					post_id int,
					content clob,
					availability clob,
					status varchar(8) DEFAULT 'Pending' CHECK (status IN ('Pending', 'Declined', 'Accepted')),
					requested_at date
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

// DATA INSERTION STARTS HERE
		
function insertUsersData()
{
	global $db_conn;
	$users = [
        ['admin', 'Admin', 'admin@example.com', 'Canada', 'Vancouver', 27, 'F', 'Bio of Admin'],
		['U001', 'Alice', 'alice@example.com', 'Canada', 'Vancouver', 25, 'F', 'Bio of Alice'],
		['U002', 'Bob', 'bob@example.com', 'Canada', 'Winnipeg', 30, 'M', 'Bio of Bob'],
		['U003', 'Charlie', 'charlie@example.com', 'Canada', 'Calgary', 28, 'M', 'Bio of Charlie'],
		['U004', 'Diana', 'diana@example.com', 'Japan', 'Kyoto', 29, 'F', 'Bio of Diana'],
		['U005', 'Eve', 'eve@example.com', 'France', 'Lyon', 27, 'F', 'Bio of Eve'],
        ['U006', 'Lily', 'lily@example.com', 'France', 'Lyon', 33, 'F', 'Bio of Lily'],
        ['U007', 'Mark', 'mark@example.com', 'France', 'Paris', 47, 'M', 'Bio of Mark'],
        ['U008', 'Janet', 'janet@example.com', 'Philippines', 'Manila', 21, 'F', 'Bio of Janet'],
        ['U009', 'Jack', 'jack@example.com', 'Canada', 'Toronto', 29, 'M', 'Bio of Jack'],
        ['U010', 'Peter', 'peter@example.com', 'Canada', 'Toronto', 23, 'M', 'Bio of Peter'],
        ['U011', 'Brian', 'brian@example.com', 'Japan', 'Tokyo', 29, 'M', 'Bio of Brian'],
        ['U012', 'Ryan', 'ryan@example.com', 'Japan', 'Tokyo', 34, 'M', 'Bio of Ryan'],
        ['U013', 'Sophia', 'sophia@example.com', 'South Korea', 'Seoul', 35, 'F', 'Bio of Sophia'],
        ['U014', 'Peter', 'peter@example.com', 'United States', 'Chicago', 37, 'M', 'Bio of Peter'],
        ['U015', 'Adam', 'adam@example.com', 'United States', 'New York', 19, 'M', 'Bio of Adam'],
        ['U016', 'Wendy', 'wendy@example.com', 'United States', 'Los Angeles', 20, 'F', 'Bio of Wendy'],
        ['U017', 'Lauren', 'lauren@example.com', 'United States', 'New York', 25, 'F', 'Bio of Lauren'],
        ['U018', 'Sam', 'sam@example.com', 'Canada', 'Winnipeg', 31, 'M', 'Bio of Sam'],
        ['U019', 'Ned', 'ned@example.com', 'Canada', 'Ottawa', 32, 'M', 'Bio of Ned'],
        ['U020', 'Ava', 'ava@example.com', 'Canada', 'Ottawa', 40, 'F', 'Bio of Ava'],
        ['U021', 'Zoe', 'zoe@example.com', 'South Korea', 'Seoul', 18, 'F', 'Bio of Zoe'],
        ['U022', 'Riley', 'riley@example.com', 'United States', 'Seattle', 18, 'F', 'Bio of Riley'],
        ['U023', 'Naomi', 'naomi@example.com', 'China', 'Shanghai', 26, 'F', 'Bio of Naomi'],
        ['U024', 'Lucas', 'lucas@example.com', 'United Kingdom', 'London', 35, 'M', 'Bio of Lucas'],
        ['U025', 'Henry', 'henry@example.com', 'United Kingdom', 'London', 38, 'M', 'Bio of Henry'],
        ['U026', 'Noah', 'noah@example.com', 'Spain', 'Madrid', 28, 'M', 'Bio of Noah'],
        ['U027', 'Ethan', 'ethan@example.com', 'Sydney', 'Australia', 27, 'M', 'Bio of Ethan'],
        ['U028', 'James', 'james@example.com', 'Sydney', 'Australia', 36, 'M', 'Bio of James'],
        ['U029', 'Mia', 'mia@example.com', 'France', 'Lyon', 39, 'F', 'Bio of Mia'],
        ['U030', 'Ben', 'ben@example.com', 'Canada', 'Vancouver', 20, 'M', 'Bio of Ben']
	];
	foreach ($users as $u) {
		$sql = "INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES (
			'{$u[0]}', '{$u[1]}', '{$u[2]}', '{$u[3]}', '{$u[4]}', {$u[5]}, '{$u[6]}', '{$u[7]}'
		)";
		executePlainSQL($sql);
	}
	oci_commit($db_conn);
}

function insertUserTimeZoneData()
{
	global $db_conn;
	$timeZones = [
		['Canada', 'Vancouver', 'America/Vancouver'],
		['Canada', 'Winnipeg', 'America/Winnipeg'],
		['Canada', 'Calgary', 'America/Edmonton'],
		['Japan', 'Kyoto', 'Asia/Tokyo'],
        ['Japan', 'Tokyo', 'Asia/Tokyo'],
		['France', 'Lyon', 'Europe/Paris'],
        ['France', 'Paris', 'Europe/Paris'],
        ['Philippines', 'Manila', 'Asia/Manila'],
        ['Canada', 'Ottawa', 'America/Toronto'],
        ['Canada', 'Toronto', 'America/Toronto'],
        ['United States', 'Chicago', 'America/Chicago'],
        ['United States', 'New York', 'America/New_York'],
        ['United States', 'Los Angeles', 'America/Los_Angeles'],
        ['United Kingdom', 'London', 'Europe/London'],
        ['South Korea', 'Seoul', 'Asia/Seoul'],
        ['China', 'Shanghai', 'Asia/Shanghai'],
        ['Spain', 'Madrid', 'Europe/Madrid'],
        ['Australia', 'Sydney', 'Australia/Sydney']
	];
	foreach ($timeZones as $tz) {
		$sql = "INSERT INTO UserTimeZone (country, city, time_zone) VALUES (
			'{$tz[0]}', '{$tz[1]}', '{$tz[2]}'
		)";
		executePlainSQL($sql);
	}
	oci_commit($db_conn);
}

function insertPostData()
{
    global $db_conn;

    $posts = [
        // pair_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status
        ['U002U005', 'U002', 'Evenings', 'Spanish', 'English', "Looking for Spanish speakers to exchange with.", '2025-07-01', '2025-07-12', 'Accepted'],
        ['U001U005', 'U001', 'Mornings', 'Japanese', 'French', "Looking for a native Japanese speaker to practice casual conversation. I can help with French.", '2025-07-02', '2025-07-15', 'Accepted'],
        ['',         'U004', 'Mornings', 'Japanese', 'English', "Interested in Japanese culture and casual chat.", '2025-07-03', '', 'Open'],
        ['',         'U005', 'Weekends', 'French', 'Mandarin', "French learner seeking patient native Mandarin speakers.", '2025-07-04', '2025-07-12', 'Cancelled'],
        ['',         'U001', 'Flexible', 'Korean', 'English', "Want to improve Korean for travel.", '2025-07-05', '2025-07-14', 'Open'],
        ['',         'U001', 'Evenings', 'German', 'Spanish', "Offering Spanish practice, learning German from scratch.", '2025-07-06', '2025-07-16', 'Open'],
        [null,       'U003', 'Weekends', 'French',  'English', "Can teach English on weekends, learning French.", '2025-07-02', null,       'Open'],
        ['U003U004', 'U004', 'Mornings', 'Mandarin','French', "Serious learner looking for native Mandarin speakers.", '2025-07-03', '2025-07-17', 'Accepted'],
        ['U001U004', 'U004', 'Mornings', 'Spanish','French', "Looking for a casual exchange.", '2025-07-03', '2025-07-17', 'Accepted'],
        ['U001U005', 'U005', 'Flexible', 'Japanese','English', "Beginner looking for Japanese speaking partner.", '2025-07-04', '2025-07-19', 'Accepted'],
        [null,       'U006', 'Evenings', 'Mandarin', 'French', "Native Spanish speaker offering conversation practice.", '2025-07-05', null,       'Open'],
        [null,       'U007', 'Mornings', 'English', 'French', "Native French speaker offering conversation practice.", '2025-07-06', null,       'Open'],
        [null,       'U008', 'Weekends', 'English', 'Chinese', "Native Chinese speaker offering conversation practice.", '2025-07-06', null,       'Open'],
        [null,       'U009', 'Weekends', 'French', 'English', "Fluent in English, looking for French speakers.", '2025-07-07', null,       'Cancelled'],
        [null,       'U026', 'Evenings', 'French', 'Spanish', "Looking for Spanish speakers who want to learn French.", '2025-07-08', null,       'Open'],
        [null,       'U030', 'Flexible', 'English', 'Mandarin', "Native English speaker wanting to learn Mandarin.", '2025-07-09', null,       'Open'],
        [null, 'U010', 'Mornings', 'Japanese', 'French', "Excited to start learning Japanese! Available weekday mornings.", '2025-07-10', null, 'Open'],
        [null, 'U011', 'Evenings', 'Japanese', 'French', "Interested in practicing Japanese writing. Can help with French grammar.", '2025-07-11', null, 'Open'],
        [null, 'U012', 'Flexible', 'Japanese', 'French', "Flexible schedule. Looking for regular practice with a native speaker.", '2025-07-12', null, 'Open'],
        [null, 'U013', 'Weekends', 'Japanese', 'French', "Weekend learner, just started beginner Japanese class.", '2025-07-13', null, 'Open'],
        [null, 'U014', 'Mornings', 'Japanese', 'French', "Want to improve listening comprehension. Can teach conversational French.", '2025-07-14', null, 'Open']
    ];

    foreach ($posts as $p) {
        $pair_id = $p[0] === null ? "NULL" : "'{$p[0]}'";
        $user_id = $p[1];
        $availability = str_replace("'", "''", $p[2]);
        $learning_lang = $p[3];
        $teaching_lang = $p[4];
        $content = str_replace("'", "''", $p[5]);
        $created_at = "DATE '{$p[6]}'";
        $accepted_at = $p[7] ? "DATE '{$p[7]}'" : "NULL";
        $status = $p[8];

        $sql = "
            INSERT INTO Post
            (post_id, pair_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
            VALUES
            (Post_seq.NEXTVAL, $pair_id, '$user_id', '$availability', '$learning_lang', '$teaching_lang', '$content', $created_at, $accepted_at, '$status')
        ";
        executePlainSQL($sql);
    }

    oci_commit($db_conn);
    echo "<br>Inserted sample Post records<br>";
}

function insertRequestData()
{
    global $db_conn;
    $requests = [
        ['U001', '3', "Hi Diana, I'd like to practice Mandarin next week.", 'Weekdays after 6 PM', 'Pending', '2025-07-10'],
        ['U001', '4', "Hi Eve, your Japanese post looks interesting!", 'Weekends', 'Accepted', '2025-07-12'],
        ['U002', '5', "Hi Alice, I can help you with English.", 'Evenings', 'Pending', '2025-07-13'],
        ['U002', '2', "Hey Alice, let's practice French this weekend.", 'Weekends', 'Pending', '2025-07-14'],
        ['U003', '1', "Bob, I'm free evenings to practice Spanish.", 'Evenings', 'Accepted', '2025-07-14'],
        ['U003', '4', "Eve, let's meet and practice.", 'Flexible', 'Declined', '2025-07-15'],
        ['U004', '5', "Alice, interested in language exchange.", 'Evenings', 'Pending', '2025-07-15'],
        ['U004', '1', "Bob, your Spanish looks great.", 'Evenings', 'Accepted', '2025-07-16'],
        ['U005', '2', "Alice, can we meet on the weekend?", 'Weekends', 'Accepted', '2025-07-17'],
        ['U005', '3', "Diana, let's meet this Tuesday or Wednesday.", 'Mornings', 'Pending', '2025-07-18'],
        ['U006', '6', "Ryan, I'd love to practice Japanese with you.", 'Weekends', 'Accepted', '2025-07-18'],
        ['U006', '6', "Naomi, your post caught my attention, want to partner up?", 'Weekends', 'Declined', '2025-07-19'],
        ['U007', '7', "Zoe, would love to learn Korean from you.", 'Mornings', 'Accepted', '2025-07-20'],
        ['U007', '7', "Ethan, interested in exchange with you.", 'Mornings', 'Accepted', '2025-07-21'],
        ['U008', '8', "Mia, I'd love to practice French with you.", 'Evenings', 'Accepted', '2025-07-21'],
        ['U008', '8', "Diana, I can help you with Spanish.", 'Evenings', 'Declined', '2025-07-22'],
        ['U009', '9', "Bob, which days work best for you?", 'Flexible', 'Pending', '2025-07-23'],
        ['U026', '10', "James, let's practice together.", 'Afternoons', 'Accepted', '2025-07-24'],
        ['U026', '11', "Jack, it would be great to practice with you.", 'Afternoons', 'Accepted', '2025-07-24'],
        ['U030', '12', "Janet, are you also free on mornings?", 'Mornings', 'Pending', '2025-07-25']
    ];
    foreach ($requests as $r) {
        $escapedContent = str_replace("'", "''", $r[2]);
        $sql = "INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) VALUES (
            Request_seq.NEXTVAL, '{$r[0]}', '{$r[1]}', '{$escapedContent}', '{$r[3]}', '{$r[4]}', DATE '{$r[5]}'
        )";
        executePlainSQL($sql);
    }
    oci_commit($db_conn);
    echo "<br>Inserted sample Request records with sequence IDs<br>";
}


function insertExchangePairData()
{
    global $db_conn;
    $exchangePairs = [
        ['U001U002', 'U001', 'U002'],
        ['U001U003', 'U001', 'U003'],
        ['U001U004', 'U001', 'U004'],
        ['U001U005', 'U001', 'U005'],
        ['U002U003', 'U002', 'U003'],
        ['U002U004', 'U002', 'U004'],
        ['U002U005', 'U002', 'U005'],
        ['U003U004', 'U003', 'U004'],
        ['U003U005', 'U003', 'U005'],
        ['U004U005', 'U004', 'U005'],
        ['U001U006', 'U001', 'U006'],
        ['U001U007', 'U001', 'U007'],
        ['U001U008', 'U001', 'U008'],
        ['U001U009', 'U001', 'U009'],
        ['U002U026', 'U002', 'U026'],
        ['U002U030', 'U002', 'U030'],
        ['U008U009', 'U008', 'U009'],
        ['U008U026', 'U008', 'U026'],
        ['U009U030', 'U009', 'U030'],
        ['U026U030', 'U026', 'U030']
    ];
    foreach ($exchangePairs as $pair) {
        $sql = "INSERT INTO ExchangePair (pair_id, user1_id, user2_id) VALUES (
            '{$pair[0]}', '{$pair[1]}', '{$pair[2]}'
        )";
        executePlainSQL($sql);
    }
    oci_commit($db_conn);
    echo "<br>Inserted multiple sample ExchangePair records<br>";
}

function insertUserPairData()
{
    global $db_conn;
    $userPairs = [
        ['U001', 'U001U002'],
        ['U002', 'U001U002'],
        ['U001', 'U001U003'],
        ['U003', 'U001U003'],
        ['U001', 'U001U004'],
        ['U004', 'U001U004'],
        ['U001', 'U001U005'],
        ['U005', 'U001U005'],
        ['U002', 'U002U003'],
        ['U003', 'U002U003'],
        ['U002', 'U002U004'],
        ['U004', 'U002U004'],
        ['U002', 'U002U005'],
        ['U005', 'U002U005'],
        ['U003', 'U003U004'],
        ['U004', 'U003U004'],
        ['U003', 'U003U005'],
        ['U005', 'U003U005'],
        ['U004', 'U004U005'],
        ['U005', 'U004U005'],
        ['U006', 'U001U006'],
        ['U001', 'U001U006'],
        ['U007', 'U001U007'],
        ['U001', 'U001U007'],
        ['U008', 'U001U008'],
        ['U001', 'U001U008'],
        ['U009', 'U001U009'],
        ['U001', 'U001U009'],
        ['U026', 'U002U026'],
        ['U002', 'U002U026'],
        ['U030', 'U002U030'],
        ['U002', 'U002U030'],
        ['U009', 'U008U009'],
        ['U008', 'U008U009'],
        ['U026', 'U008U026'],
        ['U008', 'U008U026'],
        ['U030', 'U009U030'],
        ['U009', 'U009U030'],
        ['U030', 'U026U030'],
        ['U026', 'U026U030']
    ];
    foreach ($userPairs as $pair) {
        $sql = "INSERT INTO UserPair (user_id, pair_id) VALUES (
            '{$pair[0]}', '{$pair[1]}'
        )";
        executePlainSQL($sql);
    }
    oci_commit($db_conn);
    echo "<br>Inserted multiple sample UserPair records<br>";
}

function insertPracticeModeData()
{
	global $db_conn;
	executePlainSQL("INSERT INTO PracticeMode (mode_name, mode_description) VALUES
		('Text', 'Exchange messages through text chat, such as using messaging apps or email.')");
	executePlainSQL("INSERT INTO PracticeMode (mode_name, mode_description) VALUES
		('Online', 'Practice speaking and listening through video or voice calls over the internet.')");
	executePlainSQL("INSERT INTO PracticeMode (mode_name, mode_description) VALUES
		('In-Person', 'Meet face-to-face for language exchange in a physical location.')");
	oci_commit($db_conn);
}

function insertPreferredPracticeModeData()
{
    global $db_conn;
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U001', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U001', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U001', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U002', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U002', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U003', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U003', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U004', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U004', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U005', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U005', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U005', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U006', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U006', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U007', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U008', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U008', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U009', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U009', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U010', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U011', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U012', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U013', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U014', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U015', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U016', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U017', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U018', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U019', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U020', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U021', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U022', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U023', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U024', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U025', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U026', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U027', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U028', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U029', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U030', 'In-Person')");
    oci_commit($db_conn);
}

function insertReviewData()
{
    global $db_conn;
    // pair_id, reviewee_id, reviewed_at, rating, review_comment
    $reviews = [
        ["U001U002", "U001", "2025-07-20", 5, "Very helpful and patient."],
        ["U001U002", "U002", "2025-07-21", 4, "Nice partner, fun conversation."],
        ["U001U003", "U001", "2025-07-22", 4, "Clear examples during session."],
        ["U001U003", "U003", "2025-07-23", 5, "Supportive and cheerful!"],
        ["U001U004", "U001", "2025-07-24", 5, "Loved the positive vibe."],
        ["U001U004", "U004", "2025-07-25", 4, "Helpful but a bit quiet."],
        ["U001U005", "U001", "2025-07-26", 3, "Sometimes off-topic."],
        ["U001U005", "U005", "2025-07-27", 5, "Very expressive and kind."],
        ["U002U003", "U002", "2025-07-28", 5, "Good balance of talk and listen."],
        ["U002U003", "U003", "2025-07-29", 4, "Nice rhythm and energy."],
        ["U002U004", "U002", "2025-07-30", 3, "Hard to follow sometimes."],
        ["U002U004", "U004", "2025-07-31", 4, "Shared interesting cultural facts."],
        ["U002U005", "U002", "2025-08-01", 4, "Smiled a lot, friendly tone."],
        ["U002U005", "U005", "2025-08-02", 5, "Warm and patient guidance."],
        ["U003U004", "U003", "2025-08-03", 5, "Gave very specific feedback."],
        ["U003U004", "U004", "2025-08-04", 5, "Excellent pronunciation tips."],
        ["U003U005", "U003", "2025-08-01", 4, "Easy-going and responsive."],
        ["U003U005", "U005", "2025-08-02", 3, "Sometimes hard to understand."],
        ["U004U005", "U004", "2025-08-03", 4, "Asked great questions."],
        ["U004U005", "U003", "2025-08-04", 4, "Appreciated the active listening."],
        ["U001U005", "U005", "2025-08-01", 2, "Easily distracted during chat."],
        ["U001U005", "U005", "2025-08-02", 2, "Didn't respond quickly."],
        ["U001U005", "U005", "2025-08-03", 2, "Seemed to lose focus midway."],
        ["U001U005", "U005", "2025-08-04", 2, "Gave very short answers."],
        ["U001U004", "U004", "2025-07-21", 1, "Pronunciation was unclear."],
        ["U001U004", "U004", "2025-07-22", 1, "Voice volume too low."],
        ["U001U004", "U004", "2025-07-23", 1, "Talked very fast, hard to follow."],
        ["U001U004", "U004", "2025-07-24", 1, "Had trouble explaining ideas."],
        ["U001U004", "U004", "2025-07-25", 1, "Used a lot of slang."],
        ["U001U004", "U001", "2025-08-06", 1, "Could not follow the speech."],
        ["U001U002", "U001", "2025-08-07", 2, "Session ended too quickly."],
        ["U001U002", "U002", "2025-08-08", 1, "Lacked preparation for session."],
        ["U003U004", "U003", "2025-08-09", 2, "Got distracted often."],
        ["U003U005", "U005", "2025-08-10", 1, "Hard to catch key points."],
        ["U003U005", "U005", "2025-08-14", 1, "Too vague in explanations."],
        ["U003U005", "U005", "2025-08-15", 1, "Repeated same mistakes."],
        ["U001U004", "U004", "2025-07-24", 1, "Spoke without much structure."],
        ["U001U004", "U004", "2025-07-25", 1, "Low energy throughout."],
        ["U001U004", "U004", "2025-07-26", 1, "Responses were slow."],
        ["U001U004", "U004", "2025-07-27", 1, "Seemed unprepared."],
        ["U001U006", "U001", "2025-07-28", 5, "Awesome teacher."],
        ["U001U006", "U006", "2025-07-28", 5, "Great at teaching."],
        ["U001U007", "U001", "2025-07-29", 3, "Clear most of the time."],
        ["U001U007", "U007", "2025-07-30", 3, "Good at explaining grammar."],
        ["U001U008", "U001", "2025-07-30", 4, "Good conversationalist."],
        ["U001U008", "U008", "2025-07-31", 5, "Taught at a good pace."],
        ["U002U026", "U002", "2025-07-31", 1, "Seemed unprepared."],
        ["U002U026", "U026", "2025-07-31", 1, "A bit hard to follow."],
        ["U001U008", "U008", "2025-08-01", 2, "A bit unprepared."],
        ["U001U009", "U001", "2025-08-02", 3, "Always shows up on time."],
        ["U001U009", "U009", "2025-08-03", 4, "Provided clear notes."],
        ["U002U026", "U002", "2025-08-03", 5, "Very fluent."],
        ["U002U030", "U002", "2025-08-04", 1, "Didn't show up on time."],
        ["U002U030", "U030", "2025-08-04", 4, "Friendly and well-spoken."],
        ["U008U009", "U008", "2025-08-04", 4, "Talked very clearly."],
        ["U008U009", "U009", "2025-08-05", 5, "Really encouraging teacher."],
        ["U008U026", "U008", "2025-08-06", 5, "Answered my questions easily."],
        ["U008U026", "U026", "2025-08-07", 3, "Solid partner."],
        ["U009U030", "U009", "2025-08-08", 4, "Excellent notes."],
        ["U009U030", "U030", "2025-08-09", 3, "Could be a bit more patient."],
        ["U026U030", "U026", "2025-08-10", 2, "Could be a bit more organized."],
        ["U026U030", "U030", "2025-08-11", 4, "Learned lots from them."]
    ];
    foreach ($reviews as $r) {
        $escapedComment = str_replace("'", "''", $r[4]);
        $sql = "INSERT INTO Review (pair_id, reviewee_id, reviewed_at, rating, review_comment) VALUES (
            '{$r[0]}', '{$r[1]}', DATE '{$r[2]}', {$r[3]}, '{$escapedComment}')";
        executePlainSQL($sql);
    }
    oci_commit($db_conn);
    echo "<br>Inserted sample Review records<br>";
}

function insertReviewTemplateData() {
    global $db_conn;
    $sqls = [
        "INSERT INTO ReviewTemplate (rating, star_label, comment_template) VALUES (1, '★☆☆☆☆', 'Not satisfied')",
        "INSERT INTO ReviewTemplate (rating, star_label, comment_template) VALUES (2, '★★☆☆☆', 'Could be better')",
        "INSERT INTO ReviewTemplate (rating, star_label, comment_template) VALUES (3, '★★★☆☆', 'Average experience')",
        "INSERT INTO ReviewTemplate (rating, star_label, comment_template) VALUES (4, '★★★★☆', 'Quite good')",
        "INSERT INTO ReviewTemplate (rating, star_label, comment_template) VALUES (5, '★★★★★', 'Excellent partner!')",
    ];
    foreach ($sqls as $sql) {
        executePlainSQL($sql);
    }
    oci_commit($db_conn);
    echo "Inserted ReviewTemplate records successfully.<br>";
}

function insertTextSessionData() {
	global $db_conn;
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'U001U002', '1', TIMESTAMP '2025-07-20 10:00:00 +00:00', 'Hola, soy Carlos')");
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'U001U003', '0', TIMESTAMP '2025-07-21 15:30:00 +08:00', 'Bonjour, je m''appelle Marie')");
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'U003U004', '1', TIMESTAMP '2025-07-22 09:45:00 -07:00', 'こんにちは')");
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'U004U005', '0', TIMESTAMP '2025-07-23 20:15:00 +01:00', '안녕하세요')");
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'U001U004', '1', TIMESTAMP '2025-07-24 18:00:00 +09:00', 'Hallo, ich heiße Anna')");
	oci_commit($db_conn);
}

function insertOnlineSessionData()
{
	global $db_conn;
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'U001U002', '1', SYSTIMESTAMP, 'https://link1.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'U001U003', '0', SYSTIMESTAMP, 'https://link2.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'U003U004', '1', SYSTIMESTAMP, 'https://link3.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'U004U005', '0', SYSTIMESTAMP, 'https://link4.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'U001U004', '1', SYSTIMESTAMP, 'https://link5.com')");
	oci_commit($db_conn);
}

function insertInPersonSessionData()
{
    global $db_conn;
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'U001U002', '0', TIMESTAMP '2025-07-20 10:00:00 +00:00', 'Canada', 'Vancouver', '123 West St.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'U001U003', '1', TIMESTAMP '2025-07-20 10:00:00 +00:00', 'Canada', 'Vancouver', '123 West St.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'U003U004', '0', TIMESTAMP '2025-07-21 14:30:00 -07:00', 'USA', 'Seattle', '456 East Ave.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'U004U005', '1', TIMESTAMP '2025-07-22 09:15:00 +08:00', 'China', 'Beijing', '789 Central Rd.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'U001U004', '0', TIMESTAMP '2025-07-23 19:45:00 +01:00', 'UK', 'London', '101 North St.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'U003U005', '1', TIMESTAMP '2025-07-24 18:00:00 +09:00', 'Japan', 'Tokyo', '202 South Blvd.')");
    oci_commit($db_conn);
}

// QUERIES START HERE

// ==============================
// sign-up.php queries
// ==============================

function getUserCountQueryByUserID($user_id)
{
	return "SELECT COUNT(*)
			FROM Users
			WHERE user_id = '" . $user_id . "'";
}

function getUserCountQueryByEmail($email)
{
	return "SELECT COUNT(*)
			FROM Users
			WHERE email = '" . $email . "'";
}

// ==============================
// login.php queries
// ==============================

function getUserCountQueryByUserIDAndEmail($user_id, $email)
{
	return "SELECT COUNT(*)
			FROM Users
			WHERE user_id = '" . $user_id . "' AND email = '" . $email . "'";
}

// ==============================
// search.php queries
// ==============================

function getPostsQueryByLanguages($teachingLanguage, $learningLanguage)
{
	return $cmdStr = "SELECT * 
					FROM Post P
					JOIN Users U ON P.user_id = U.user_id 
					WHERE teaching_language = '" . $teachingLanguage . "' 
					AND learning_language = '" . $learningLanguage . "'
					AND status IN ('Open')";
}

function getReviewQueryByReviewee($user_id)
{
	return  "SELECT *
                FROM Review
                JOIN Users ON Users.user_id = Review.reviewee_id
                WHERE reviewee_id = '" . $user_id . "'";;
}

function getRequestInsertionQuery($user_id, $post_id, $availability, $content, $status = 'Pending')
{
    return "
        INSERT INTO Request (
            request_id, 
            user_id, 
            post_id, 
            content, 
            availability, 
            status, 
            requested_at
        ) VALUES (
            request_seq.NEXTVAL,
            '$user_id',
            '$post_id',
            TO_CLOB('$content'),
            TO_CLOB('$availability'),
            '$status',
            SYSDATE
        )
    ";
}




// ==============================
// request.php queries
// ==============================

function getRequestQueryByUser($user_id)
{
	return "SELECT R.*, U.user_id as poster_id, U.name as poster_name
			FROM Request R 
			JOIN Post P ON R.post_id = P.post_id
			JOIN Users U ON P.user_id = U.user_id
			WHERE R.user_id = '" . $user_id . "'";
}

// Get requests sent by a user (as the requester)
function getRequestQueryBySender($user_id)
{
	return "SELECT R.*, U.user_id as post_owner_id, U.name as post_owner_name
			FROM Request R 						   -- R = requester
			JOIN Post P ON R.post_id = P.post_id
			JOIN Users U ON P.user_id = U.user_id  -- U = post owner
			WHERE R.user_id = '" . $user_id . "'";
}

// Get requests received by a user (as the post owner)
function getRequestQueryByReceiver($user_id)
{
	return "SELECT R.*, 
				U1.user_id AS post_owner_id,
				U1.name AS post_owner_name,
				U2.user_id AS requester_id,
				U2.name AS requester_name
			FROM Request R
			JOIN Post P ON R.post_id = P.post_id
			JOIN Users U1 ON P.user_id = U1.user_id  -- U1 = who receives the request (poster)
			JOIN Users U2 ON R.user_id = U2.user_id  -- U2 = who sent the request (requester)
			WHERE U1.user_id = '" . $user_id . "'";
}

// Update request status (accept or decline) 
function getRequestStatusUpdateQuery($request_id, $status)
{
	return "UPDATE Request
			SET status = '" . $status . "'
			WHERE request_id ='" . $request_id . "'";
}

// Projection
function getDataByColumns($columns, $table)
{
    global $db_conn;
    if (empty($columns)) return [];
    $query = "SELECT " . implode(", ", $columns) . " FROM " . $table;
    $result = executePlainSQL($query);
    $data = [];
    while (($row = OCI_Fetch_Array($result, OCI_ASSOC + OCI_RETURN_NULLS)) !== false) {
        $row = is_object($row) ? $row->load() : $row;
        $data[] = $row;
    }
    return $data;
}

function getCheckExistPairCountQuery($id1, $id2)
{
	$user1 = min($id1, $id2);
	$user2 = max($id1, $id2);
	return "SELECT COUNT(*) FROM ExchangePair WHERE user1_id = '" . $user1 . "' AND user2_id = '" . $user2 . "'"; 
}

function getExchangePairInsertQuery($id1, $id2)
{
    $user1 = min($id1, $id2);
    $user2 = max($id1, $id2);
    $pair_id = $user1 . $user2;
    return "INSERT INTO ExchangePair (pair_id, user1_id, user2_id) VALUES ('$pair_id', $user1, $user2)";
}

function getUserPairInsertQuery($user_id, $pair_id)
{
	return "INSERT INTO UserPair (user_id, pair_id) VALUES ('$user_id', '$pair_id')";
}

// ==============================
// registration.php queries
// ==============================

function insertUser($alltuples)
{
    global $db_conn;
    executeBoundSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio)
						VALUES (:bind1, :bind2, :bind3, :bind4, :bind5, :bind6, :bind7, :bind8)
						", $alltuples);
    oci_commit($db_conn);
}

function insertPreferredPracticeMode($tuple)
{
    global $db_conn;
    executeBoundSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name)
                        VALUES (:bind1, :bind2)", $tuple);
    oci_commit($db_conn);
}

function deleteAllPreferredPracticeModeByUserID($user_id)
{
    global $db_conn;
    executePlainSQL("DELETE FROM PreferredPracticeMode WHERE user_id = '" . $user_id . "'");
    oci_commit($db_conn);
}

function checkifExistCountryCityTimeZone($country, $city)
{
	global $db_conn;
	$result = executePlainSQL("SELECT COUNT(*) FROM UserTimeZone WHERE country = '" . $country . "' AND city = '" . $city . "'");
	$row = oci_fetch_row($result);
	if ($row[0] > 0)
		return true;
	return false;
}

function insertUserTimezone($country, $city, $timezone)
{
	global $db_conn;
	executePlainSQL("INSERT INTO UserTimeZone (country, city, time_zone) VALUES ('$country', '$city','$timezone')");
	oci_commit($db_conn);
}

// ==============================
// review.php queries
// ==============================

function loadPartnerByUserIDQuery($user_id)
{
	return "SELECT U.user_id, U.name 
			FROM Users U
			WHERE user_id IN (
				SELECT user2_id
				FROM ExchangePair P
				WHERE user1_id = '" . $user_id . "'
				UNION
				SELECT user1_id
				FROM ExchangePair P
				WHERE user2_id = '" . $user_id . "'
			)";
}

function loadPairIdByUsersQuery($user_id, $partner_id)
{
	return "SELECT EP.*
            FROM ExchangePair EP";
}

function deleteExchangePair($user1_id, $user2_id)
{
    global $db_conn;
	$SQL = "DELETE FROM ExchangePair
			WHERE (user1_id = '$user1_id' AND user2_id = '$user2_id') OR
				  (user1_id = '$user2_id' AND user2_id = '$user1_id')";
    executePlainSQL($SQL);
    oci_commit($db_conn);
}

function loadReviewByReviewerQuery($user_id)
{
	return "SELECT R.*, U.name AS reviewee_name
			FROM (
				SELECT pair_id, user2_id AS partner_id
				FROM ExchangePair
				WHERE user1_id = '$user_id'
				UNION
				SELECT pair_id, user1_id AS partner_id
				FROM ExchangePair
				WHERE user2_id = '$user_id') EP
			JOIN Review R ON R.pair_id = EP.pair_id
			JOIN Users U ON EP.partner_id = U.user_id
			WHERE R.reviewee_id = EP.partner_id";
}

function loadReviewByRevieweeQuery($user_id)
{
	return "SELECT R.*, U.user_id AS reviewer_id, U.name AS reviewer_name
			FROM (
				SELECT pair_id, user2_id AS partner_id
				FROM ExchangePair
				WHERE user1_id = '$user_id'
				UNION
				SELECT pair_id, user1_id AS partner_id
				FROM ExchangePair
				WHERE user2_id = '$user_id') EP
			JOIN Review R ON R.pair_id = EP.pair_id
			JOIN Users U ON EP.partner_id = U.user_id
			WHERE R.reviewee_id = '$user_id'";
}

function insertReviewQuery($pair_id, $reviewee_id, $rating, $comment)
{
    return "INSERT INTO Review (pair_id, reviewee_id, reviewed_at, rating, review_comment) 
            VALUES ('" . $pair_id . "', '" . $reviewee_id . "', SYSDATE, " . $rating . ", '" . $comment . "')";
}

function checkifReviewExistQuery($pair_id, $reviewee_id)
{
    return "SELECT COUNT(*) 
			FROM Review 
            WHERE pair_id = '" . $pair_id . "' AND reviewee_id = '" . $reviewee_id . "'";
}

function updateReviewQuery($pair_id, $reviewee_id, $rating, $comment)
{
    return "UPDATE Review
            SET rating = " . $rating . ",
                review_comment = '" . $comment . "',
                reviewed_at = SYSDATE
            WHERE pair_id = '" . $pair_id . "' AND reviewee_id = '" . $reviewee_id . "'";
}

function getReviewTemplateByRatingQuery($rating)
{
	return "SELECT * FROM ReviewTemplate WHERE rating = '" . $rating . "'";
}

// ==============================
// session.php queries
// ==============================

function getPartnerByUserIDAndTeachingQuery($user_id, $teaching_lang)
{
    return "SELECT U.*, EP.pair_id, P.teaching_language, P.learning_language, UTZ.time_zone
            FROM ExchangePair EP
            JOIN Post P ON EP.pair_id = P.pair_id 
            JOIN Users U ON 
                (EP.user1_id = '$user_id' AND U.user_id = EP.user2_id)
                OR 
                (EP.user2_id = '$user_id' AND U.user_id = EP.user1_id)
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city
            WHERE P.teaching_language = '$teaching_lang'";
}

function getPartnerLocation($partner_id) 
{
    return "SELECT U.country, U.city
            FROM Users U
            WHERE U.user_id = '$partner_id'";    
}

function getPartnerByUserIDQuery($user_id)
{
    return "SELECT  U.*, EP.pair_id, P.teaching_language, P.learning_language, UTZ.time_zone
            FROM ExchangePair EP
            JOIN Post P ON EP.pair_id = P.pair_id 
            JOIN Users U ON 
                (EP.user1_id = '$user_id' AND U.user_id = EP.user2_id)
                OR 
                (EP.user2_id = '$user_id' AND U.user_id = EP.user1_id)
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}


function getSentInPersonSessionByUserIDQuery($user_id)
{
    return "SELECT IPS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN InPersonSession IPS ON EP.pair_id = IPS.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user1_id = '$user_id' AND U.user_id = EP.user2_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}


function getSentOnlineSessionByUserIDQuery($user_id)
{
    return "SELECT OS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN OnlineSession OS ON EP.pair_id = OS.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user1_id = '$user_id' AND U.user_id = EP.user2_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}

function getSentTextSessionByUserIDQuery($user_id)
{
    return "SELECT TS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN TextSession TS ON EP.pair_id = TS.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user1_id = '$user_id' AND U.user_id = EP.user2_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}

function getInPersonSessionByUserIDQuery($user_id)
{
    return "SELECT IPS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN InPersonSession IPS ON EP.pair_id = IPS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user2_id = '$user_id' AND U.user_id = EP.user1_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}


function getOnlineSessionByUserIDQuery($user_id)
{
    return "SELECT OS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN OnlineSession OS ON EP.pair_id = OS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user2_id = '$user_id' AND U.user_id = EP.user1_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}

function getTextSessionByUserIDQuery($user_id)
{
    return "SELECT TS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN TextSession TS ON EP.pair_id = TS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user2_id = '$user_id' AND U.user_id = EP.user1_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}

function getAllInPersonSessionByUserIDQuery($user_id)
{
    return "SELECT IPS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN InPersonSession IPS ON EP.pair_id = IPS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON 
                (EP.user1_id = '$user_id' AND U.user_id = EP.user2_id)
                OR 
                (EP.user2_id = '$user_id' AND U.user_id = EP.user1_id)
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}


function getAllOnlineSessionByUserIDQuery($user_id)
{
    return "SELECT OS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN OnlineSession OS ON EP.pair_id = OS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON 
                (EP.user1_id = '$user_id' AND U.user_id = EP.user2_id)
                OR 
                (EP.user2_id = '$user_id' AND U.user_id = EP.user1_id)
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}

function getAllTextSessionByUserIDQuery($user_id)
{
    return "SELECT TS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN TextSession TS ON EP.pair_id = TS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON 
                (EP.user1_id = '$user_id' AND U.user_id = EP.user2_id)
                OR 
                (EP.user2_id = '$user_id' AND U.user_id = EP.user1_id)
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}

function getCountryCityByUserID($user_id) {
    return "SELECT U.city, U.country
            FROM Users U
            WHERE U.user_id = '$user_id'";
}

function getPartnerByPairID($pair_id) {
    return "SELECT EP.user2_id
            FROM ExchangePair EP
            WHERE EP.pair_id = '$pair_id'";
}

function insertInPersonSession($pair_id, $time, $address, $country, $city)
{
    global $db_conn;
    $result = executePlainSQL("SELECT InPersonSession_seq.NEXTVAL FROM dual");
    $row = oci_fetch_array($result, OCI_ASSOC);
    $session_id = $row['NEXTVAL'];

    $tuple = array(
        ":bind1" => $session_id,
        ":bind2" => $pair_id,
        ":bind3" => 0,
        ":bind4" => $time,
        ":bind5" => $country,
        ":bind6" => $city,
        ":bind7" => $address
    );

    executeBoundSQL(
        "INSERT INTO InPersonSession (session_id, pair_id, confirmed, time, country, city, address)
         VALUES (:bind1, :bind2, :bind3, TO_TIMESTAMP(:bind4, 'YYYY-MM-DD HH24:MI:SS'), :bind5, :bind6, :bind7)",
        array($tuple)
    );
    oci_commit($db_conn);
}

function insertOnlineSession($pair_id, $time, $access_link)
{
    global $db_conn;
    $result = executePlainSQL("SELECT OnlineSession_seq.NEXTVAL FROM dual");
    $row = oci_fetch_array($result, OCI_ASSOC);
    $session_id = $row['NEXTVAL'];

    $tuple = array(
        ":bind1" => $session_id,
        ":bind2" => $pair_id,
        ":bind3" => 0,
        ":bind4" => $time,
        ":bind5" => $access_link
    );

    executeBoundSQL(
        "INSERT INTO OnlineSession (session_id, pair_id, confirmed, time, access_link)
         VALUES (:bind1, :bind2, :bind3, TO_TIMESTAMP(:bind4, 'YYYY-MM-DD HH24:MI:SS'), :bind5)",
        array($tuple)
    );
    oci_commit($db_conn);
}

function insertTextSession($pair_id, $time, $record)
{
	global $db_conn;
	$result = executePlainSQL("SELECT TextSession_seq.NEXTVAL FROM dual");
	$row = oci_fetch_array($result, OCI_ASSOC);
    $session_id = $row['NEXTVAL'];

	 $tuple = array(
        ":bind1" => $session_id,
        ":bind2" => $pair_id,
        ":bind3" => 0,
        ":bind4" => $time,
        ":bind5" => $record
    );

    executeBoundSQL(
        "INSERT INTO TextSession (session_id, pair_id, confirmed, time, record)
         VALUES (:bind1, :bind2, :bind3, TO_TIMESTAMP(:bind4, 'YYYY-MM-DD HH24:MI:SS'), :bind5)",
        array($tuple)
    );
    oci_commit($db_conn);
}

function updateTextRecord($session_id, $record) {
    global $db_conn;
    $SQL = "UPDATE TextSession
            SET record = '$record'
            WHERE session_id = '$session_id'";
    executePlainSQL($SQL);
    oci_commit($db_conn);
}

// ==============================
// post.php queries
// ==============================

function insertPost($user_id, $availability, $learningLang, $teachingLang, $content)
{
	global $db_conn;
	$result = executePlainSQL("SELECT Post_seq.NEXTVAL FROM dual");
	$row = oci_fetch_array($result, OCI_ASSOC);
	$post_id = $row['NEXTVAL'];
	$tuple = array(
		":bind1" => $post_id,
		":bind2" => ' ', 
		":bind3" => $user_id,
		":bind4" => $availability,
		":bind5" => $learningLang,
		":bind6" => $teachingLang,
		":bind7" => $content,
        ":bind8" => 'Open'
	);
	executeBoundSQL(
		"INSERT INTO Post (
			post_id, pair_id, user_id, availability, learning_language,
			teaching_language, content, created_at, accepted_at, status
		) VALUES (
			:bind1, :bind2, :bind3, :bind4, :bind5,
			:bind6, :bind7, SYSDATE, NULL, :bind8
		)",
		array($tuple)
	);
	oci_commit($db_conn);
}

function getPostByUserIDQuery($user_id)
{
    return "SELECT * FROM Post WHERE user_id = '" . $user_id . "'";
}

function getDeclinePostQuery($post_id)
{
    return "UPDATE Post SET status = 'Cancelled' WHERE post_id = '" . $post_id . "'";
}

// ==============================
// profile.php queries
// ==============================

function updateProfile($user_id, $user_name, $country, $city, $age, $gender, $bio) 
{
    global $db_conn;
    $SQL = "UPDATE Users
            SET name = '$user_name', country = '$country', city = '$city', age = '$age', gender = '$gender', bio = '$bio'
            WHERE user_id = '$user_id'";
    executePlainSQL($SQL);
    oci_commit($db_conn);
}

function getProfileByUserQuery($user_id)
{
    return "SELECT U.*, PPM.mode_name
            FROM Users U
            JOIN PreferredPracticeMode PPM ON U.user_id = PPM.user_id 
            WHERE U.user_id = '" . $user_id . "'";
}

// ==============================
// admin-dashboard.php queries
// ==============================

// Nested Aggregation with Group By
// find the country with the highest average review rating
function getCountryReviewStatsWithGlobalAvgComparisonQuery()
{
    return "SELECT
                country,
                avg_rating,
                overall_stats.overall_avg,
                overall_stats.global_min,
                overall_stats.global_max
            FROM (
                SELECT u.country, AVG(r.rating) AS avg_rating
                FROM Review r
                JOIN Users u ON r.reviewee_id = u.user_id
                GROUP BY u.country
            ) country_avg
            CROSS JOIN (
                SELECT
                    AVG(avg_rating) AS overall_avg,
                    MIN(avg_rating) AS global_min,
                    MAX(avg_rating) AS global_max
                FROM (
                    SELECT u.country, AVG(r.rating) AS avg_rating
                    FROM Review r
                    JOIN Users u ON r.reviewee_id = u.user_id
                    GROUP BY u.country
                )
            ) overall_stats
            ORDER BY country";
}

// Aggregation with GROUP BY
function getAcceptedRequestByAgeGroupQuery()
{
    return "SELECT
            age_group_start,
            accepted_count,
            total_count,
            ROUND(accepted_count * 1.0 / total_count, 2) AS acceptance_rate
            FROM (
                SELECT
                    FLOOR(u.age / 10) * 10 AS age_group_start,
                    COUNT(CASE WHEN r.status = 'Accepted' THEN 1 END) AS accepted_count,
                    COUNT(*) AS total_count
                FROM Request r
                JOIN Users u ON r.user_id = u.user_id
                WHERE u.age IS NOT NULL
                GROUP BY FLOOR(u.age / 10)
            )
            ORDER BY age_group_start";
}

// Aggregation with HAVING
function getRevieweeLessThanRatingQuery($rating)
{
    $rating = (int)$rating;
    return "SELECT 
                R.reviewee_id,
                Reviewee.name AS reviewee_name,
                EP.user1_id AS reviewer_id,
                Reviewer.name AS reviewer_name,
                R.rating,
                DBMS_LOB.SUBSTR(R.review_comment, 4000, 1) AS review_comment,
                R.reviewed_at
            FROM Review R
            JOIN ExchangePair EP ON R.pair_id = EP.pair_id
            JOIN Users Reviewee ON R.reviewee_id = Reviewee.user_id
            JOIN Users Reviewer ON EP.user1_id = Reviewer.user_id
            WHERE EP.user2_id = R.reviewee_id
            AND R.reviewee_id IN (
                SELECT R2.reviewee_id
                FROM Review R2
                GROUP BY R2.reviewee_id
                HAVING AVG(R2.rating) < $rating
            )
            
            UNION
            
            SELECT 
                R.reviewee_id,
                Reviewee.name AS reviewee_name,
                EP.user2_id AS reviewer_id,
                Reviewer.name AS reviewer_name,
                R.rating,
                DBMS_LOB.SUBSTR(R.review_comment, 4000, 1) AS review_comment,
                R.reviewed_at
            FROM Review R
            JOIN ExchangePair EP ON R.pair_id = EP.pair_id
            JOIN Users Reviewee ON R.reviewee_id = Reviewee.user_id
            JOIN Users Reviewer ON EP.user2_id = Reviewer.user_id
            WHERE EP.user1_id = R.reviewee_id
            AND R.reviewee_id IN (
                SELECT R2.reviewee_id
                FROM Review R2
                GROUP BY R2.reviewee_id
                HAVING AVG(R2.rating) < $rating
            )
            ORDER BY reviewee_id, reviewed_at DESC";
}

// Division
function getUserPreferredAllPracticeModeQuery()
{
    return "SELECT COUNT(*) AS user_count
            FROM Users u
            WHERE NOT EXISTS (
                SELECT pm.mode_name
                FROM PracticeMode pm
                MINUS
                SELECT ppm.mode_name
                FROM PreferredPracticeMode ppm
                WHERE ppm.user_id = u.user_id
            )";
}

// Division
function countUsersWithExactModesQuery($countModes, $modes)
{
    return "SELECT COUNT(*) AS user_count
            FROM (
                SELECT user_id
                FROM PreferredPracticeMode
                GROUP BY user_id
                HAVING 
                    COUNT(DISTINCT mode_name) = $countModes
                    AND COUNT(DISTINCT CASE WHEN mode_name IN ($modes) THEN mode_name END) = $countModes
            ) subquery";
}

// ==============================
// admin-management.php queries
// ==============================

function getReviewTemplateQuery()
{
    return "SELECT * FROM ReviewTemplate ORDER BY rating ASC";
}

function udpateReviewTemplateQuery($rating, $comment_template)
{
    return "UPDATE ReviewTemplate SET comment_template = '" . $comment_template . "' WHERE rating = '" . $rating . "'";
}

function deleteReviewTemplateByRatingQuery($rating)
{
    return "DELETE FROM ReviewTemplate WHERE rating = '" . $rating . "'";
}

// PRINT STATEMENTS START HERE

function printUsers()
{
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
	$result = executePlainSQL("SELECT * FROM $table ORDER BY user_id ASC");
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
    echo "<hr />";
}


function printRequestJoinPostPairUser()
{
    global $db_conn;

    $result = executePlainSQL("
        SELECT R.request_id, R.user_id AS requester_id, R.content AS request_content, R.availability AS request_availability, R.status AS request_status, R.requested_at,
               P.post_id, P.user_id AS poster_id, P.content AS post_content, P.availability AS post_availability, P.status AS post_status,
               U.name AS Poster
        FROM Request R
        JOIN Post P ON R.post_id = P.post_id
        JOIN Users U ON P.user_id = U.user_id
        ORDER BY R.request_id DESC
    ");

    echo "<table class='table table-bordered'>";
    echo "<thead><tr>
            <th>Request ID</th>
            <th>Requester</th>
            <th>Request Content</th>
            <th>Request Availability</th>
            <th>Request Status</th>
            <th>Requested At</th>
            <th>Post ID</th>
            <th>Post Content</th>
            <th>Post Availability</th>
            <th>Post Status</th>
            <th>Poster Name</th>
          </tr></thead>";
    echo "<tbody>";

    while ($row = OCI_Fetch_Array($result, OCI_ASSOC + OCI_RETURN_LOBS)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['REQUEST_ID']) . "</td>";
        echo "<td>" . htmlspecialchars($row['REQUESTER_ID']) . "</td>";
        echo "<td>" . nl2br(htmlspecialchars($row['REQUEST_CONTENT'])) . "</td>";
        echo "<td>" . nl2br(htmlspecialchars($row['REQUEST_AVAILABILITY'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['REQUEST_STATUS']) . "</td>";
        echo "<td>" . htmlspecialchars($row['REQUESTED_AT']) . "</td>";
        echo "<td>" . htmlspecialchars($row['POST_ID']) . "</td>";
        echo "<td>" . nl2br(htmlspecialchars($row['POST_CONTENT'])) . "</td>";
        echo "<td>" . nl2br(htmlspecialchars($row['POST_AVAILABILITY'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['POST_STATUS']) . "</td>";
        echo "<td>" . htmlspecialchars($row['POSTER']) . "</td>";
        echo "</tr>";
    }

    echo "</tbody></table>";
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
	$result = executePlainSQL("SELECT * FROM ExchangePair ORDER BY pair_id ASC");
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
	$result = executePlainSQL("SELECT * FROM UserPair ORDER BY pair_id");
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
{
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
