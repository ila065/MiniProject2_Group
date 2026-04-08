<?php 
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

$user=$_SESSION['user_id'];
$course=$_GET['id'];

// check if already registered
$stmt=$conn->prepare("SELECT * FROM registrations WHERE user_id=? AND course_id=?");
$stmt->bind_param("ii",$user,$course);
$stmt->execute();

echo "<div class='container mt-5 text-center'>";
if($stmt->get_result()->num_rows>0){
    // show error if duplicate
    echo "<div class='alert alert-danger'>❌ Already Registered</div>";
}else{
    // insert new registration
    $stmt=$conn->prepare("INSERT INTO registrations(user_id,course_id) VALUES(?,?)");
    $stmt->bind_param("ii",$user,$course);
    $stmt->execute();

    echo "<div class='alert alert-success'>✅ Registered Successfully</div>";
}
echo "<a href='dashboard.php' class='btn btn-secondary mt-3'>⬅ Back</a>";
echo "</div>";

include("../includes/footer.php");
?>

