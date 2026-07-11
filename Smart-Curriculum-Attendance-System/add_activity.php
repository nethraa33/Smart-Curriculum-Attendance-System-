<?php
$conn = new mysqli("localhost", "root", "", "attendance_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['activity_date'];

    $sql = "INSERT INTO curriculum_activities
    (title, description, activity_date)
    VALUES
    ('$title','$description','$date')";

    if($conn->query($sql)){
        $message = "Activity Added Successfully";
    }
    else{
        $message = "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Curriculum Activity</title>
</head>

<body>

<h2>Add Curriculum Activity</h2>

<form method="post">

<label>Activity Title</label><br>
<input type="text" name="title" required><br><br>

<label>Description</label><br>
<textarea name="description" required></textarea><br><br>

<label>Date</label><br>
<input type="date" name="activity_date" required><br><br>

<input type="submit" name="submit" value="Add Activity">

</form>

<p><?php echo $message; ?></p>

</body>
</html>