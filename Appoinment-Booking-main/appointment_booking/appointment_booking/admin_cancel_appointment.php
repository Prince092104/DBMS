<?php
session_start();

// Check if admin is logged in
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

// Handle cancellation if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];

    // Update the appointment status to 'Cancelled' instead of deleting
    $query = "UPDATE appointments SET status = 'Cancelled' WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);

    if ($stmt->execute()) {
        echo '<script>alert("Appointment has been cancelled."); window.location.href = "admin_history.php";</script>';
    } else {
        echo '<script>alert("Error cancelling appointment.");</script>';
    }
    $stmt->close();
}

// Fetch cancelled appointments
$query = "SELECT * FROM appointments WHERE status = 'Cancelled' ORDER BY date_time DESC";
$result = $conn->query($query);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelled Appointments History</title>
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

        .container1 {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            width: auto;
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
            background-color: rgba(48, 162, 255, 1);
        }

        td {
            background-color: white;
        }

        table tr:first-child th:first-child {
            border-top-left-radius: 15px;
        }

        table tr:first-child th:last-child {
            border-top-right-radius: 15px;
        }

        table tr:last-child td:first-child {
            border-bottom-left-radius: 15px;
        }

        table tr:last-child td:last-child {
            border-bottom-right-radius: 15px;
        }

        .container {
            display: flex;
            gap: 10px;
            background-color: rgba(12, 53, 106, 1);
            flex-direction: column;
            align-items: center;
            height: 550px;
            width: 850px;
            border-radius: 15px;
            color: white;
            padding: 10px;
            padding-top: 30px;
        }

        #sidebar ul li a:hover {
            color: white;
            transition: 0.5s;
            cursor: pointer;
        }

    </style>
</head>
<body>
<div class="container1">
    <div id="sidebar">
        <div class="left-top"></div>
        <div class="left-bottom">
            <img src="logo-Fbc.png" class="circle1" align="center">
            <h2>Admin Dashboard</h2>
            <ul>
                <li><img src="https://cdn-icons-png.flaticon.com/128/2636/2636428.png" class="img"><a href="admin_appointments.php">Allot Booking</a></li>
                <li><img src="https://cdn-icons-png.flaticon.com/128/2636/2636428.png" class="img"><a href="time_avail.php">Set Availability</a></li>
                <li><img src="https://cdn-icons-png.flaticon.com/128/1979/1979288.png" class="img"><a href="admin_cancel_appointment.php" style="color:white;">Cancellation History</a></li>
                <li><img src="https://cdn-icons-png.flaticon.com/128/3503/3503786.png" class="img"><a href="admin_history.php">History</a></li>
                <li><img src="https://cdn-icons-png.flaticon.com/128/3503/3503827.png" class="img"><a href="assign_teachers.php">Assign Teachers</a></li>
                <li><img src="https://cdn-icons-png.flaticon.com/128/3503/3503827.png" class="img"><a href="developed-by.html">Developed by</a></li>
            </ul>
        </div>
    </div>
    <div class="main-content">
        <div class="container">
            <h2>Cancelled Appointments History</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Service</th>
                    <th>Staff</th>
                    <th>Reason</th>
                    <th>Date and Time</th>
                    <th>Emergency Level</th>
                </tr>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>" . $row["id"] . "</td>
                            <td>" . $row["name"] . "</td>
                            <td>" . $row["email"] . "</td>
                            <td>" . $row["service"] . "</td>
                            <td>" . $row["assigned_to"] . "</td>
                            <td>" . $row["reason"] . "</td>
                            <td>" . $row["date_time"] . "</td>
                            <td>" . $row["emergency_level"] . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No cancelled appointments found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
