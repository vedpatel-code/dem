<?php
$con = mysqli_connect("localhost","root","","avanger");

$roll = $_GET['rollno'];

$query = "DELETE FROM student_info WHERE RollNo='$roll'";
mysqli_query($con,$query);

header("location:index.php");
?>