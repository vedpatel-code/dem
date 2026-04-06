<!-- <?php
$con = mysqli_connect("localhost","root","","avanger");

$search = "";

if(isset($_POST['search'])){
    $search = $_POST['search'];
}

$query = "SELECT * FROM student_info 
          WHERE RollNo LIKE '%$search%' 
          OR Name LIKE '%$search%' 
          OR City LIKE '%$search%'";

$result = mysqli_query($con, $query);

echo "<table class='table table-bordered table-hover'>
<tr class='table-dark'>
<th>Roll No</th>
<th>Name</th>
<th>Class</th>
<th>Division</th>
<th>City</th>
<th>Delete</th>
<th>Update</th>
<th>Result</th>
</tr>";

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>{$row['RollNo']}</td>
        <td>{$row['Name']}</td>
        <td>{$row['Class']}</td>
        <td>{$row['Division']}</td>
        <td>{$row['City']}</td>

        <td>
            <a href='delete.php?rollno={$row['RollNo']}' class='btn btn-danger btn-sm'>Delete</a>
        </td>

        <td>
            <a href='update.php?rollno={$row['RollNo']}' class='btn btn-warning btn-sm'>Update</a>
        </td>

        <td>
            <a href='result.php?rollno={$row['RollNo']}' class='btn btn-info btn-sm'>Result</a>
        </td>
    </tr>";
}

echo "</table>";
?> -->

<?php
$con = mysqli_connect("localhost","root","","avanger");

$search = "";

if(isset($_POST['search'])){
    $search = $_POST['search'];
}

$query = "SELECT * FROM student_info 
          WHERE RollNo LIKE '%$search%' 
          OR Name LIKE '%$search%' 
          OR City LIKE '%$search%'";

$result = mysqli_query($con, $query);

if(mysqli_num_rows($result) > 0){

    echo "<table class='table table-bordered table-hover'>
    <tr class='table-dark'>
    <th>Roll No</th>
    <th>Name</th>
    <th>Class</th>
    <th>Division</th>
    <th>City</th>
    <th>Delete</th>
    <th>Update</th>
    <th>Result</th>
    </tr>";

    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
            <td>{$row['RollNo']}</td>
            <td>{$row['Name']}</td>
            <td>{$row['Class']}</td>
            <td>{$row['Division']}</td>
            <td>{$row['City']}</td>

            <td>
                <a href='delete.php?rollno={$row['RollNo']}' class='btn btn-danger btn-sm'>Delete</a>
            </td>

            <td>
                <a href='update.php?rollno={$row['RollNo']}' class='btn btn-warning btn-sm'>Update</a>
            </td>

            <td>
                <a href='result.php?rollno={$row['RollNo']}' class='btn btn-info btn-sm'>Result</a>
            </td>
        </tr>";
    }

    echo "</table>";

} else {
    echo "<p>No records found</p>";
}
?>