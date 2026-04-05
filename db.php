<?php
$conn = new mysqli("localhost", "root", "", "staarrdec");
if ($conn->connect_error) die("DB Error");
session_start();
?>