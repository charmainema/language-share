<?php
include_once(__DIR__ . '/../includes/db-connection.php');
connectToDB();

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

// Aggregation with Having
// get TOP user by their review ratings
function aggregateUserAge($lower_bound)
{
	return  "SELECT user_id, name, AVG(rating)
            FROM Review
			JOIN Users ON Review.reviewee_id = Users.user_id
            GROUP BY user_id
            HAVING AVG(rating) >= '" . $lower_bound . "'";
}

// ==============================
// quiz.php queries
// ==============================

// Division
// find how many users participate more than one languages (e.g. bilingual) 
// TODO
// the below query is a previous query to be overwritten
function dividedReviewRating($language_of_interest)
{
	return  "SELECT language, grade
            FROM QuizResult
            WHERE grade > ALL (SELECT grade
							FROM QuizResult
							WHERE language = '" . $language_of_interest . "')";
}

// ==============================
// review.php queries
// ==============================

// Aggregation with Group By
// review user rating by age group
function aggregateReviewRating()
{
	return  "SELECT age, AVG(rating)
            FROM Review
			JOIN Users ON Review.reviewee_id = Users.user_id
            GROUP BY age";
}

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

function deleteExchangePair($user1_id, $user2_id)
{
	return "DELETE FROM ExchangePair
			WHERE (user1_id = '$user1_id' AND user2_id = '$user2_id') OR
				  (user1_id = '$user2_id' AND user2_id = '$user1_id')";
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


function getPartnerByUserIDQuery($user_id)
{
    return "SELECT U.*, EP.pair_id, P.teaching_language, P.learning_language, UTZ.time_zone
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
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user1_id = '$user_id' AND U.user_id = EP.user2_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}


function getSentOnlineSessionByUserIDQuery($user_id)
{
    return "SELECT OS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN OnlineSession OS ON EP.pair_id = OS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user1_id = '$user_id' AND U.user_id = EP.user2_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}

function getSentTextSessionByUserIDQuery($user_id)
{
    return "SELECT TS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN TextSession TS ON EP.pair_id = TS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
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

function insertInPersonSession($pair_id, $time, $address)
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
        ":bind5" => 'null',
        ":bind6" => 'null',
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

function insetTextSession($pair_id, $time, $record)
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
        ":bind2" => $user_id,
        ":bind3" => $availability,
        ":bind4" => $learningLang,
        ":bind5" => $teachingLang,
        ":bind6" => $content
    );

    executeBoundSQL(
        "INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at)
         VALUES (:bind1, :bind2, :bind3, :bind4, :bind5, :bind6, SYSDATE)",
        array($tuple)
    );
    oci_commit($db_conn);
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

// Demo-ing the Query: Aggregation with GROUP BY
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

// Demo-ing the Query: Aggregation with HAVING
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


// ==============================
// admin-management.php queries
// ==============================

function getReviewTemplateQuery()
{
    return "SELECT * FROM ReviewTemplate ORDER BY rating ASC";
}

?>

<?php
include_once(__DIR__ . '/../includes/db-connection.php');
connectToDB();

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

// Aggregation with Having
// get TOP user by their review ratings
function aggregateUserAge($lower_bound)
{
	return  "SELECT user_id, name, AVG(rating)
            FROM Review
			JOIN Users ON Review.reviewee_id = Users.user_id
            GROUP BY user_id
            HAVING AVG(rating) >= '" . $lower_bound . "'";
}

// ==============================
// quiz.php queries
// ==============================

// Division
// find how many users participate more than one languages (e.g. bilingual) 
// TODO
// the below query is a previous query to be overwritten
function dividedReviewRating($language_of_interest)
{
	return  "SELECT language, grade
            FROM QuizResult
            WHERE grade > ALL (SELECT grade
							FROM QuizResult
							WHERE language = '" . $language_of_interest . "')";
}

// ==============================
// review.php queries
// ==============================

// Aggregation with Group By
// review user rating by age group
function aggregateReviewRating()
{
	return  "SELECT age, AVG(rating)
            FROM Review
			JOIN Users ON Review.reviewee_id = Users.user_id
            GROUP BY age";
}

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

function deleteExchangePair($user1_id, $user2_id)
{
	return "DELETE FROM ExchangePair
			WHERE (user1_id = '$user1_id' AND user2_id = '$user2_id') OR
				  (user1_id = '$user2_id' AND user2_id = '$user1_id')";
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


function getPartnerByUserIDQuery($user_id)
{
    return "SELECT U.*, EP.pair_id, P.teaching_language, P.learning_language, UTZ.time_zone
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
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user1_id = '$user_id' AND U.user_id = EP.user2_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}


function getSentOnlineSessionByUserIDQuery($user_id)
{
    return "SELECT OS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN OnlineSession OS ON EP.pair_id = OS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
            JOIN Users U2 ON U2.user_id = EP.user2_id
            JOIN Users U ON EP.user1_id = '$user_id' AND U.user_id = EP.user2_id
            LEFT JOIN UserTimeZone UTZ ON UTZ.country = U.country AND UTZ.city = U.city";
}

function getSentTextSessionByUserIDQuery($user_id)
{
    return "SELECT TS.*, U2.name, UTZ.time_zone
            FROM ExchangePair EP
            JOIN TextSession TS ON EP.pair_id = TS.pair_id
            JOIN Post P ON EP.pair_id = P.pair_id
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

function insertInPersonSession($pair_id, $time, $address)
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
        ":bind5" => 'null',
        ":bind6" => 'null',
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

function insetTextSession($pair_id, $time, $record)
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
        ":bind2" => $user_id,
        ":bind3" => $availability,
        ":bind4" => $learningLang,
        ":bind5" => $teachingLang,
        ":bind6" => $content
    );

    executeBoundSQL(
        "INSERT INTO Post (post_id, user_id, availability, learning_language, teaching_language, content, created_at)
         VALUES (:bind1, :bind2, :bind3, :bind4, :bind5, :bind6, SYSDATE)",
        array($tuple)
    );
    oci_commit($db_conn);
}


// ==============================
// profile.php queries
// ==============================

function updateProfile($user_id, $user_name, $country, $city, $age, $gender, $bio) {
    global $db_conn;

    $SQL = "UPDATE Users
            SET name = '$user_name', country = '$country', city = '$city', age = '$age', gender = '$gender', bio = '$bio'
            WHERE user_id = '$user_id'";
    
    executePlainSQL($SQL);
    oci_commit($db_conn);
}


// ==============================
// admin.php queries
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

// Demo-ing the Query: Aggregation with GROUP BY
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

// Demo-ing the Query: Aggregation with HAVING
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







?>
