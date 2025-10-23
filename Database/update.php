<?php

include_once "conn.php";

$query =
 "UPDATE student SET nama = 'ZIZI' WHERE nim = '567890123456789'";

$mysqli->execute_query($query);