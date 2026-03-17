<?php
session_start();

$mongoManager = new MongoDB\Driver\Manager(
    "mongodb://supportUser:securePass123@localhost:27017"
);

$dbName            = 'cs306';
$usersCollection   = "$dbName.users";
$ticketsCollection = "$dbName.tickets";
?>
