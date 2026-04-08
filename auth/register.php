<?php include("../config/db.php"); ?>
<?php include("../includes/header.php"); ?>

<div class="container mt-5 text-center">
  <h2 class="mb-4 text-primary">📝 Register</h2>
  
  <!-- register form -->
  <form method="POST" class="w-50 mx-auto">
    <input name="username" class="form-control mb-3" placeholder="Username" required>
    <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
    <!-- choose role -->
    <select name="role" class="form-select mb-3" required>
      <option value="student">Student</option>
      <option value="admin">Admin</option>
    </select>
    <button name="register" class="btn btn-success w-100">Register</button>
  </form>

  <!-- link to login -->
  <p class="mt-3">👉 Already have account? <a href="login.php">Login here</a></p>

  <?php
  // process register
  if(isset($_POST['register'])){
      $username = $_POST['username'];
      $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $role = $_POST['role'];

      // insert new user
      $stmt = $conn->prepare("INSERT INTO users(username,password,role) VALUES(?,?,?)");
      $stmt->bind_param("sss", $username, $password, $role);

      if($stmt->execute()){
          echo "<div class='alert alert-success mt-3'>✅ Successfully Registered as $role!</div>";
      } else {
          echo "<div class='alert alert-danger mt-3'>❌ Error during registration</div>";
      }
  }
  ?>
</div>

<?php include("../includes/footer.php"); ?>
