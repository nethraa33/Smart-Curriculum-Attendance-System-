<?php

$conn = new mysqli("localhost","root","","attendance_system");

if($conn->connect_error){
    die("Connection Failed");
}

$message="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="SELECT * FROM students 
          WHERE email='$email' 
          AND password='$password'";

    $result=$conn->query($sql);

    if($result->num_rows>0){

        session_start();

        $student=$result->fetch_assoc();

        $_SESSION['student_id']=$student['student_id'];

        header("Location: scan_attendance.php");

        exit();

    }
    else{

        $message="Invalid Login";

    }

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Student Login</title>
</head>

<body>

<h2>Student Login</h2>

<form method="POST">

Email:
<br>
<input type="email" name="email" required>

<br><br>

Password:
<br>
<input type="password" name="password" required>

<br><br>

<input type="submit" value="Login">

</form>

<p style="color:red;">
<?php echo $message; ?>
</p>

</body>
</html>