<?php
include_once(__DIR__ . '/../includes/db-connection.php');
connectToDB();

// ==============================
// sign-up.php SQL queries
// ==============================

function getUserCountQueryByUserID($user_id)
{
	return "SELECT COUNT(*) FROM Users WHERE user_id = '" . $user_id . "'";
}

function getUserCountQueryByEmail($email)
{
	return "SELECT COUNT(*) FROM Users WHERE email = '" . $email . "'";
}


// ==============================
// login-in.php SQL queries
// ==============================

function getUserCountQueryByUserIDAndEmail($user_id, $email)
{
	return "SELECT COUNT(*) FROM Users WHERE user_id = '" . $user_id . "' AND email = '" . $email . "'";
}


// ==============================
// search.php SQL queries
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
// request.php SQL queries
// ==============================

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


?>
