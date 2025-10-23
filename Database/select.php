<?php

include_once "conn.php";

$query = $mysqli->query("SELECT * FROM student");

echo "<br>";


//echo $query->num_rows;

// Object-oriented style


// while ($row = $query->fetch_array(MYSQLI_BOTH)) {
//     // Can use indexed array only
//     // echo $row[0], $row[1], $row[2];

//     // Cannot use associative array
//     echo $row['nim'], $row['nama'], $row['prodi'];
// }


while ($row = $query->fetch_object()) {
    echo $row->nim, "\t", $row->nama, "\t", $row->prodi, "<br>";
}