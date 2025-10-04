<?php

$databaseHost = "localhost";
$databaseUser = "root";
$databasePassword = "";
$databaseName = "animal_db";

$databaseConnection = new mysqli($databaseHost, $databaseUser, $databasePassword, $databaseName);

if ($databaseConnection->connect_error) {
    die("Database Connection Failed: " . $databaseConnection->connect_error);
}

?>