<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__.'/config/db.php';

echo "Connected to: {$db_name}<br>";

$r = mysqli_query($conn, "SHOW TABLES");
if ($r === false) { die(mysqli_error($conn)); }

while ($row = mysqli_fetch_row($r)) {
    echo $row[0]."<br>";
}
