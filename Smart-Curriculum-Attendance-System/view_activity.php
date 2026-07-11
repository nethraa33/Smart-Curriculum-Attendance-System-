<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM curriculum_activities");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Curriculum Activities</title>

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

<h2>Curriculum Activities</h2>

<table>

<tr>
    <th>Activity ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
    <td><?php echo $row['activity_id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['activity_date']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>