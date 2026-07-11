<?php

$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $register_no = $_POST['register_no'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $year = $_POST['year'];
    $section = $_POST['section'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

   $faculty_id = 1;

$sql = "INSERT INTO students(name,department,email,password,register_no,year,section,phone,faculty_id)
VALUES('$name','$department','$email','$password','$register_no','$year','$section','$phone','$faculty_id')";
    if($conn->query($sql)==TRUE){
        $message="Student Added Successfully!";
    }else{
        $message="Error: ".$conn->error;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

<form method="POST">

    Register Number:<br>
    <input type="text" name="register_no" required><br><br>

    Student Name:<br>
    <input type="text" name="name" required><br><br>

    Department:<br>
    <input type="text" name="department" required><br><br>

    Year:<br>
    <input type="number" name="year" required><br><br>

    Section:<br>
    <input type="text" name="section" required><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Phone:<br>
    <input type="text" name="phone"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <input type="submit" value="Add Student">

</form>

<p style="color:green;"><?php echo $message; ?></p>

</body>
</html>