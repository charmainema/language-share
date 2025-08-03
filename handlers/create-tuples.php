<?php
include_once(__DIR__ . '/../includes/db-connection.php');
connectToDB();



function insertUsersData()
{
	global $db_conn;
	executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
		('U001', 'Alice', 'alice@example.com', 'Canada', 'Vancouver', 25, 'F', 'Bio of Alice')");
	executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
		('U002', 'Bob', 'bob@example.com', 'Canada', 'Burnaby', 30, 'M', 'Bio of Bob')");
	executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
		('U003', 'Charlie', 'charlie@example.com', 'Canada', 'Richmond', 28, 'M', 'Bio of Charlie')");
	executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
		('U004', 'Diana', 'diana@example.com', 'Canada', 'Coquitlam', 29, 'F', 'Bio of Diana')");
	executePlainSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio) VALUES 
		('U005', 'Eve', 'eve@example.com', 'Canada', 'Surrey', 27, 'F', 'Bio of Eve')");
	oci_commit($db_conn);
}


function insertPostData()
{
	global $db_conn;
	executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
		VALUES ('P001', 'U002', 'Evenings', 'Spanish', 'English', 'Looking for Spanish speakers to exchange with.', DATE '2025-07-01', DATE '2025-07-12', 'Accepted')");
	executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
		VALUES ('P002', 'U003', 'Weekends', 'French', 'English', 'Can teach English on weekends, learning French.', DATE '2025-07-02', NULL, 'Open')");
	executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
		VALUES ('P003', 'U004', 'Mornings', 'Mandarin', 'English', 'Serious learner looking for native Mandarin speakers.', DATE '2025-07-03', DATE '2025-07-17', 'Accepted')");
	executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
		VALUES ('P004', 'U005', 'Flexible', 'Japanese', 'English', 'Beginner looking for Japanese speaking partner.', DATE '2025-07-04', DATE '2025-07-19', 'Accepted')");
	executePlainSQL("INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at, accepted_at, status)
		VALUES ('P005', 'U001', 'Evenings', 'English', 'Spanish', 'Native Spanish speaker offering conversation practice.', DATE '2025-07-05', NULL, 'Open')");
	echo "<br>Inserted sample Post records<br>";
	oci_commit($db_conn);
}


function insertRequestData()
{
    global $db_conn;
	// Request (request_id, user_id, post_id, content, availability, status, requested_at) 
    $requests = [
        ['R001', 'U001', 'P003', "Hi Diana, I'd like to practice Mandarin next week.", 'Weekdays after 6 PM', 'Pending', '2025-07-10'],
        ['R002', 'U001', 'P004', "Hi Eve, your Japanese post looks interesting!", 'Weekends', 'Accepted', '2025-07-12'],
        ['R003', 'U002', 'P005', "Hi Alice, I can help you with English.", 'Evenings', 'Declined', '2025-07-13'],
        ['R004', 'U002', 'P002', "Hey Charlie, let's practice French this weekend.", 'Weekends', 'Pending', '2025-07-14'],
        ['R005', 'U003', 'P001', "Bob, I'm free evenings to practice Spanish.", 'Evenings', 'Accepted', '2025-07-14'],
        ['R006', 'U003', 'P004', "Eve, let's meet and practice.", 'Flexible', 'Declined', '2025-07-15'],
        ['R007', 'U004', 'P005', "Alice, interested in language exchange.", 'Evenings', 'Pending', '2025-07-15'],
        ['R008', 'U004', 'P001', "Bob, your Spanish looks great.", 'Evenings', 'Accepted', '2025-07-16'],
        ['R009', 'U005', 'P002', "Charlie, can we meet on the weekend?", 'Weekends', 'Declined', '2025-07-17'],
        ['R010', 'U005', 'P003', "Diana, I'd love to practice Mandarin with you.", 'Mornings', 'Accepted', '2025-07-18'],
    ];
    foreach ($requests as $r) {
        $escapedContent = str_replace("'", "''", $r[3]); 
        $sql = "INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) VALUES (
            '{$r[0]}', '{$r[1]}', '{$r[2]}', '{$escapedContent}', '{$r[4]}', '{$r[5]}', DATE '{$r[6]}'
        )";
        executePlainSQL($sql);
    }
    oci_commit($db_conn);
    echo "<br>Inserted multiple sample Request records<br>";
}


function insertExchangePairData()
{
    global $db_conn;
    $exchangePairs = [
        ['EP001', 'U001', 'U002'],
        ['EP002', 'U003', 'U004'],
        ['EP003', 'U005', 'U001'],
        ['EP004', 'U002', 'U005'],
        ['EP005', 'U004', 'U003']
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
        ['U001', 'EP001'],
        ['U002', 'EP001'],
        ['U003', 'EP002'],
        ['U004', 'EP002'],
        ['U005', 'EP003']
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

function insertReviewData()
{
	global $db_conn;
    $reviews = [
		// Review (pair_id, reviewee_id, reviewed_at, rating, review_comment)
        // U001
        ["EP004", "U001", "2025-07-20", 5, "Very friendly and easy to talk to."],
        ["EP005", "U001", "2025-07-18", 3, "It was okay, but could be more prepared."],
        ["EP006", "U001", "2025-07-15", 4, "Solid conversation, a bit quiet."],
        ["EP007", "U001", "2025-07-10", 5, "Loved chatting with them!"],
        // U002
        ["EP008", "U002", "2025-07-22", 4, "Helpful with my pronunciation."],
        ["EP009", "U002", "2025-07-21", 5, "Super patient and encouraging."],
        ["EP010", "U002", "2025-07-19", 3, "Sometimes distracted but nice overall."],
        ["EP011", "U002", "2025-07-14", 5, "Best partner I’ve had!"],
        // U003
        ["EP012", "U003", "2025-07-22", 2, "Didn’t really engage much."],
        ["EP013", "U003", "2025-07-20", 3, "Average experience."],
        ["EP014", "U003", "2025-07-19", 4, "Better than last time!"],
        ["EP015", "U003", "2025-07-18", 5, "Surprisingly fun conversation."],
        // U004
        ["EP016", "U004", "2025-07-23", 1, "Did not show up again."],
        ["EP017", "U004", "2025-07-22", 3, "Better than before, but not great."],
        ["EP018", "U004", "2025-07-20", 4, "Finally on time, and helpful."],
        ["EP019", "U004", "2025-07-19", 2, "Didn’t listen much."],
        // U005
        ["EP020", "U005", "2025-07-22", 5, "Always a pleasure!"],
        ["EP021", "U005", "2025-07-21", 4, "Very understanding and kind."],
        ["EP022", "U005", "2025-07-20", 5, "Fantastic and fun partner."],
        ["EP023", "U005", "2025-07-18", 5, "One of the best conversations I’ve had."],
    ];
    foreach ($reviews as $r) {
        // Escape single quotes in comments
        $escapedComment = str_replace("'", "''", $r[4]);

        $sql = "INSERT INTO Review (pair_id, reviewee_id, reviewed_at, rating, review_comment) VALUES (
            '{$r[0]}', '{$r[1]}', DATE '{$r[2]}', {$r[3]}, '{$escapedComment}')";
        executePlainSQL($sql);
    }
    oci_commit($db_conn);
    echo "<br>Inserted sample Review records<br>";
}



function insertTextSessionData() {
	global $db_conn;
	executePlainSQL("INSERT INTO TextSession VALUES ('TS001', 'EP001', '1', TIMESTAMP '2025-07-20 10:00:00 +00:00', 'Hola, soy Carlos')");
	executePlainSQL("INSERT INTO TextSession VALUES ('TS002', 'EP002', '0', TIMESTAMP '2025-07-21 15:30:00 +08:00', 'Bonjour, je m''appelle Marie')");
	executePlainSQL("INSERT INTO TextSession VALUES ('TS003', 'EP003', '1', TIMESTAMP '2025-07-22 09:45:00 -07:00', 'こんにちは')");
	executePlainSQL("INSERT INTO TextSession VALUES ('TS004', 'EP004', '0', TIMESTAMP '2025-07-23 20:15:00 +01:00', '안녕하세요')");
	executePlainSQL("INSERT INTO TextSession VALUES ('TS005', 'EP005', '1', TIMESTAMP '2025-07-24 18:00:00 +09:00', 'Hallo, ich heiße Anna')");
	oci_commit($db_conn);
}

function insertOnlineSessionData()
{
	global $db_conn;
	executePlainSQL("INSERT INTO OnlineSession VALUES ('SID001', 'PAIR_A', '1', SYSTIMESTAMP, 'https://link1.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES ('SID002', 'PAIR_B', '0', SYSTIMESTAMP, 'https://link2.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES ('SID003', 'PAIR_C', '1', SYSTIMESTAMP, 'https://link3.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES ('SID004', 'PAIR_D', '0', SYSTIMESTAMP, 'https://link4.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES ('SID005', 'PAIR_E', '1', SYSTIMESTAMP, 'https://link5.com')");
	oci_commit($db_conn);
}

function insertInPersonSessionData()
{
	global $db_conn;
	executePlainSQL("INSERT INTO InPersonSession VALUES ('IPS001', 'EP001', '1', TIMESTAMP '2025-07-20 10:00:00 +00:00', 'Canada', 'Vancouver', '123 West St.')");
	executePlainSQL("INSERT INTO InPersonSession VALUES ('IPS002', 'EP002', '0', TIMESTAMP '2025-07-21 14:30:00 -07:00', 'USA', 'Seattle', '456 East Ave.')");
	executePlainSQL("INSERT INTO InPersonSession VALUES ('IPS003', 'EP003', '1', TIMESTAMP '2025-07-22 09:15:00 +08:00', 'China', 'Beijing', '789 Central Rd.')");
	executePlainSQL("INSERT INTO InPersonSession VALUES ('IPS004', 'EP004', '0', TIMESTAMP '2025-07-23 19:45:00 +01:00', 'UK', 'London', '101 North St.')");
	executePlainSQL("INSERT INTO InPersonSession VALUES ('IPS005', 'EP005', '1', TIMESTAMP '2025-07-24 18:00:00 +09:00', 'Japan', 'Tokyo', '202 South Blvd.')");
	oci_commit($db_conn);
}


?>
