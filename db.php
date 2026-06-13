<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'organic_mart';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die('Database connection failed: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8');
