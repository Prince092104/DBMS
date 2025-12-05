<?php

include 'db_conn.php';

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $roll_no = $_POST['roll_no'];
    $email = $_POST['email'];
    $phone_no = $_POST['phone_no'];
    $department = $_POST['department'];
    $year = $_POST['year'];

    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    if (strlen($password) < 8) {     
        $errors[] = "";
        echo '<div class="error-messages"><p><b>Password must have atleast 8 characters.</b></p></div>';
    }

    if($password !== $confirm_password) {
        $errors[] = "";
        echo '<div class="error-messages"><p><b>Password confirmation does not match.</b></p></div>';
    }

    // Remove any non-numeric characters for validation
    $clean_phone = preg_replace('/\D/', '', $phone_no);
    if (strlen($clean_phone) < 10 || strlen($clean_phone) > 15) {
        $errors[] = "";
        echo '<div class="error-messages"><p><b>Phone number must be between 10 and 15 digits.</b></p></div>';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "";
        echo '<div class="error-messages"><p><b>Invalid email format.</b></p></div>';
    }

    if (empty($errors)) {

        // Check if roll_no or email already exists using prepared statement
        $check_stmt = $conn->prepare("SELECT id FROM student_info WHERE roll_no = ? OR email = ?");
        $check_stmt->bind_param("ss", $roll_no, $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            echo "<script>
                document.getElementById('popup-title').innerText = 'Registration Error';
                document.getElementById('popup-message').innerText = 'THE ACCOUNT IS ALREADY CREATED PLEASE TRY ANOTHER ATTEMPT';
                document.getElementById('popup').style.display = 'flex';
            </script>";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user using prepared statement
            $insert_stmt = $conn->prepare("INSERT INTO student_info (username, roll_no, email, phone_no, department, year, password)
                       VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("sssssss", $username, $roll_no, $email, $phone_no, $department, $year, $hashedPassword);

            if($insert_stmt->execute()) {
                header("Location: student_login.php");
                exit;
            }else{
                echo "<script>alert('Error: " . $insert_stmt->error . "');</script>";
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}
?>
    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration from</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">

    <style>
        /* Your CSS styles */
          *{
            font-family:'Poppins', sans-serif;
        }
        .error-messages {
         background-color:white; 
         color:black;
         padding: 10px 20px;
         margin-bottom: 20px;
         border-radius: 5px;
         }
         .error-messages p {
    margin: 0;
    padding: 0;
}

        
        body{
            background-color: rgba(48, 162, 255, 1);
            display: flex;
            flex-wrap:nowrap;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            
        }
        .std-app{
            height: 600px;
            width: 700px;
            color: white;
            background-color: rgba(12,53,106,1);
            border: none;
            border-radius:15px;
            padding: 30px;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: center;
            
        }
        .std{
            height: 600px;
            width: 750px;
            gap: 10px;
            padding-left: 70px;
            color: white;
            text-align: left;
            
        }        
        input{
            height: 35px;
            width: 240px;
            border-radius: 25px; 
            border: none;   
        }
        select{
            height:35px;
            width: 255px;
            border-radius: 25px;
            border: none;
        }
        .circle{
            width:90px;
            height:90px;
            border-radius:50%;
            margin-top: -9%;
        }
        .sub{
    background-color: rgba(0, 196, 255, 1);
    color: white;
    font-size: 20px;
    border-radius: 25px;
    height: 38px;
    width: 250px;
    border: none;
  }
  .sub:hover{
    transition: 0.5s;
    height: 48px;
    width: 260px;
    background-color:white;
    color: black;
  }
  input[type="text"],input[type="email"],input[type="password"],::placeholder {
             font-size: 15px;
             padding-left: 15px;
         }
  .back-btn {
    position: absolute;
    top: 10px;
    left: 10px;
    color: white;
    text-decoration: none;
    font-size: 18px;
    background-color: rgba(255, 255, 255, 0.2);
    padding: 8px 12px;
    border-radius: 5px;
    border: 1px solid rgba(255, 255, 255, 0.5);
  }
  .back-btn:hover {
    background-color: rgba(255, 255, 255, 0.4);
  }

  /* Popup styles */
  #popup {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 1000;
  }

  .popup-content {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }

  .popup-content h3 {
    margin: 0 0 15px 0;
    color: #333;
    id: popup-title
  }

  .popup-content p {
    margin: 0 0 20px 0;
    color: #666;
  }

  .popup-btn {
    background-color: rgba(0, 196, 255, 1);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
  }

  .popup-btn:hover {
    background-color: rgba(48, 162, 255, 1);
  }
    </style>
</head>
<body>
    <a href="homepage.html" class="back-btn">Back</a>
    <div class="std-app">
      <center>
        <img src="logo-Fbc.png" class="circle">
      </center>
    <h2 align="center" style=" font-size: 30px; color: white;">Register as Student</h2>
    <table class="std">
    <form action="register_student.php" method="post">
        <tr><th><label for="username">Username</label></th>
        <td><input type="text" name="username" required></td></tr>
        
        <tr><th><label for="roll_no">Student number</label></th>
        <td><input type="text" name="roll_no" required></td></tr>
        
        <tr><th><label for="email">Email</label></th>
        <td><input type="email" name="email" required></td></tr>

        <tr><th><label for="phone_no">Phone Number</label></th>
        <td><input type="text" name="phone_no" required></td></tr>

        <tr><th><label for="department">Department</label></th>
        <td><select id="department" name="department" required>
            <option value="CS">Computer Science Engineering</option>
            <option value="IT">Information Technology</option>
            <option value="EC">Electronics and communication Engineering</option>
            <option value="EE">Electrical and Electronics Engineering</option>
            <option value="SE">Information and Science Engineering</option>
            <option value="CT">Computer Technology</option>
            <option value="AL">Artificial Engineering and Machine Learning</option>
            <option value="AD">Artificial Intelligence and Data Science</option>
            <option value="FD">Food Technology</option>
            <option value="FT">Fashion Technology</option>
            <option value="TX">Textile Engineering</option>
            <option value="AG">Agricultural Engineering</option>
            <option value="CB">Computer Science and Business System</option>
            <option value="CE">Civil Engineering</option>
            <option value="ME">Mechanical Engineering</option>
            <option value="MH">Mechatronics</option>
            <option value="AE">Aeronautical Engineering</option>
            <option value="EI">Electrical and Instrumentation engineering</option>
            <option value="BT">Bio-Technology</option>
            <option value="BM">Bio-Medical Engineering</option>

        </select></td></tr>
        
        <tr><th><label for="year">Year</label></th>
        <td><select id="year" name="year" required>
            <option value="FIRST YEAR">First Year</option>
            <option value="SECOND YEAR">Second Year</option>
            <option value="THIRD YEAR">Third Year</option>
            <option value="FOURTH YEAR">Fourth Year</option>
        </select></td></tr>
        


        <tr><th><label for="password">Password</label></th>
        <td><input type="password" name="password" required></td></tr>
        
        <tr><th><label for="confirm_password">Confirm Password</label></th>
        <td><input type="password" name="confirm_password" required></td></tr></table><br>

        
        <center><input type="submit" name="register" value="Register" class="sub"></center>
    </form>
    </div>

    <!-- Popup Modal -->
    <div id="popup">
        <div class="popup-content">
            <h3 id="popup-title">Registration Error</h3>
            <p id="popup-message"></p>
            <button class="popup-btn" onclick="closePopup()">OK</button>
        </div>
    </div>

    <script>
        function closePopup() {
            document.getElementById('popup').style.display = 'none';
        }
    </script>
</body>
</html>
