<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
</head>
<body>

<h2>Student List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Register Number</th>
        <th>Name</th>
        <th>Department</th>
        <th>Year</th>
        <th>Section</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Action</th>
    </tr>

    <?php
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['student_id']."</td>";
        echo "<td>".$row['register_no']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['department']."</td>";
        echo "<td>".$row['year']."</td>";
        echo "<td>".$row['section']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['phone']."</td>";
        echo "<td>
        <a href='edit_student.php?id=".$row['student_id']."'>Edit</a>|
        <a href='delete_student.php?id=".$row['student_id']."' onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
        </td>";
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>