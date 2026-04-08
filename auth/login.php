<?php include("../config/db.php"); ?>
<?php include("../includes/header.php"); ?>

<div class="container mt-5 text-center">
  <h2 class="mb-4 text-primary">🔑 Login</h2>
  
  <!-- login form -->
  <form method="POST" class="w-50 mx-auto">
    <input name="username" class="form-control mb-3" placeholder="Username" required>
    <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
    <button name="login" class="btn btn-success w-100">Login</button>
  </form>

  <!-- link to register page -->
  <p class="mt-3">Don't have account? <a href="register.php">Register</a></p>

  <?php
  // check login
  if(isset($_POST['login'])){
      // find user by username
      $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
      $stmt->bind_param("s", $_POST['username']);
      $stmt->execute();
      $res = $stmt->get_result()->fetch_assoc();

      // verify password
      if($res && password_verify($_POST['password'], $res['password'])){
          $_SESSION['user_id']=$res['id'];
          $_SESSION['role']=$res['role'];

          // redirect by role
          if($res['role']=='admin')
              header("Location: ../admin/dashboard.php");
          else
              header("Location: ../student/dashboard.php");
      } else {
          echo "<div class='alert alert-danger mt-3'>❌ Invalid login</div>";
      }
  }
  ?>
</div>

<?php include("../includes/footer.php"); ?>
