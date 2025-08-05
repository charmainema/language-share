<?php
include_once(__DIR__ . '/../includes/db-connection.php');
connectToDB();



function insertUsersData()
{
	global $db_conn;
	$users = [
        ['admin', 'Admin', 'admin@example.com', 'Canada', 'Vancouver', 27, 'F', 'Bio of Admin'],
		['U001', 'Alice', 'alice@example.com', 'Canada', 'Vancouver', 25, 'F', 'Bio of Alice'],
		['U002', 'Bob', 'bob@example.com', 'Canada', 'Winnipeg', 30, 'M', 'Bio of Bob'],
		['U003', 'Charlie', 'charlie@example.com', 'Canada', 'Calgary', 28, 'M', 'Bio of Charlie'],
		['U004', 'Diana', 'diana@example.com', 'Japan', 'Kyoto', 29, 'F', 'Bio of Diana'],
		['U005', 'Eve', 'eve@example.com', 'France', 'Lyon', 27, 'F', 'Bio of Eve']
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
		['France', 'Lyon', 'Europe/Paris']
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
        [null,       'U003', 'Weekends', 'French',  'English', "Can teach English on weekends, learning French.", '2025-07-02', null,       'Open'],
        ['U003U004', 'U004', 'Mornings', 'Mandarin','English', "Serious learner looking for native Mandarin speakers.", '2025-07-03', '2025-07-17', 'Accepted'],
        ['U001U005', 'U005', 'Flexible', 'Japanese','English', "Beginner looking for Japanese speaking partner.", '2025-07-04', '2025-07-19', 'Accepted'],
        [null,       'U001', 'Evenings', 'English', 'Spanish', "Native Spanish speaker offering conversation practice.", '2025-07-05', null,       'Open'],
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
        ['U001U002', 'U001', 'U002'],
        ['U003U004', 'U003', 'U004'],
        ['U001U005', 'U001', 'U005'],
        ['U002U005', 'U002', 'U005'],
        ['U001U003', 'U003', 'U001']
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
        ['U003', 'U003U004'],
        ['U004', 'U003U004'],
        ['U001', 'U001U005'],
        ['U005', 'U001U005'],
        ['U002', 'U002U005'],
        ['U005', 'U002U005'],
        ['U001', 'U001U003'],
        ['U003', 'U001U003']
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
    // pair_id, reviewee_id, reviewed_at, rating, review_comment
    $reviews = [
        ["U001U002", "U001", "2025-07-20", 5, "Very helpful and patient."],
        ["U001U002", "U002", "2025-07-21", 4, "Enjoyed the chat!"],
        ["U001U003", "U001", "2025-07-22", 4, "Great grammar tips."],
        ["U001U003", "U003", "2025-07-23", 5, "Super friendly partner."],
        ["U001U004", "U001", "2025-07-24", 5, "Fun discussion topics."],
        ["U001U004", "U004", "2025-07-25", 4, "Easy to understand."],
        ["U001U005", "U001", "2025-07-26", 3, "Could be more focused."],
        ["U001U005", "U005", "2025-07-27", 5, "Good energy and clear speech."],
        ["U002U003", "U002", "2025-07-28", 5, "Very engaging partner."],
        ["U002U003", "U003", "2025-07-29", 4, "Nice flow of conversation."],
        ["U002U004", "U002", "2025-07-30", 3, "Spoke too fast at times."],
        ["U002U004", "U004", "2025-07-31", 4, "Interesting stories shared."],
        ["U002U005", "U002", "2025-08-01", 4, "Great attitude!"],
        ["U002U005", "U005", "2025-08-02", 5, "Very helpful and kind."],
        ["U003U004", "U003", "2025-08-03", 5, "Excellent pronunciation help."],
        ["U003U004", "U004", "2025-08-04", 5, "Enjoyed learning from you."],
        ["U003U005", "U003", "2025-08-01", 4, "Relaxed but productive."],
        ["U003U005", "U005", "2025-08-02", 3, "Could speak more clearly."],
        ["U004U005", "U004", "2025-08-03", 4, "Nice chat!"],
        ["U004U005", "U005", "2025-08-04", 4, "Helpful with corrections."]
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
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'EP001', '1', TIMESTAMP '2025-07-20 10:00:00 +00:00', 'Hola, soy Carlos')");
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'EP002', '0', TIMESTAMP '2025-07-21 15:30:00 +08:00', 'Bonjour, je m''appelle Marie')");
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'EP003', '1', TIMESTAMP '2025-07-22 09:45:00 -07:00', 'こんにちは')");
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'EP004', '0', TIMESTAMP '2025-07-23 20:15:00 +01:00', '안녕하세요')");
	executePlainSQL("INSERT INTO TextSession VALUES (TextSession_seq.NEXTVAL, 'EP005', '1', TIMESTAMP '2025-07-24 18:00:00 +09:00', 'Hallo, ich heiße Anna')");
	oci_commit($db_conn);
}

function insertOnlineSessionData()
{
	global $db_conn;
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'PAIR_A', '1', SYSTIMESTAMP, 'https://link1.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'PAIR_B', '0', SYSTIMESTAMP, 'https://link2.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'PAIR_C', '1', SYSTIMESTAMP, 'https://link3.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'PAIR_D', '0', SYSTIMESTAMP, 'https://link4.com')");
	executePlainSQL("INSERT INTO OnlineSession VALUES (OnlineSession_seq.NEXTVAL, 'PAIR_E', '1', SYSTIMESTAMP, 'https://link5.com')");
	oci_commit($db_conn);
}

function insertInPersonSessionData()
{
    global $db_conn;
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'U001U005', '0', TIMESTAMP '2025-07-20 10:00:00 +00:00', 'Canada', 'Vancouver', '123 West St.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'EP001', '1', TIMESTAMP '2025-07-20 10:00:00 +00:00', 'Canada', 'Vancouver', '123 West St.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'EP002', '0', TIMESTAMP '2025-07-21 14:30:00 -07:00', 'USA', 'Seattle', '456 East Ave.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'EP003', '1', TIMESTAMP '2025-07-22 09:15:00 +08:00', 'China', 'Beijing', '789 Central Rd.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'EP004', '0', TIMESTAMP '2025-07-23 19:45:00 +01:00', 'UK', 'London', '101 North St.')");
    executePlainSQL("INSERT INTO InPersonSession VALUES (InPersonSession_seq.NEXTVAL, 'EP005', '1', TIMESTAMP '2025-07-24 18:00:00 +09:00', 'Japan', 'Tokyo', '202 South Blvd.')");
    oci_commit($db_conn);
}



?>
