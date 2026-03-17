<?php
// MySQL connection for hospital_db
$mysqli = new mysqli(
    "localhost",      // host
    "root",   // username – you’ll fill this in
    "12121213",   // password – you’ll fill this in
    "hospital_db",    // database
    3306              // port
);

if ($mysqli->connect_error) {
    die("MySQL Connection failed: " . $mysqli->connect_error);
}
?>
