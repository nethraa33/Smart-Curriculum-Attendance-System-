<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT attendence_logs.*, students.name
        FROM attendence_logs
        JOIN students ON attendence_logs.student_id = students.student_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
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

        th, td{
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

<h2>Attendance Report</h2>

<table>

<tr>
    <th>Attendance ID</th>
    <th>Student Name</th>
    <th>Faculty ID</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
    <td><?php echo $row['attendance_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['faculty_id']; ?></td>
    <td><?php echo $row['date']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>