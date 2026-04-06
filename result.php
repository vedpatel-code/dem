<?php
$con = mysqli_connect("localhost","root","","avanger");

$roll = $_GET['rollno'];

$result = mysqli_query($con,"SELECT * FROM student_info WHERE RollNo='$roll'");
$row = mysqli_fetch_assoc($result);

echo "<h2>Student Result</h2>";

echo "Roll No: " . $row['RollNo'] . "<br>";
echo "Name: " . $row['Name'] . "<br>";
echo "Class: " . $row['Class'] . "<br>";
echo "Division: " . $row['Division'] . "<br>";
echo "City: " . $row['City'] . "<br>";

// Example result (you can customize)
echo "<h3>Result: PASS ✅</h3>";
?>