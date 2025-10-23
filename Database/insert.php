<?php

include_once "conn.php";

$query =
 "INSERT INTO student VALUES('567890123456789', 'Bimbim', 'PTI')";

$mysqli->execute_query($query);