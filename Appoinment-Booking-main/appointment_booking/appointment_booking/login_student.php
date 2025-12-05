<?php
session_start();

include 'db_conn.php';

if (isset($_POST['login'])) {
    $roll_no = $_POST['roll_no'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, password FROM student_info WHERE roll_no = ?");
    mysqli_stmt_bind_param($stmt, "s", $roll_no);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $storedHashedPassword = $row['password'];

        if (password_verify($password, $storedHashedPassword)) {
            // Set student_id in session upon successful login
            $_SESSION['student_id'] = $row['id'];

            header("Location: profile.php");
            exit;
        } else {
            $login_error = "Incorrect username or password.";
        }
    } else {
        $login_error = "User not found";
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <style>
        *{
            font-family: Poppins, sans-serif;
            
        }
        body{
        background-color:rgba(48, 162, 255, 1);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        }
        .container {
            padding: 28px;
            background-color: rgba(12,53,106,1);
            width: 100%;
            border-radius: 16px;
            margin-top: 80px;
            text-align: auto;
        }
        .circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: block;
        }
  
  .input-container {
    margin-top: 12px;
    position: relative;
  }
  
  .input {
    background-color: gray;
    border-radius: 15px;
    border: 0;
    box-sizing: border-box;
    color: white;
    font-size: 18px;
    height: 50px;
    outline: 0;
    padding: 4px 20px;
    width: 100%;
  }
  
  .cut {
    background-color: rgba(12,53,106,1);
    border-radius: 7px;
    height: 20px;
    position: absolute;
    top: -20px;
    transform: translateY(0);
    transition: transform 200ms;
    width: 85px;
  }
  
  .placeholder {
    color: white;
    font-family: sans-serif;
    left:6px;
    line-height: 14px;
    pointer-events: none;
    position: absolute;
    transform-origin: 0 50%;
    transition: transform 200ms, color 200ms;
    top: 20px;
  }
  
  .input:focus ~ .cut,
  .input:not(:placeholder-shown) ~ .cut {
    transform: translateY(8px);
  }
  
  .input:focus ~ .placeholder,
  .input:not(:placeholder-shown) ~ .placeholder {
    transform: translateY(-35px) translateX(10px) scale(0.75);
  }
  
  .input:not(:placeholder-shown) ~ .placeholder {
    color: #b3b3bb;
  }
  
  .input:focus ~ .placeholder {
    color: white;
  }
  .sub{
    background-color: rgba(0, 196, 255, 1);
    color: white;
    font-size: 20px;
    border-radius: 15px;
    height: 47px;
    width: 100px;
    border: none;
  }
  .sub:hover{
    background-color: rgba(0, 150, 255, 1);
    transition: 0.5s;
  }
  .error {
    color: red;
    font-size: 16px;
    margin-bottom: 10px;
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

  /* Tablet styles */
  @media (max-width: 768px) {
    .container {
      width: 60%;
      padding: 30px;
      margin-top: 50px;
    }
    .circle {
      width: 100px;
      height: 100px;
    }
    h1 {
      font-size: 48px;
      margin-top: 10px;
      font-size: 44px;
      line-height: 1.05;
    }
    .input {
      font-size: 16px;
      height: 45px;
    }
    .sub {
      width: 120px;
      height: 45px;
      font-size: 18px;
    }
  }

  /* Mobile styles */
  @media (max-width: 480px) {
    body {
      padding: 10px;
    }
    .container {
      width: 90%;
      padding: 20px;
      margin-top: 30px;
    }
    .circle {
      width: 80px;
      height: 80px;
    }
    h1 {
      font-size: 36px;
    }
    .input-container {
      margin-top: 15px;
    }
    .input {
      font-size: 14px;
      height: 40px;
    }
    .placeholder {
      font-size: 12px;
    }
    .sub {
      width: 100%;
      height: 40px;
      font-size: 16px;
    }
    .back-btn {
      font-size: 16px;
      top: 5px;
      left: 5px;
    }
  }
</style>
</head>

<body>
    <a href="homepage.html" class="back-btn">Back</a>
    <center>
        <div class="container">
            <img src="logo-Fbc.png" class="circle">
            <h1 style="color: white; font-size: 50px; margin-top: -90px; padding: 19px;"><br>STUDENT LOGIN</h1>
             <h1 style="color: white; font-size: 20px; margin-top: -90px; padding: 19px;"><br>APPOINTMENT BOOKING</h1>
            <?php if (isset($login_error)) {
                echo "<p class='error'>$login_error</p>";
            } ?>
            <form action="login_student.php" method="post">
                <div class="input-container ic1">
                    <input type="text" name="roll_no" required placeholder="" class="input">
                    <div class="cut"></div>
                    <label for="roll_no" class="placeholder">Student number:</label>
                </div>
                <br>
                <div class="input-container ic2">
                    <input type="password" name="password" required placeholder="" class="input">
                    <div class="cut"></div>
                    <label for="password" class="placeholder">Password:</label>
                </div>
                <br>
                <input type="submit" name="login" value="Login" class="sub">
            </form>
        </div>
    </center>
</body>

</html>