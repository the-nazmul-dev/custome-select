<?php

$mysqli = new mysqli("localhost", "root", "", "database");
if ($mysqli->connect_error) {
    die("Database Connection Error: " . htmlspecialchars($mysqli->connect_error));
}