<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0;
        }

        .header{
            background:#007BFF;
            color:white;
            padding:15px;
            text-align:center;
        }

        .menu{
            width:250px;
            height:100vh;
            background:#343a40;
            float:left;
        }

        .menu a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px;
        }

        .menu a:hover{
            background:#007BFF;
        }

        .content{
            margin-left:250px;
            padding:20px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Smart Curriculum Activity and Attendance Management System</h2>
</div>

<div class="menu">
    <a href="#">Dashboard</a>
    <a href="add_student.php">Add Student</a>
    <a href="view_students.php">View Students</a>
    <a href="faculty.php">Faculty</a>
    <a href="mark_attendance.php">Mark Attendance</a>
    <a href="view_attendance.php">View Attendance</a>
    <a href="add_activity.php">Add Curriculum Activity</a>
    <a href="view_activity.php">View Activities</a>
    <a href="report.php">Reports</a> 
    <a href="generate_qr.php">Generate QR Attendance</a>
    <a href="login.php">Logout</a>
</div>

<div class="content">
    <h1>Welcome Admin</h1>
    <p>Select a menu option to manage the system.</p>
</div>

</body>
</html>