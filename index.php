<?php
$con = mysqli_connect("localhost","root","","avanger");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="container mt-5">

<h2 class="text-center mb-4">Student Management System</h2>

<div class="d-flex justify-content-between mb-3">
    <a href="insert.php" class="btn btn-success">+ Insert Student</a>

    <!-- Live Search -->
    <input type="text" id="search" class="form-control w-50" placeholder="Search by Roll No, Name, City">
</div>

<!-- Table -->
<div id="table-data">
    <!-- Data will load here -->
</div>

<script>
$(document).ready(function(){

    // Load all data initially
    loadData();

    function loadData(query = ''){
        $.ajax({
            url: "search.php",
            method: "POST",
            data: {search: query},
            success: function(data){
                if(data.trim() === "<p>No records found</p>"){
                    // SweetAlert popup
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'No students found matching your search!',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                    $("#table-data").html(""); // Clear table
                } else {
                    $("#table-data").html(data);
                }
            }
        });
    }

    // Live search
    $("#search").on("keyup", function(){
        var search = $(this).val();
        loadData(search);
    });

});
</script>
<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>