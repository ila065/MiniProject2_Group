<?php 
include("../config/db.php"); // connect to database
include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container mt-5 text-center">
  <h2 class="mb-4 text-primary">➕ Add Course</h2>
  
  <!-- form to add new course -->
  <form method="POST" class="w-50 mx-auto">
    <input name="name" class="form-control mb-3" placeholder="Course Name" required>
    <input name="code" class="form-control mb-3" placeholder="Course Code" required>
    <button name="add" class="btn btn-success w-100">Add Course</button>
  </form>

  <!-- back to dashboard -->
  <a href="dashboard.php" class="btn btn-secondary mt-3">⬅ Back</a>

  <?php
  // process add course
  if(isset($_POST['add'])){
      $stmt=$conn->prepare("INSERT INTO courses(course_name,course_code) VALUES(?,?)");
      $stmt->bind_param("ss", $_POST['name'], $_POST['code']);
      if($stmt->execute()){
          echo "<div class='alert alert-success mt-3'>✅ Course Added</div>";
      } else {
          echo "<div class='alert alert-danger mt-3'>❌ Error adding course</div>";
      }
  }
  ?>
</div>

<?php include("../includes/footer.php"); ?>

