<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM students WHERE student_id=$id");
$row = $result->fetch_assoc();
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $register_no = $_POST['register_no'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $year = $_POST['year'];
    $section = $_POST['section'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE students SET
        register_no='$register_no',
        name='$name',
        department='$department',
        year='$year',
        section='$section',
        email='$email',
        phone='$phone'
        WHERE student_id=$id";

    if ($conn->query($sql)) {
        echo "<script>
                alert('Student Updated Successfully!');
                window.location='view_students.php';
              </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">

Register Number:<br>
<input type="text" name="register_no" value="<?php echo $row['register_no']; ?>"><br><br>

Name:<br>
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Department:<br>
<input type="text" name="department" value="<?php echo $row['department']; ?>"><br><br>

Year:<br>
<input type="number" name="year" value="<?php echo $row['year']; ?>"><br><br>

Section:<br>
<input type="text" name="section" value="<?php echo $row['section']; ?>"><br><br>

Email:<br>
<input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

Phone:<br>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>

<input type="submit" value="Update Student">

</form>

</body>
</html>