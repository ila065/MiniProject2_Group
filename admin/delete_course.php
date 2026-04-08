<?php 
include("../config/db.php"); // connect to database

// delete course by id
$stmt=$conn->prepare("DELETE FROM courses WHERE id=?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();

// go back to dashboard after delete
header("Location: dashboard.php");
?>
