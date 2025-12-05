<?php
session_start();

$host = "localhost";
$db_username = "root";
$db_password = "";
$database = "appointment_booking";

$connection = mysqli_connect($host, $db_username, $db_password, $database);

if (!$connection) {
    die("Database Connection failed: " . mysqli_connect_error());
}

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the input username is a teacher based on its format or query
    $query = "SELECT * FROM admin_info WHERE faculty_id = '$username' AND user_type = 'teacher'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION["teacher_logged_in"] = true;
            $_SESSION["teacher_id"] = $row['id'];
            $_SESSION["teacher_username"] = $row['username'];
            header("Location: teacher_dashboard.php"); // Redirect to teacher dashboard
            exit;
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "Invalid username or not a teacher.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: rgba(48, 162, 255, 1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .std-app {
            height: 500px;
            width: 600px;
            color: white;
            background-color: rgba(12, 53, 106, 1);
            border: none;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .std {
            height: 300px;
            width: 550px;
            gap: 10px;
            padding-left: 70px;
        }
        input {
            height: 35px;
            width: 240px;
            border-radius: 25px;
            border: none;
            padding-left: 15px;
        }
        .circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            margin-top: -7%;
        }
        .sub {
            background-color: rgba(0, 196, 255, 1);
            color: white;
            font-size: 20px;
            border-radius: 25px;
            height: 38px;
            width: 250px;
            border: none;
        }
        .sub:hover {
            transition: 0.5s;
            height: 48px;
            width: 260px;
            background-color: white;
            color: black;
        }
        .register-link {
            color: white;
            text-decoration: none;
        }
        .register-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="std-app">
        <center>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8V1YRVsyWYm9waoyPrvuW6N69jeXwZ2pXRw&usqp=CAU" class="circle">
        </center>
        <h2 style="font-size: 30px; color: white;">Teacher Login</h2>
        <form action="login_teacher.php" method="post">
            <table class="std">
                <tr>
                    <th><label for="username">Faculty ID</label></th>
                    <td><input type="text" name="username" id="username" required></td>
                </tr>
                <tr>
                    <th><label for="password">Password</label></th>
                    <td><input type="password" name="password" id="password" required></td>
                </tr>
            </table>
            <center><br><input type="submit" name="login" value="Login" class="sub"></center>
        </form>
        <p><?php echo $message; ?></p>
        <p>Don't have an account? <a href="register_teacher.php" class="register-link">Register here</a></p>
    </div>
</body>
</html>
