<?php

include_once "conn.php";

$query =
 "DELETE FROM student WHERE nim = '567890123456789'";

$mysqli->execute_query($query);