<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM faculty");
?>

<!DOCTYPE html>
<html>
<head>
<title>Faculty Details</title>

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

<h2>Faculty Details</h2>

<table>

<tr>
    <th>Faculty ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Department</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
    <td><?php echo $row['faculty_id']; ?></td>
    <td><?php echo $row['faculty_name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['department']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>