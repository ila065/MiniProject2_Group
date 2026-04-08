<?php 
include("../config/db.php"); // connect to database

$q = $_GET['q']; // get search keyword from input
$search = "%$q%"; // add wildcard for LIKE query

// prepare query to find course name
$stmt=$conn->prepare("SELECT * FROM courses WHERE course_name LIKE ?");
$stmt->bind_param("s",$search);
$stmt->execute();

$res=$stmt->get_result();

// show all matched courses
while($row=$res->fetch_assoc()){
    echo $row['course_name'] . "<br>";
}
?>
