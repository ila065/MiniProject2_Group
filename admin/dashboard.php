<?php 
include("../config/db.php"); // connect to database
if($_SESSION['role']!='admin') die("Access denied"); // only admin can access
include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container mt-4 text-center">
    <h2 class="mb-4 text-danger">🛠 Admin Dashboard</h2>
    <!-- link to add course page -->
    <a href="add_course.php" class="btn btn-primary mb-3">➕ Add Course</a>

    <!-- show all courses in table -->
    <table class="table table-bordered table-hover w-75 mx-auto text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $res = $conn->query("SELECT * FROM courses");
        while($row=$res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['course_name']}</td>
                    <!-- delete course button -->
                    <td><a href='delete_course.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a></td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>

