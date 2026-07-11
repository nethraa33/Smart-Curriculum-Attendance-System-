<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['attendance'])){

    $date = date("Y-m-d");
    $faculty_id = 1;

    foreach($_POST['attendance'] as $student_id => $status){

        $qr_code = "";

        $sql = "INSERT INTO attendence_logs
        (student_id, faculty_id, date, status, qr_code)
        VALUES
        ('$student_id','$faculty_id','$date','$status','$qr_code')";

        $conn->query($sql);
    }

    echo "<script>alert('Attendance Saved Successfully');</script>";
}

$students = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
</head>
<body>

<h2>Mark Attendance</h2>

<form method="post">

<table border="1" cellpadding="10">

<tr>
    <th>Student ID</th>
    <th>Student Name</th>
    <th>Attendance</th>
</tr>

<?php while($row = $students->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['student_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td>
<select name="attendance[<?php echo $row['student_id']; ?>]">
    <option value="Present">Present</option>
    <option value="Absent">Absent</option>
</select>
</td>

</tr>

<?php } ?>

</table>

<br>

<input type="submit" value="Save Attendance">

</form>

</body>
</html>