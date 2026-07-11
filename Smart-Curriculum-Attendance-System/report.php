<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT 
        students.name,
        COUNT(attendence_logs.attendance_id) AS total_days,
        SUM(attendence_logs.status='Present') AS present_days,
        SUM(attendence_logs.status='Absent') AS absent_days
        FROM students
        LEFT JOIN attendence_logs 
        ON students.student_id = attendence_logs.student_id
        GROUP BY students.student_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Report</title>

<style>
body{
    font-family: Arial;
    background:#f4f4f4;
    padding:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

th{
    background:#007BFF;
    color:white;
}
</style>

</head>

<body>

<h2>Student Attendance Report</h2>

<table>

<tr>
    <th>Student Name</th>
    <th>Total Classes</th>
    <th>Present</th>
    <th>Absent</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['total_days']; ?></td>
    <td><?php echo $row['present_days']; ?></td>
    <td><?php echo $row['absent_days']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>