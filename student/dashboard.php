<?php include("../config/db.php"); 
// only student can access
if($_SESSION['role']!='student') die("Access denied"); 
include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container mt-4 text-center">
    <h2 class="mb-4 text-primary">🎓 Student Dashboard</h2>

    <!-- search course -->
    <div class="mb-4">
        <h4>Search Course</h4>
        <input id="search" class="form-control w-50 mx-auto" placeholder="Type course name...">
        <div id="result" class="mt-3 text-success"></div>
    </div>

    <!-- list all courses -->
    <h4 class="mb-3">Available Courses</h4>
    <table class="table table-bordered table-striped w-75 mx-auto text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>Course</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $res=$conn->query("SELECT * FROM courses");
        while($row=$res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['course_name']}</td>
                    <td><a href='register_course.php?id={$row['id']}' class='btn btn-success btn-sm'>Register</a></td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<script>
// ajax search course
document.getElementById("search").addEventListener("keyup", function(){
    let keyword = this.value.trim();
    if(keyword.length > 0){
        fetch("../ajax/search_course.php?q=" + keyword)
        .then(res => res.text())
        .then(data => document.getElementById("result").innerHTML = data);
    } else {
        // clear result if empty
        document.getElementById("result").innerHTML = "";
    }
});
</script>

<?php include("../includes/footer.php"); ?>
