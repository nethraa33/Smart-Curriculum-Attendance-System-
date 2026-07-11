<?php

session_start();

$conn = new mysqli("localhost","root","","attendance_system");

if($conn->connect_error){
    die("Connection Failed");
}

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$message="";

if(isset($_POST['qr_token'])){

    $qr_token = $_POST['qr_token'];

    $qr = $conn->query("SELECT * FROM qr_sessions 
                        WHERE qr_token='$qr_token' 
                        AND status='Active'");

    if($qr->num_rows > 0){

        $data = $qr->fetch_assoc();

        $faculty_id = $data['faculty_id'];
        $date = date("Y-m-d");


        $sql = "INSERT INTO attendence_logs
        (student_id, faculty_id, date, status, qr_code)
        VALUES
        ('$student_id','$faculty_id','$date','Present','$qr_token')";


        if($conn->query($sql)){
            $message="Attendance Marked Successfully";
        }

    }
    else{

        $message="Invalid QR Code";

    }

}

?>

<!DOCTYPE html>
<html>

<head>
<title>Scan Attendance</title>
<script src="https://unpkg.com/html5-qrcode"></script>


</head>

<body>

<h2>Student Attendance</h2>

<h3>Scan QR Code</h3>

<div id="reader" style="width:300px;"></div>

<br><br>

<form method="POST">

Enter QR Token:

<br><br>

<input type="text" id="qr_token" name="qr_token" required>

<br><br>

<input type="submit" value="Submit Attendance">

</form>

<p>
<?php echo $message; ?>
</p>
<script>

function onScanSuccess(decodedText){

    document.getElementById("qr_token").value = decodedText;

}

let html5QrcodeScanner = new Html5QrcodeScanner(
    "reader",
    {
        fps:10,
        qrbox:250
    }
);

html5QrcodeScanner.render(onScanSuccess);

</script>


</body>

</html>
