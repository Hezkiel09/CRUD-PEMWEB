<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "pemweb_pti_a256";
$port = 3306;
$mysqli = new mysqli($host, $user, $pass, $database, $port);

if ($mysqli->connect_errno){
    echo "ERROR: ", $mysqli->connect_error;
} else {
    echo "SUCCESS!!!!!!!!!!!!!!!";
}