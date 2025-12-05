<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "appointment_booking";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission for assigning teacher
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign'])) {
    $teacher_id = $_POST['teacher_id'];
    $area = $_POST['area'];

    // Check if teacher is already assigned to this area
    $check_query = "SELECT * FROM teacher_assignments WHERE teacher_id = ? AND area = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("is", $teacher_id, $area);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        // Insert assignment
        $insert_query = "INSERT INTO teacher_assignments (teacher_id, area) VALUES (?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("is", $teacher_id, $area);
        if ($stmt->execute()) {
            $message = "Teacher assigned successfully!";
        } else {
            $message = "Error assigning teacher.";
        }
    } else {
        $message = "Teacher is already assigned to this area.";
    }
}

// Retrieve all teachers
$teachers_query = "SELECT id, username, faculty_id FROM admin_info WHERE user_type = 'teacher'";
$teachers_result = $conn->query($teachers_query);

// Retrieve all assignments
$assignments_query = "SELECT ta.id, ai.username, ai.faculty_id, ta.area FROM teacher_assignments ta JOIN admin_info ai ON ta.teacher_id = ai.id";
$assignments_result = $conn->query($assignments_query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Assign Teachers</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <style>
         *{
            font-family: Poppins, sans-serif;
            
        }
        body{
            background-color: white; 
            display: flex;
            margin: 0;
            padding: 0;
        }
        #sidebar {
            height: 100vh;
            width: 330px;
            color: #fff;
            box-sizing: border-box;
            font-size: 18px;
            line-height: 150%;
            display: flex;
            flex-direction: column;
            border-radius: 0px 20px 20px 0;
            overflow: hidden;
            background-color: white;
        }

        .left-top {
            flex: 0.20;
            background-color: rgba(12, 53, 106, 1);
        }

        .left-bottom {
            flex: 0.85;
            background-color: #30A2FF;
            padding: 30px;
            padding-top: 50px;
        }

        .circle1 {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-top: -120px;
        }

        #content {
            flex-grow: 1;
            padding: 20px;
        }

        #footer {
            text-align: center;
            padding: 10px;
            background-color: #333;
        }

        #sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        #sidebar ul li {
            margin-bottom: 10px;
        }

        #sidebar li {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            padding: 19px;
            font-size: 18px;
        }

        #sidebar ul li a {
            text-decoration: none;
            color: black;
            display: block;
        }

        .img {
            width: 12%;
            height: 4%;
            padding-right: 20px;

        }


        /* Your CSS styles here */
        .container1 {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            /* Other container styles */
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            width: auto;
            flex: 1;
            /* Main content styles */
        }

        .box-book {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: powderblue;
        }

        .panel-box {
            background-color: #333;
        }

        .user-icon {
            width: 20px;
            height: 20px;
            margin-right: 10px;
        }
        table {
            border-collapse: collapse;
            height: 300px;
            width: 750px;
           display: block;
            
            font-size: 15px;
            text-align: center;
            border-radius: 15px;
            color: black;
            overflow-y: scroll;
            
          
        }

        th,
        td {
           
            text-align: left;
            padding: 8px;
        }

        th {
            background-color:rgba(48, 162, 255, 1) ;
        }
        td{
            background-color: white;
        }
        /* Top Left Rounded Corner for first th */
table tr:first-child th:first-child {
    border-top-left-radius: 15px;
}

/* Top Right Rounded Corner for last th */
table tr:first-child th:last-child {
    border-top-right-radius: 15px;
}

/* Bottom Left Rounded Corner for first td */
table tr:last-child td:first-child {
    border-bottom-left-radius: 15px;
}

/* Bottom Right Rounded Corner for last td */
table tr:last-child td:last-child {
    border-bottom-right-radius: 15px;
}
        .container{
            display: flex;
            gap: 10px;
            background-color: rgba(12,53,106,1);
            flex-direction: column;
            height: 100vh;
            align-items: center;
            height: 550px;
            width: 850px;
            border-radius: 15px;
            color: white;
            padding: 10px;
            padding-top: 30px;
        }
        .right-container{
            background-color: white; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; 
            margin-left: 100px;
        }
        .bg-effect{
        background: white;
        height: 100%;
        width:0;
        border-radius: 30px;
        position: absolute;
        left: 0;
        bottom:0;
        z-index: 1;
        transition: 0.5s;
        color: black;
    }
    .btn-text {
    position: relative;
    z-index: 2;
}

button:hover .bg-effect {
    width: 100%;
}
    button:hover{
        border: none;
        color: black;
    }
    button{
        width: 200px;
        padding: 5px 0;
        text-align: center;
        margin: 20px 10px;
        border-radius: 30px;
        font-weight: bold;
        background-color:rgba(48, 162, 255, 1) ;
        color: white;
        cursor: pointer;
        overflow: hidden;
        position: relative;
        border: none;
        font-size: 20px;
    }
    .circle{
            width:120px;
            height:120px;
            border-radius:50%;
            margin-top: -10%;
        }
    #sidebar ul li a:hover{
        color:white;
        transition: 0.5s;
        cursor: pointer;
    }
    form {
        margin-bottom: 20px;
    }
    select, input[type="text"] {
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    .assignment-form {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
        
    </style>
</head>

<body>
<div class="container1">
        <div id="sidebar">
            <div class="left-top">
            </div>
            <div class="left-bottom">
                <img src="logo-Fbc.png" class="circle1" align="center">
                <h2>Admin Dashboard</h2>
                <ul>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/2636/2636428.png" class="img"><a href="admin_appointments.php" >Alot Booking</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/2636/2636428.png" class="img"><a href="time_avail.php">Set Availability</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/2645/2645897.png" class="img"><a href="">Notification</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/1979/1979288.png" class="img"><a href="admin_cancel_appointment.php">Cancellation</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/3503/3503786.png" class="img"><a href="admin_history.php">History</a></li>
                    <li><img src="https://cdn-icons-png.flaticon.com/128/3503/3503827.png" class="img"><a href="assign_teachers.php" style="color:white;">Assign Teachers</a></li>
                    <li> <img src="https://cdn-icons-png.flaticon.com/128/3503/3503827.png" class="img"><a href="developed-by.html">Developed by</a></li>
                </ul>
            </div> 
        </div>
        
        <div class="right-container" align="center"> 
       
      
     <div class="container">
        <img src="logo-Fbc.png" class="circle"align="center">
    <h2 style="font-size: 40px;">ASSIGN TEACHERS</h2>
        <div class="content">
            
            <div class="assignment-form">
                <h3>Assign Teacher to Area</h3>
                <form action="assign_teachers.php" method="post">
                    <label for="teacher_id">Select Teacher:</label>
                    <select name="teacher_id" id="teacher_id" required>
                        <option value="">-- Select Teacher --</option>
                        <?php while ($teacher = $teachers_result->fetch_assoc()) { ?>
                            <option value="<?php echo $teacher['id']; ?>"><?php echo $teacher['username'] . ' (' . $teacher['faculty_id'] . ')'; ?></option>
                        <?php } ?>
                    </select><br><br>
                    <label for="area">Select Area:</label>
                    <select name="area" id="area" required>
                        <option value="">-- Select Area --</option>
                        <option value="M.I.S">M.I.S</option>
                        <option value="Cashier">Cashier</option>
                        <option value="Registrar">Registrar</option>
                    </select><br><br>
                    <button type="submit" name="assign">Assign</button>
                </form>
                <?php if (isset($message)) { echo "<p>$message</p>"; } ?>
            </div>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Teacher Name</th>
                    <th>Faculty ID</th>
                    <th>Area</th>
                    <th>Actions</th>
                </tr>
                <?php while ($row = $assignments_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['faculty_id']; ?></td>
                        <td><?php echo $row['area']; ?></td>
                        <td>
                            <form action="remove_assignment.php" method="post" style="display:inline;">
                                <input type="hidden" name="assignment_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" onclick="return confirm('Are you sure you want to remove this assignment?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
        <div class="logout">
            <a href="homepage.html"><button class="logout"><span class="bg-effect"></span><span class="btn-text">Logout</span></button></a><br>
        </div>
    </div>
    </div>
</body>

</html>
