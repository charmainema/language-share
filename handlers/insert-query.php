<?php
include_once(__DIR__ . '/../includes/db-connection.php');
connectToDB();

function insertUser($alltuples)
{
    global $db_conn;
    executeBoundSQL("INSERT INTO Users (user_id, name, email, country, city, age, gender, bio)
						VALUES (:bind1, :bind2, :bind3, :bind4, :bind5, :bind6, :bind7, :bind8)
						", $alltuples);
    oci_commit($db_conn);
}


?>
