<?php
$con = mysqli_connect("localhost","root","","avanger");

$roll = $_GET['rollno'];

$result = mysqli_query($con,"SELECT * FROM student_info WHERE RollNo='$roll'");
$row = mysqli_fetch_assoc($result);

if(!$row){
    echo "
    <script>
        alert('❌ Invalid Roll Number! Student not found.');
        window.location.href='index.php';
    </script>
    ";
    exit();
}

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $class = $_POST['class'];
    $div = $_POST['division'];
    $city = $_POST['city'];

    $query = "UPDATE student_info 
              SET Name='$name', Class='$class', Division='$div', City='$city'
              WHERE RollNo='$roll'";
    mysqli_query($con,$query);

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #fbc2eb, #a6c1ee);
        }
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            max-width: 600px;
            margin: auto;
            margin-top: 50px;
        }
        h2 {
            color: #ff4b5c;
        }
        .btn-update {
            background-color: #ff4b5c;
            color: white;
        }
        .btn-update:hover {
            background-color: #ff1e3c;
            color: white;
        }
    </style>
</head>

<body>

<div class="form-box">

    <h2 class="text-center mb-4">Update Student</h2>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $row['Name']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Class</label>
            <input type="text" name="class" class="form-control" value="<?php echo $row['Class']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Division</label>
            <input type="text" name="division" class="form-control" value="<?php echo $row['Division']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" value="<?php echo $row['City']; ?>" required>
        </div>

        <div class="d-grid">
            <input type="submit" name="update" value="Update" class="btn btn-update">
        </div>

    </form>

    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-secondary">⬅ Back</a>
    </div>

</div>

</body>
</html>