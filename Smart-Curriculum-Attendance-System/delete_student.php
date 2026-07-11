<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE student_id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: view_students.php");
    exit();
} else {
    echo "Error deleting student.";
}

$conn->close();
?>