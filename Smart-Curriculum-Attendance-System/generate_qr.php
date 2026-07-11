<?php

$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$faculty_id = 1;

// Create unique QR token
$qr_token = uniqid("ATT_");

$date = date("Y-m-d");

$status = "Active";

// Store QR session
$sql = "INSERT INTO qr_sessions
(faculty_id, qr_token, created_date, status)
VALUES
('$faculty_id','$qr_token','$date','$status')";

$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Generate QR</title>
</head>

<body>

<h2>Attendance QR Code</h2>

<p>Scan this QR Code to mark attendance</p>

<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo $qr_token; ?>">

<p>
QR Token:
<?php echo $qr_token; ?>
</p>

</body>
</html>