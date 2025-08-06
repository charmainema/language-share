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
        [null,       'U003', 'Weekends', 'French',  'English', "Can teach English on weekends, learning French.", '2025-07-02', null,       'Open'],
        ['U003U004', 'U004', 'Mornings', 'Mandarin','English', "Serious learner looking for native Mandarin speakers.", '2025-07-03', '2025-07-17', 'Accepted'],
        ['U001U005', 'U005', 'Flexible', 'Japanese','English', "Beginner looking for Japanese speaking partner.", '2025-07-04', '2025-07-19', 'Accepted'],
        [null,       'U006', 'Evenings', 'Mandarin', 'French', "Native Spanish speaker offering conversation practice.", '2025-07-05', null,       'Open'],
        [null,       'U007', 'Mornings', 'English', 'French', "Native French speaker offering conversation practice.", '2025-07-06', null,       'Open'],
        [null,       'U008', 'Weekends', 'English', 'Filipino', "Native Filipino speaker offering conversation practice.", '2025-07-06', null,       'Open'],
        [null,       'U009', 'Weekends', 'Korean', 'English', "Fluent in English, looking for Korean speakers.", '2025-07-07', null,       'Cancelled'],
        [null,       'U026', 'Evenings', 'French', 'Spanish', "Looking for Spanish speakers who want to learn French.", '2025-07-08', null,       'Open'],
        [null,       'U030', 'Flexible', 'English', 'Mandarin', "Native English speaker wanting to learn Mandarin.", '2025-07-09', null,       'Open']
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
	// request_id, user_id, post_id, content, availability, status, requested_at
    $requests = [
        ['R001', 'U001', '3', "Hi Diana, I'd like to practice Mandarin next week.", 'Weekdays after 6 PM', 'Pending', '2025-07-10'],
        ['R002', 'U001', '4', "Hi Eve, your Japanese post looks interesting!", 'Weekends', 'Accepted', '2025-07-12'],
        ['R003', 'U002', '5', "Hi Alice, I can help you with English.", 'Evenings', 'Declined', '2025-07-13'],
        ['R004', 'U002', '2', "Hey Charlie, let's practice French this weekend.", 'Weekends', 'Pending', '2025-07-14'],
        ['R005', 'U003', '1', "Bob, I'm free evenings to practice Spanish.", 'Evenings', 'Accepted', '2025-07-14'],
        ['R006', 'U003', '4', "Eve, let's meet and practice.", 'Flexible', 'Declined', '2025-07-15'],
        ['R007', 'U004', '5', "Alice, interested in language exchange.", 'Evenings', 'Pending', '2025-07-15'],
        ['R008', 'U004', '1', "Bob, your Spanish looks great.", 'Evenings', 'Accepted', '2025-07-16'],
        ['R009', 'U005', '2', "Charlie, can we meet on the weekend?", 'Weekends', 'Declined', '2025-07-17'],
        ['R010', 'U005', '3', "Peter, let's meet this Tuesday or Wednesday.", 'Mornings', 'Accepted', '2025-07-18'],
        ['R010', 'U006', '6', "Ryan, I'd love to practice Japanese with you.", 'Weekends', 'Accepted', '2025-07-18'],
        ['R010', 'U006', '6', "Naomi, your post caught my attention, want to partner up?", 'Weekends', 'Declined', '2025-07-19'],
        ['R010', 'U007', '7', "Zoe, would love to learn Korean from you.", 'Mornings', 'Accepted', '2025-07-20'],
        ['R010', 'U007', '7', "Ethan, interested in exchange with you.", 'Mornings', 'Accepted', '2025-07-21'],
        ['R010', 'U008', '8', "Mia, I'd love to practice French with you.", 'Evenings', 'Accepted', '2025-07-21'],
        ['R010', 'U008', '8', "Diana, I can help you with Spanish.", 'Evenings', 'Declined', '2025-07-22'],
        ['R010', 'U009', '9', "Bob, which days work best for you?", 'Flexible', 'Pending', '2025-07-23'],
        ['R010', 'U026', '10', "James, let's practice together.", 'Afternoons', 'Accepted', '2025-07-24'],
        ['R010', 'U026', '11', "Jack, it would be great to practice with you.", 'Afternoons', 'Accepted', '2025-07-24'],
        ['R010', 'U030', '12', "Janet, are you also free on mornings?", 'Mornings', 'Pending', '2025-07-25']
    ];
    foreach ($requests as $r) {
        $escapedContent = str_replace("'", "''", $r[3]); 
        $sql = "INSERT INTO Request (request_id, user_id, post_id, content, availability, status, requested_at) VALUES (
            '{$r[0]}', '{$r[1]}', '{$r[2]}', '{$escapedContent}', '{$r[4]}', '{$r[5]}', DATE '{$r[6]}'
        )";
        executePlainSQL($sql);
    }
    oci_commit($db_conn);
    echo "<br>Inserted sample Request records<br>";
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
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U003', 'In-Person')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U004', 'Text')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U005', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U006', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U007', 'Online')");
    executePlainSQL("INSERT INTO PreferredPracticeMode (user_id, mode_name) VALUES ('U008', 'Text')");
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
        ["U026U030", "U030", "2025-08-11", 4, "Learned lots from them."],;
    ]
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


?>
