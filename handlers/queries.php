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
// login-in.php queries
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

// ==============================
// registration.php queries
// ==============================

// Aggregated HAVING
function aggregateUserAge($minimum)
{
	return  "SELECT city, AVG(age)
            FROM Users
            GROUP BY city
            HAVING AVG(age) >= '" . $minimum . "'";
}

// ==============================
// quiz.php queries
// ==============================

// Division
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

// Aggregated GROUP BY
function aggregateReviewRating($user_id)
{
	return  "SELECT user_id, AVG(rating)
            FROM Review
            GROUP BY user_id
            WHERE reviewee_id = '" . $user_id . "'";
}

// Aggregated GROUP BY
function aggregateReviewRating($user_id)
{
	return  "SELECT R.user_id, AVG(rating)
            FROM Review R
            GROUP BY R.user_id
            WHERE reviewee_id = '" . $user_id . "'";
}

// TODO: nested aggregation!!

?>
